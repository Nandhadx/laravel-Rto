<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class attribute extends Model
{
    use HasFactory;

	protected $fillable = [

		'q',
	];

	public static function attributeLabel($attr)
	{
		$ATTRALL = [
			'attr_id' => 'Primary ID',
			'attr_type' => 'Attribute Type',
			'attr_value' => ' Attribute Value',

		];
		if (isset($ATTRALL[$attr])) {
			return $ATTRALL[$attr];
		}
		return $attr;
	}

	public function addproduct($request)
	{
		$this->attr_type = $request->attr_type;
		$this->attr_value = $request->attr_value;
		return $this->save();
	}
	public function filterQuery()
	{
		$request = request();
		$page_size = $request->get('n', 10);
		$DB = DB::table('attributes');
		// $DB->where('lic_remainder_flag', '!=', Settings::Deleted);
		$DB->orderBy('attr_id', 'DESC');
		// const Pending = 0, Remainder = 1, Expired = 2, Completed = 3, Deleted = 4;
		// $DB->orderByRaw("FIELD(lic_remainder_flag , '1', '0', '3', '2', '4') ASC, lic_id DESC");

		if ($this->attr_id) {
			$DB->where('attr_id', '=', $this->attr_id);
		}
		if ($this->attr_type) {
			$DB->where('attr_type', 'LIKE', '%' . $this->attr_type. '%');
		}
		if ($this->attr_value) {
			$DB->where('attr_value', 'LIKE', '%' . $this->attr_value . '%');
		}

		$RECORDS = $DB->paginate($page_size);
		return $RECORDS;
	}
}
