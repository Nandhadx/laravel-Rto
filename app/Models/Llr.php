<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Llr extends Model
{
	use HasFactory;

	protected $primaryKey = 'llr_id';

	protected $fillable = [
		'file_name',
		'paidnow',
		'paidat',
		'q',
	];

	public static function attributeLabel($attr)
	{
		$ATTRALL = [
			'llr_id' => 'Primary ID',
			'llr_fullname' => 'Customer Name',
			'llr_number' => 'Application / Number',
			'llr_reference' => 'Reference By',
			'llr_mobile' => 'Mobile',
			'llr_email' => 'Email',
			'llr_vehicle' => 'Vehicle Class',
			'llr_badge' => 'Class',
			'llr_from_date' => 'From Date',
			'llr_end_date' => 'Expired Date',
			'llr_remainder_flag' => 'Status',
			'llr_paidnow' => 'Now Paid Amount',
			'llr_paidat' => 'Paid On',
			'llr_payable_amount' => 'Total Amount',
			'llr_paid_amount' => 'Total Paid Amount',
			'llr_balance_amount' => 'Balance Amount',
			'llr_paid_history' => 'Paid History',
			'llr_remainder_history' => 'Remainder History',
			'llr_file_name' => 'File Upload',
			'created_at' => 'Created At',
			'updated_at' => 'Updated At',
		];
		if (isset($ATTRALL[$attr])) {
			return $ATTRALL[$attr];
		}
		return $attr;
	}

	public static function datasent()
	{

		$llrquery = Llr::where('llr_remainder_flag', '1')->count();
		return $llrquery;
	}
	public static function datasentexpired()
	{

		$llrquery = Llr::where('llr_remainder_flag', '2')->count();
		return $llrquery;
	}

	public function addllr($request)
	{
		$this->llr_fullname = $request->fullname;
		$this->llr_mobile = $request->mobile;
		$this->llr_email = $request->email;
		$this->llr_reference = $request->reference ? $request->reference : null;
		// $this->llr_refnumber = $request->refnumber;
		$this->llr_number = $request->number ? $request->number : null;
		if ($request->vehicle && is_array($request->vehicle)) {
			$this->llr_vehicle = implode(',', $request->vehicle);
		}
		if ($request->badge && is_array($request->badge)) {
			$this->llr_badge = implode(',', $request->badge);
		}
		$this->llr_from_date = $request->from_date;
		$this->llr_from_date = $request->from_date;
		$this->llr_end_date = $request->end_date;
		$this->llr_payable_amount = $request->payable_amount;
		$this->llr_paid_amount = $request->paidnow;
		$this->llr_balance_amount = $request->payable_amount - $request->paidnow;

		$llr_paid_history = [
			'at' => $request->paidat ? date($request->paidat . ' H:i:s') : date('Y-m-d H:i:s'),
			'paidnow' => $request->paidnow,
			'balance' => $this->llr_balance_amount,
		];
		$this->llr_paid_history = \json_encode($llr_paid_history);

		foreach($this->getAttributes() as $key => $value) {
			if(isset($this->$key) && $this->$key) {
				$this->$key = trim($this->$key);
			}
		}

		$saveFilename = isset($request->attached_file_name) && $request->attached_file_name ? $request->attached_file_name : NULL;
		$savePathFile = public_path(Settings::LLR_IMG) . '/' . $saveFilename;
		if ($saveFilename && file_exists($savePathFile)) {
			copy($savePathFile, env('BASE_PATH') . Settings::LLR_IMG .'/'. $saveFilename);
			$this->llr_file_name = $saveFilename;
		}

		return $this->save();
	}


	public function updatellr($request)
	{
		$this->llr_fullname = $request->fullname;
		$this->llr_from_date = $request->from_date;
		$this->llr_number = $request->number ? $request->number : null;
		$this->llr_end_date = $request->end_date;
		$this->llr_reference = $request->reference ? $request->reference : null;
		if ($this->llr_payable_amount != $request->llr_payable_amount) {
			$this->llr_payable_amount = $request->llr_payable_amount;
			$this->llr_paid_history = '';
			$this->llr_paid_amount = 0;
			$this->llr_balance_amount = $this->llr_payable_amount;
		}
		if ($request->paidnow && $request->paidat) {
			$this->llr_paid_amount = $this->llr_paid_amount + $request->paidnow;
			$this->llr_balance_amount = $this->llr_balance_amount - $request->paidnow;
			$llr_paid_history = [
				'at' => $request->paidat,
				'paidnow' => $request->paidnow,
				'balance' => $this->llr_balance_amount,
			];
			if ($this->llr_payable_amount != $request->llr_payable_amount) {
				$this->llr_paid_history = \json_encode($llr_paid_history);
			} else {
				if ($this->llr_payable_amount == $request->paidnow) {
					$this->llr_paid_history = \json_encode($llr_paid_history);
				} else {
					$this->llr_paid_history .= ($this->llr_paid_history ? '|' : '') . \json_encode($llr_paid_history);
				}
			}
		}
		if ($request->vehicle && is_array($request->vehicle)) {
			$this->llr_vehicle = implode(',', $request->vehicle);
		}
		if ($request->mobile != $this->llr_mobile) {
			$this->llr_mobile = $request->mobile;
		}
		if ($request->email != $this->llr_email) {
			$this->llr_email = $request->email;
		}
		unset($this->paidnow);

		foreach ($this->getAttributes() as $key => $value) {
			if (isset($this->$key) && $this->$key) {
				$this->$key = trim($this->$key);
			}
		}
		$oldFilename = $this->llr_file_name;
		$saveFilename = isset($request->attached_file_name) && $request->attached_file_name ? $request->attached_file_name : NULL;
		$savePathFile = public_path(Settings::LLR_IMG) . '/' . $saveFilename;
		if ($saveFilename && file_exists($savePathFile)) {
			copy($savePathFile, env('BASE_PATH') . Settings::LLR_IMG .'/'. $saveFilename);
			$oldPathFile = env('BASE_PATH') . Settings::LLR_IMG .'/' . $oldFilename;
			if($oldFilename && file_exists($oldPathFile)) {
				unlink($oldPathFile);
			}
			$this->llr_file_name = $saveFilename;
		}

		return $this->update();
	}

	public function filterQuery()
	{
		$request = request();
		$page_size = $request->get('n', 10);
		$DB = DB::table('llrs');
		$DB->where('llr_remainder_flag', '!=', Settings::Deleted);
		// $DB->orderBy('llr_remainder_flag', 'DESC')->orderBy('llr_id', 'DESC');
		// const Pending = 0, Remainder = 1, Expired = 2, Completed = 3, Deleted = 4;
		$DB->orderByRaw("FIELD(llr_remainder_flag , '1', '0', '3', '2', '4') ASC, llr_id DESC");

		if ($this->llr_id) {
			$DB->where('llr_id', '=', $this->llr_id);
		}
		if ($this->llr_fullname) {
			$DB->where('llr_fullname', 'LIKE', '%' . $this->llr_fullname . '%');
		}
		if ($this->llr_reference) {
			$DB->where('llr_reference', 'LIKE', '%' . $this->llr_reference . '%');
		}
		if ($this->llr_number) {
			$DB->where('llr_number', 'LIKE', '%' . $this->llr_number . '%');
		}
		if ($this->llr_vehicle) {
			$DB->where('llr_vehicle', 'LIKE', '%' . $this->llr_vehicle . '%');
		}
		if ($this->llr_from_date) {
			$DB->where('llr_from_date', '>=', $this->llr_from_date);
		}
		if ($this->llr_end_date) {
			$DB->where('llr_end_date', '<=', $this->llr_end_date);
		}
		if ($this->llr_payable_amount) {
			$DB->where('llr_payable_amount', 'LIKE', '%' . $this->llr_payable_amount . '%');
		}
		if ($this->llr_paid_amount) {
			$DB->where('llr_paid_amount', 'LIKE', '%' . $this->llr_paid_amount . '%');
		}
		if ($this->llr_remainder_flag) {
			$DB->where('llr_remainder_flag', '=', $this->llr_remainder_flag);
		}
		$RECORDS = $DB->paginate($page_size);
		return $RECORDS;
	}
}
