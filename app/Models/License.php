<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class License extends Model
{
	use HasFactory;
	protected $primaryKey = 'lic_id';

	protected $fillable = [
		'file_name',
		'paidnow',
		'q',
	];

	public static function attributeLabel($attr)
	{
		$ATTRALL = [
			'lic_id' => 'Primary ID',
			'lic_fullname' => 'Customer Name',
			'lic_reference' => 'Reference By',
			'lic_refnumber' => 'Application / Number',
			'lic_mobile' => 'Contact',
			'lic_email' => 'Email',
			'lic_vehicle' => 'Vehicle Class',
			'lic_badge' => 'Class',
			'lic_from_date' => 'From Date',
			'lic_end_date' => 'Expired Date',
			'lic_remainder_flag' => 'Status',
			'lic_payable_amount' => 'Total Amount',
			'lic_paid_amount' => 'Total Paid Amount',
			'lic_paidnow' => 'Now Paid Amount',
			'lic_paidat' => 'Paid On',
			'lic_balance_amount' => 'Balance Amount',
			'lic_paid_history' => 'Paid History',
			'lic_remainder_history' => 'Remainder History',
			'lic_file_name' => 'Licenses Image',
			'created_at' => 'Created At',
			'updated_at' => 'Updated At',
		];
		if (isset($ATTRALL[$attr])) {
			return $ATTRALL[$attr];
		}
		return $attr;
	}

	public function addLicense($request)
	{
		$this->lic_fullname = $request->fullname;
		$this->lic_mobile = $request->mobile;
		$this->lic_email = $request->email;
		$this->lic_refnumber = $request->refnumber ? $request->refnumber : null;
		$this->lic_reference = $request->reference ? $request->reference : null;
		if ($request->vehicle && is_array($request->vehicle)) {
			$this->lic_vehicle = implode(',', $request->vehicle);
		}
		if ($request->badge && is_array($request->badge)) {
			$this->lic_badge = implode(',', $request->badge);
		}
		$this->lic_from_date = $request->from_date;
		$this->lic_end_date = $request->end_date;

		$this->lic_payable_amount = $request->payable_amount;
		$this->lic_paid_amount = $request->paidnow;
		$this->lic_balance_amount = $request->payable_amount - $request->paidnow;

		$lic_paid_history = [
			'at' => $request->paidat ? date($request->paidat . ' H:i:s') : date(Settings::DFORMAT . ' H:i:s'),
			'paidnow' => $request->paidnow,
			'balance' => $this->lic_balance_amount,
		];

		$this->lic_paid_history = \json_encode($lic_paid_history);

		foreach ($this->getAttributes() as $key => $value) {
			if (isset($this->$key) && $this->$key) {
				$this->$key = trim($this->$key);
			}
		}

		$saveFilename = isset($request->attached_file_name) && $request->attached_file_name ? $request->attached_file_name : null;
		$savePathFile = public_path(Settings::LIC_IMG) . '/' . $saveFilename;
		if ($saveFilename && file_exists($savePathFile)) {
			copy($savePathFile, env('BASE_PATH') . Settings::LIC_IMG . '/' . $saveFilename);
			$this->lic_file_name = $saveFilename;
		}
		return $this->save();
	}

	public function updateLicense($request)
	{
		$this->lic_fullname = $request->fullname;
		$this->lic_refnumber = $request->refnumber ? $request->refnumber : null;
		$this->lic_reference = $request->reference ? $request->reference : null;
		if ($this->lic_payable_amount != $request->lic_payable_amount) {
			$this->lic_payable_amount = $request->lic_payable_amount;
			$this->lic_paid_history = "";
			$this->lic_paid_amount = 0;
			$this->lic_balance_amount = $this->lic_payable_amount;
		}
		if ($request->paidnow && $request->paidat) {
			$this->lic_paid_amount = $this->lic_paid_amount + $request->paidnow;
			$this->lic_balance_amount = $this->lic_balance_amount - $request->paidnow;
			$lic_paid_history = [
				'at' => $request->paidat,
				'paidnow' => $request->paidnow,
				'balance' => $this->lic_balance_amount,
			];
			if (($this->lic_payable_amount != $request->lic_payable_amount)) {
				$this->lic_paid_history = \json_encode($lic_paid_history);
			} else {
				if ($this->lic_payable_amount == $request->paidnow) {
					$this->lic_paid_history = \json_encode($lic_paid_history);
				} else {
					$this->lic_paid_history .= (($this->lic_paid_history ? '|' : '') . \json_encode($lic_paid_history));
				}
			}
		}


		if ($request->mobile != $this->lic_mobile) {
			$this->lic_mobile = $request->mobile;
		}
		if ($request->vehicle && is_array($request->vehicle)) {
			$this->lic_vehicle = implode(',', $request->vehicle);
		}
		if ($request->email != $this->lic_email) {
			$this->lic_email = $request->email;
		}
		unset($this->paidnow);
		foreach ($this->getAttributes() as $key => $value) {
			if (isset($this->$key) && $this->$key) {
				$this->$key = trim($this->$key);
			}
		}
		$oldFilename = $this->lic_file_name;
		$saveFilename = isset($request->attached_file_name) && $request->attached_file_name ? $request->attached_file_name : null;
		$savePathFile = public_path(Settings::LIC_IMG) . '/' . $saveFilename;
		if ($saveFilename && file_exists($savePathFile)) {
			copy($savePathFile, env('BASE_PATH') . Settings::LIC_IMG . '/' . $saveFilename);
			$oldPathFile = env('BASE_PATH') . Settings::LIC_IMG . '/' . $oldFilename;
			if ($oldFilename && file_exists($oldPathFile)) {
				unlink($oldPathFile);
			}
			$this->lic_file_name = $saveFilename;
		} else {
			unset($this->lic_file_name);
		}

		return $this->update();
	}

	public static function datasent()
	{

		$llrquery = License::where('lic_remainder_flag', '1')->count();
		return $llrquery;
	}

	public static function datasentexpired()
	{
		$llrquery = License::where('lic_remainder_flag', '2')->count();
		return $llrquery;
	}

	public function filterQuery()
	{
		$request = request();
		$page_size = $request->get('n', 10);
		$DB = DB::table('licenses');
		$DB->where('lic_remainder_flag', '!=', Settings::Deleted);
		// $DB->orderBy('lic_remainder_flag', 'DESC')->orderBy('lic_id', 'DESC');
		// const Pending = 0, Remainder = 1, Expired = 2, Completed = 3, Deleted = 4;
		$DB->orderByRaw("FIELD(lic_remainder_flag , '1', '0', '3', '2', '4') ASC, lic_id DESC");

		if ($this->lic_id) {
			$DB->where('lic_id', '=', $this->lic_id);
		}
		if ($this->lic_fullname) {
			$DB->where('lic_fullname', 'LIKE', '%' . $this->lic_fullname . '%');
		}
		if ($this->lic_reference) {
			$DB->where('lic_reference', 'LIKE', '%' . $this->lic_reference . '%');
		}
		if ($this->lic_refnumber) {
			$DB->where('lic_refnumber', 'LIKE', '%' . $this->lic_refnumber . '%');
		}
		if ($this->lic_vehicle) {
			$DB->where('lic_vehicle', 'LIKE', '%' . $this->lic_vehicle . '%');
		}
		if ($this->lic_from_date) {
			$DB->where('lic_from_date', '>=', $this->lic_from_date);
		}
		if ($this->lic_end_date) {
			$DB->where('lic_end_date', '<=', $this->lic_end_date);
		}
		if ($this->lic_payable_amount) {
			$DB->where('lic_payable_amount', 'LIKE', '%' . $this->lic_payable_amount . '%');
		}
		if ($this->lic_paid_amount) {
			$DB->where('lic_paid_amount', 'LIKE', '%' . $this->lic_paid_amount . '%');
		}
		if ($this->lic_remainder_flag) {
			$DB->where('lic_remainder_flag', '=', $this->lic_remainder_flag);
		}
		$RECORDS = $DB->paginate($page_size);
		return $RECORDS;
	}
}
