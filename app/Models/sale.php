<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class sale extends Model
{
	use HasFactory;
	protected $primaryKey = 'sale_id';

	public static function attributeLabel($attr)
	{
		$ATTRALL = [
			'sale_id' => 'id',
			'sale_total_amount' => 'Total amount',
			'sale_discount_amount' => 'Discount amount',
			'sale_payable_amount' => 'Payable amount',
			'sale_paid_amount' => 'Paid amount',
			'sale_balance_amount' => 'Balance amount',
			'sale_customer_name' => 'Customer name',
			'sale_customer_mobile' => 'Customer mobile',
			'paidnow' =>'Paid Date',
			'sale_customer_address' => 'Customer Address',
			'sale_billed_on' => 'Billed on',
			'sale_billed' => 'Billed',
			'sale_fitting_on' => 'Fitting Date',
			'sale_notes' => 'Notes',
			'sale_bill_status' => 'Bill_status',
			'sale_remainder' => 'Remainder',
			'created_at' => 'Created_at',
			'updated_at' => 'Updated_at',

		];
		if (isset($ATTRALL[$attr])) {
			return $ATTRALL[$attr];
		}
		return $attr;
	}

	public function filterQuery()
	{
		$request = request();
		$page_size = $request->get('n', 10);
		$DB = DB::table('sales');
		$DB->orderBy('sale_id', 'DESC');
		if ($this->prod_id) {
			$DB->where('sale_id', '=', $this->sale_id);
		}
		if ($this->sale_total_amount) {
			$DB->where('sale_total_amount', 'LIKE', '%' . $this->sale_total_amount . '%');
		}
		if ($this->sale_discount_amount) {
			$DB->where('sale_discount_amount', 'LIKE', '%' . $this->sale_discount_amount . '%');
		}
		if ($this->sale_payable_amount) {
			$DB->where('sale_payable_amount', 'LIKE', '%' . $this->sale_payable_amount . '%');
		}
		if ($this->sale_paid_amount) {
			$DB->where('sale_paid_amount', 'LIKE', '%' . $this->sale_paid_amount . '%');
		}
		if ($this->sale_balance_amount) {
			$DB->where('sale_balance_amount', 'LIKE', '%' . $this->sale_balance_amount . '%');
		}
		if ($this->sale_customer_name) {
			$DB->where('sale_customer_name', 'LIKE', '%' . $this->sale_customer_name . '%');
		}
		if ($this->sale_customer_mobile) {
			$DB->where('sale_customer_mobile', 'LIKE', '%' . $this->sale_customer_mobile . '%');
		}
		if ($this->sale_customer_address) {
			$DB->where('sale_customer_address', 'LIKE', '%' . $this->sale_customer_address . '%');
		}
		if ($this->sale_billed_on) {
			$DB->where('sale_billed_on', 'LIKE', '%' . $this->sale_billed_on . '%');
		}
		if ($this->sale_fitting_on) {
			$DB->where('sale_fitting_on', 'LIKE', '%' . $this->sale_fitting_on . '%');
		}
		if ($this->sale_billed) {
			$DB->where('sale_billed', 'LIKE', '%' . $this->sale_billed . '%');
		}
		if ($this->sale_bill_status) {
			$DB->where('sale_bill_status', 'LIKE', '%' . $this->sale_bill_status . '%');
		}
		if ($this->sale_remainder) {
			$DB->where('sale_remainder', 'LIKE', '%' . $this->sale_remainder . '%');
		}
		if ($this->created_at) {
			$DB->where('created_at', 'LIKE', '%' . $this->created_at . '%');
		}
		if ($this->updated_at) {
			$DB->where('updated_at', 'LIKE', '%' . $this->updated_at . '%');
		}
		if ($this->sale_remainder) {
			$DB->where('sale_remainder', '=', $this->sale_remainder);
		}

		$RECORDS = $DB->paginate($page_size);
		return $RECORDS;
	}

	public function addsales($request)
	{
		DB::beginTransaction();
		$this->sale_payable_amount = DB::table('cart')->where('cart_token',$request->cart_token)->sum('cart_total');
		$this->sale_paid_amount = $request->sale_paid_amount;
		$this->sale_balance_amount=  $this->sale_payable_amount - $this->sale_paid_amount;
		$this->sale_total_amount  = $this->sale_payable_amount;
		$this->sale_billed_on  = $request->paidnow;
		$this->sale_fitting_on  = $request->sale_fitting_on ? $request->sale_fitting_on : NULL;
		$this->sale_notes  = $request->sale_notes ? $request->sale_notes : NULL;
		$sale_paid_history = [
			'at' => $request->paidnow ? $request->paidnow : date(Settings::DFORMAT . ' H:i:s'),
			'paidnow' => $request->sale_paid_amount,
			'balance' => $this->sale_balance_amount,
		];
		$this->sale_paid_history = \json_encode($sale_paid_history);
		$this->sale_customer_name = $request->sale_customer_name;
		$this->sale_customer_mobile = $request->sale_customer_mobile;
		$this->sale_customer_address = $request->sale_customer_address;

		if(	$this->sale_balance_amount == 0){

			$this->sale_bill_status = 1;
		}
		$this->save();
		$id = DB::getPdo()->lastInsertId();

		cart::where('cart_token',  '=', $request->cart_token)->update(['cart_sale_id' => $id,'cart_status'=> 1,'cart_token'=> null]);
		$this->updateStocks();

		DB::commit();
		return true;
	}

	public function updateStocks() {
		// first get all cart item for a billed one
		$cartAll = cart::where('cart_sale_id',  '=', $this->sale_id)->get();

		$STK_UPDATE_RESUTL = [];
		$CART_ITEM_COUNT = count($cartAll);
		foreach ($cartAll as $key1 => $cart) {
			$QTY = $cart->cart_quantity;
			$productAll = \App\Models\product::where('prod_id', $cart->cart_prod_id)->get();
			if($productAll) {
				foreach ($productAll as $key2 => $product) {
					$productCodes = \App\Models\product::where('prod_code', $product->prod_code)->where('prod_stock', '>', 0)->get();
					if($productCodes) {
						$STK_QTY = 0;
						foreach ($productCodes as $key3 => $productStock) {
							if($cart->cart_quantity <= $productStock->prod_stock) {
								$productStock->prod_stock = $productStock->prod_stock - $cart->cart_quantity;
								$productStock->update();
								$STK_QTY = $STK_QTY + $cart->cart_quantity;
							} else {
								$cart->cart_quantity = $cart->cart_quantity - $productStock->prod_stock;
								$productStock->prod_stock = 0;
								$STK_QTY = $STK_QTY + $cart->cart_quantity;
								$productStock->update();
							}
						}
					}
					// echo '$STK_QTY = ' . $STK_QTY . '<br>';
				}
				// if($STK_QTY == $QTY) {
					$STK_UPDATE_RESUTL[] = true;
				// }
			}
		} // end for
		// dd($CART_ITEM_COUNT);
		// dd(count($STK_UPDATE_RESUTL));
		// if($CART_ITEM_COUNT == count($STK_UPDATE_RESUTL)) {

		// } else {
		// 	DB::rollback();
		// }
	}

	public function updatesales($request)
	{
		// Log::error($this->sale_id);
		// $this->sale_payable_amount = DB::table('cart')->where('cart_token',$request->cart_token)->sum('cart_total');
		$this->sale_paid_amount = $this->sale_paid_amount + $request->sale_paid_amount;
		$this->sale_balance_amount=  $this->sale_payable_amount - $this->sale_paid_amount;

		// $this->sale_billed_on  = $request->paidnow;
		$sale_paid_history = [
			'at' => $request->paidnow ? $request->paidnow : date(Settings::DFORMAT . ' H:i:s'),
			'paidnow' => $request->sale_paid_amount,
			'balance' => $this->sale_balance_amount,
		];
		$this->sale_paid_history .=('|'.\json_encode($sale_paid_history));
		// return $this->save();
		if(	$this->sale_balance_amount == 0){
			$this->sale_bill_status = 1;
		}
		// $this->update();


		sale::where('sale_id',  '=', $this->sale_id)
		->update(['sale_paid_amount' => $this->sale_paid_amount,'sale_balance_amount'=>$this->sale_balance_amount ,'sale_paid_history'=>$this->sale_paid_history,'sale_bill_status'=>$this->sale_bill_status]);
			return true;


	}
}
