<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\sale;

class cart extends Model
{
    use HasFactory;

	protected $table='cart';
	protected $primaryKey = 'cart_id';

	public static function attributeLabel($attr)
	{
		$ATTRALL = [

		'cart_id' =>'Card id',
		'cart_token' =>'Token',
		'cart_sale_id' =>'Sale ID',
		'cart_prod_id' =>' Product Name',
		'cart_prod_code' =>' Product Code',
		'cart_quantity' =>' Quantity',
		'cart_amount' =>'Unit Price',
		'cart_total' =>'Total',
		'cart_status' =>'Cart Status',
		'created_at' =>'Created On',
		'updated_at' =>'Updated On',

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
		$DB = DB::table('cart');
		$DB->orderBy('cart_id', 'DESC');
		if ($this->prod_id) {
			$DB->where('cart_id', '=', $this->cart_id);
		}
			$DB->where('cart_token', '=', $this->cart_token);

		if ($this->cart_sale_id) {
			$DB->where('cart_sale_id',  $this->cart_sale_id );
		}
		if ($this->cart_prod_id) {
			$DB->where('cart_prod_id', 'LIKE', '%' . $this->cart_prod_id . '%');
		}
		if ($this->cart_quantity) {
			$DB->where('cart_quantity', 'LIKE', '%' . $this->cart_quantity . '%');
		}
		if ($this->cart_amount) {
			$DB->where('cart_amount', 'LIKE', '%' . $this->cart_amount . '%');
		}
		if ($this->cart_total) {
			$DB->where('cart_total', 'LIKE', '%' . $this->cart_total . '%');
		}
		if ($this->cart_status) {
			$DB->where('cart_status', 'LIKE', '%' . $this->cart_status . '%');
		}

		$RECORDS = $DB->paginate($page_size);
		return $RECORDS;
	}

	public function cart_sum() {

		return  cart::where('cart_token', '=', $this->cart_token)->sum('cart_total');
	}
	public function addcart($request)
	{

		$this->cart_sale_id = $request->cart_sale_id;



		$this->cart_prod_id = $request->cart_prod_id;

		$this->cart_quantity = $request->cart_quantity;

		$this->cart_amount = $request->cart_amount;

		$this->cart_total = $request->cart_amount * $request->cart_quantity;




		return $this->save();
	}
}
