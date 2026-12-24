<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class  product extends Model
{
	use HasFactory;

	protected $fillable = [
		'prod_id',
		'q',
	];

	protected $primaryKey = 'prod_id';

	public static function attributeLabel($attr)
	{
		$ATTRALL = [
			'prod_id' => 'Product ID',
			'prod_name' => 'Product Name',
			'prod_code' => 'Product Code',
			'prod_attr_brands' => 'Brands',
			'prod_attr_color' => 'Colors',
			'prod_attr_type' => 'Types',
			'prod_attr_size' => 'Sizes',
			'prod_attr_model' => 'Models',
			'prod_stock_total' => 'Stock Total',
			'prod_stock' => 'Stock Balance',
			'prod_stock_added' => 'Added Date',
			'prod_stock_updated' => 'Updated Date',
		];
		if (isset($ATTRALL[$attr])) {
			return $ATTRALL[$attr];
		}
		return $attr;
	}
	public function addproduct($request)
	{
		$this->prod_id = $request->prod_id;
		$this->prod_attr_brands = $request->prod_attr_brands;
		$this->prod_attr_color = $request->prod_attr_color;
		$this->prod_attr_type = $request->prod_attr_type;
		$this->prod_attr_size = $request->prod_attr_size;
		$this->prod_attr_model = $request->prod_attr_model;
		$productname = '';
		if(!is_numeric($request->prod_name)) {
			Productnames::create(['product_name'=>$request->prod_name]);
			// $id = DB::getPdo()->lastInsertId();
			$productname = $request->prod_name;
		} else {
			$Productnames = Productnames::where('id', $request->prod_name)->first();
			if($Productnames) {
				$productname = $Productnames->product_name;
			}
		}
		if($productname) {
			$prod_code = substr($productname,0,4);
			$prod_code = Settings::cleanString($prod_code);
			$this->prod_code=strtoupper($prod_code).
			$this->prod_attr_brands.
			$this->prod_attr_color.
			$this->prod_attr_type.
			$this->prod_attr_size.
			$this->prod_attr_model;
			$FULL_NAME = $productname;
			if($this->prod_attr_brands) {
				$attribute = attribute::where('attr_id', $this->prod_attr_brands)->first();
				if($attribute) {
					$FULL_NAME .= ' ' . $attribute->attr_value;
				}
			}
			if($this->prod_attr_color) {
				$attribute = attribute::where('attr_id', $this->prod_attr_color)->first();
				if($attribute) {
					$FULL_NAME .= ' ' . $attribute->attr_value;
				}
			}
			if($this->prod_attr_type) {
				$attribute = attribute::where('attr_id', $this->prod_attr_type)->first();
				if($attribute) {
					$FULL_NAME .= ' ' . $attribute->attr_value;
				}
			}
			if($this->prod_attr_size) {
				$attribute = attribute::where('attr_id', $this->prod_attr_size)->first();
				if($attribute) {
					$FULL_NAME .= ' ' . $attribute->attr_value;
				}
			}
			if($this->prod_attr_model) {
				$attribute = attribute::where('attr_id', $this->prod_attr_model)->first();
				if($attribute) {
					$FULL_NAME .= ' ' . $attribute->attr_value;
				}
			}
			$this->prod_name = $FULL_NAME;


			$this->prod_stock_total = $request->prod_stock_total;
			$this->prod_stock = $request->prod_stock_total;
			$this->prod_stock_added = now();
			// $this->prod_stock_updated = $request->prod_stock_updated;
			return $this->save();
		}
	}

	public function filterQuery()
	{
		$request = request();
		$page_size = $request->get('n', 10);
		$DB = DB::table('products');
		$DB->orderBy('prod_id', 'DESC');
		if ($this->prod_id) {
			$DB->where('prod_id', '=', $this->prod_id);
		}
		if ($this->prod_name) {
			$DB->where('prod_name', 'LIKE', '%' . $this->prod_name . '%');
		}
		if ($this->prod_attr_brands) {
			$DB->where('prod_attr_brands', 'LIKE', '%' . $this->prod_attr_brands . '%');
		}
		if ($this->prod_attr_color) {
			$DB->where('prod_attr_color', 'LIKE', '%' . $this->prod_attr_color . '%');
		}
		if ($this->prod_attr_type) {
			$DB->where('prod_attr_type', 'LIKE', '%' . $this->prod_attr_type . '%');
		}
		if ($this->prod_attr_size) {
			$DB->where('prod_attr_size', 'LIKE', '%' . $this->prod_attr_size . '%');
		}
		if ($this->prod_attr_model) {
			$DB->where('prod_attr_model', 'LIKE', '%' . $this->prod_attr_model . '%');
		}
		if ($this->prod_stock_total) {
			$DB->where('prod_stock_total', 'LIKE', '%' . $this->prod_stock_total . '%');
		}
		if ($this->prod_stock) {
			$DB->where('prod_stock', 'LIKE', '%' . $this->prod_stock . '%');
		}
		if ($this->prod_stock_added) {
			$DB->where('prod_stock_added', 'LIKE', '%' . $this->prod_stock_added . '%');
		}
		if ($this->prod_stock_updated) {
			$DB->where('prod_stock_updated', 'LIKE', '%' . $this->prod_stock_updated . '%');
		}

		$RECORDS = $DB->paginate($page_size);
		return $RECORDS;
	}

	public function stockQuery()
	{
		$request = request();
		$page_size = $request->get('n', 10);
		$DB = DB::table('products');
		$DB->where('prod_stock', '>', 0);
		$DB->orderBy('prod_code', 'ASC');
		// $DB->groupBy('prod_attr_brands')->groupBy('prod_attr_color'), 'prod_attr_type', 'prod_attr_size', 'prod_attr_model');

		if ($this->prod_name) {
			$DB->where('prod_name', 'LIKE', '%' . $this->prod_name . '%');
		}
		if ($this->prod_code) {
			$DB->where('prod_code', 'LIKE', '%' . $this->prod_code . '%');
		}
		if ($this->prod_attr_brands) {
			$DB->where('prod_attr_brands', 'LIKE', '%' . $this->prod_attr_brands . '%');
		}
		if ($this->prod_attr_color) {
			$DB->where('prod_attr_color', 'LIKE', '%' . $this->prod_attr_color . '%');
		}
		if ($this->prod_attr_type) {
			$DB->where('prod_attr_type', 'LIKE', '%' . $this->prod_attr_type . '%');
		}
		if ($this->prod_attr_size) {
			$DB->where('prod_attr_size', 'LIKE', '%' . $this->prod_attr_size . '%');
		}
		if ($this->prod_attr_model) {
			$DB->where('prod_attr_model', 'LIKE', '%' . $this->prod_attr_model . '%');
		}
		if ($this->prod_stock_total) {
			$DB->where('prod_stock_total', 'LIKE', '%' . $this->prod_stock_total . '%');
		}
		if ($this->prod_stock) {
			$DB->where('prod_stock', 'LIKE', '%' . $this->prod_stock . '%');
		}
		if ($this->prod_stock_added) {
			$DB->where('prod_stock_added', 'LIKE', '%' . $this->prod_stock_added . '%');
		}
		if ($this->prod_stock_updated) {
			$DB->where('prod_stock_updated', 'LIKE', '%' . $this->prod_stock_updated . '%');
		}

		$RECORDS = $DB->paginate($page_size);
		return $RECORDS;
	}
public function updatestocks($request)
{
	// Log::info($request->prod_stock);
	$SALES_COUNT = $this->prod_stock_total - $this->prod_stock;
	// $OLD_STOCK = $this->prod_stock_total;
	$NEW_STOCK = $request->prod_stock;

	$this->prod_stock_total = $NEW_STOCK;
	$this->prod_stock = $this->prod_stock_total - $SALES_COUNT;
	return $this->save();

}

}
