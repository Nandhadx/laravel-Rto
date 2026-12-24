<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rcbook extends Model
{
	use HasFactory;

	protected $primaryKey = 'rcb_id';

	protected $fillable = [
		'paidat',
		'paidnow',
		'q',
	];

	protected $casts = [
        'paidat'  => 'datetime:Y-m-d H:i',
   ];

	public static function errorMessageParsed($MESSAGES)
	{
		$attributeLabel = Rcbook::attributeLabel();
		// Log::info('attributeLabel = ' . print_r($attributeLabel, 1));
		$MESSAGES = str_replace(array_keys($attributeLabel), array_values($attributeLabel), $MESSAGES);
		Log::info('$MESSAGES =' . $MESSAGES);
		return $MESSAGES;
		foreach ($attributeLabel as $attr => $label) {
			$small = str_replace('_', ' ', strtolower($attr));
			Log::error('$small =' . $small . ', attr = ' . $attr);
			$MESSAGES = str_replace($small, $label, $MESSAGES);
		}
		return $MESSAGES;
	}

	public function attributes() {
    return [
		'rcb_id' => 'Primary ID',
		'rcb_work' => 'Book Work',
		'rcb_regno' => 'Registration / Number',
		'rcb_vehicle_model' => 'Vehicle Model',
		'rcb_job_in_date' => 'Job In Date',
		'rcb_fc_due' => 'FC Due',
		'rcb_gt_due' => 'GT Due',
		'rcb_puc_due' => 'PUC Due',
		'rcb_mv_tax_due' => 'MV Tax Due',
		'rcb_permit_due' => 'Permit Due',
		'rcb_insurance_due' => 'Insurance Due',
		'rcb_job_finished_on' => 'Job Finished On',
		'rcb_chassis_no' => 'Chassis Number',
		'rcb_customer_name' => 'Customer Name',
		'rcb_customer_mobile' => 'Customer Mobile',
		'rcb_customer_email' => 'Customer Email',
		'rcb_customer_type' => 'Customer Type',
		'rcb_remainder_flag' => 'Status',
		'rcb_status' => 'Internal Status',
		'rcb_payable_amount' => 'Total Amount',
		'rcb_paid_amount' => 'Total Paid Amount',
		'rcb_balance_amount' => 'Balance Amount',
		'rcb_reference' => 'Reference',
		'paidat' => 'Paid On',
		'paidnow' => 'Now Paid Amount',
		'rcb_file_name' => 'Book Image',
		'created_at' => 'Created At',
		'updated_at' => 'Updated At',
    ];
}

	public static function attributeLabel($attr = '')
	{
		$ATTRALL = [
			'rcb_id' => 'Primary ID',
			'rcb_work' => 'Book Work',
			'rcb_regno' => 'Registration / Number',
			'rcb_vehicle_model' => 'Vehicle Model',
			'rcb_job_in_date' => 'Job In Date',
			'rcb_fc_due' => 'FC Due',
			'rcb_gt_due' => 'GT Due',
			'rcb_puc_due' => 'PUC Due',
			'rcb_mv_tax_due' => 'MV Tax Due',
			'rcb_permit_due' => 'Permit Due',
			'rcb_insurance_due' => 'Insurance Due',
			'rcb_job_finished_on' => 'Job Finieshed On',
			'rcb_chassis_no' => 'Chassis Number',
			'rcb_customer_name' => 'Customer Name',
			'rcb_customer_mobile' => 'Customer Mobile',
			'rcb_customer_email' => 'Customer Email',
			'rcb_customer_type' => 'Customer Type',
			'rcb_remainder_flag' => 'Status',
			'rcb_status' => 'Internal Status',
			'rcb_payable_amount' => 'Total Amount',
			'rcb_paid_amount' => 'Total Paid Amount',
			'rcb_balance_amount' => 'Balance Amount',
			'rcb_reference' => 'Reference',
			'paidat' => 'Paid On',
			'paidnow' => 'Now Paid Amount',
			'rcb_file_name' => 'Book Image',
			'created_at' => 'Created At',
			'updated_at' => 'Updated At',
		];

		if (isset($ATTRALL[$attr])) {
			return $ATTRALL[$attr];
		}
		return (array) $ATTRALL;
	}

	public function addRcbook($request)
	{
		$this->rcb_work = implode(',', $request->rcb_work);
		$this->rcb_regno = $request->rcb_regno;
		$this->rcb_reference = $request->rcb_reference;
		$this->rcb_vehicle_model = $request->rcb_vehicle_model;
		$this->rcb_job_in_date = $request->rcb_job_in_date;
		$this->rcb_job_finished_on = $request->rcb_job_finished_on;
		$this->rcb_chassis_no = $request->rcb_chassis_no;

		$this->rcb_customer_type = $request->rcb_customer_type;
		$this->rcb_customer_name = $request->rcb_customer_name;

		$this->rcb_customer_mobile = $request->rcb_customer_mobile ? $request->rcb_customer_mobile : NULL;
		$this->rcb_customer_email = $request->rcb_customer_email ? $request->rcb_customer_email : NULL;

		$this->rcb_fc_due = $request->rcb_fc_due ? $request->rcb_fc_due : NULL;
		$this->rcb_gt_due = $request->rcb_gt_due ? $request->rcb_gt_due : NULL;
		$this->rcb_puc_due = $request->rcb_puc_due ? $request->rcb_puc_due : NULL;
		$this->rcb_gt_due = $request->rcb_gt_due ? $request->rcb_gt_due : NULL;
		$this->rcb_permit_due = $request->rcb_permit_due ? $request->rcb_permit_due : NULL;
		$this->rcb_insurance_due = $request->rcb_insurance_due ? $request->rcb_insurance_due : NULL;

		$this->rcb_payable_amount = $request->rcb_payable_amount;
		$this->rcb_paid_amount = $request->rcb_paid_amount;
		$this->rcb_balance_amount = $request->rcb_payable_amount - $request->rcb_paid_amount;
		$this->rcb_remainder_flag = 0;
		$this->rcb_status = 0;

		$rcb_paid_history = [
			'at' => $this->paidat ? $this->paidat : date('Y-m-d'),
			'paidnow' => $request->rcb_paid_amount,
			'balance' => $this->rcb_balance_amount,
		];

		$this->rcb_paid_history = \json_encode($rcb_paid_history);


		foreach ($this->getAttributes() as $key => $value) {
			if (isset($this->$key) && $this->$key) {
				$this->$key = trim($this->$key);
			}
		}

		$saved = $this->save();
		/*if($saved) {
			$this->rcb_file_name = isset($request->attached_file_name) && $request->attached_file_name ? $request->attached_file_name : NULL;
			if ($this->rcb_file_name && file_exists(public_path(Settings::RCB_IMG) . '/' . $this->rcb_file_name)) {
				$application_name = Settings::cleanString($this->rcb_regno).'-'.$this->rcb_work;
				$filepart = explode('.', $this->rcb_file_name);
				if (isset($filepart[1])) {
					$application_name = $application_name . '.' . $filepart[1];
					rename(public_path(Settings::RCB_IMG) . '/' . $this->rcb_file_name, public_path(Settings::RCB_IMG) . '/' . $application_name);
				} else {
					$application_name = ($application_name .'-'. $this->rcb_work . '.jpg');
				}
				$this->rcb_file_name = $application_name;
			}
		}
		*/
		$saveFilename = isset($request->attached_file_name) && $request->attached_file_name ? $request->attached_file_name : NULL;
		$savePathFile = public_path(Settings::RCB_IMG) . '/' . $saveFilename;
		if ($saveFilename && file_exists($savePathFile)) {
			copy($savePathFile, env('BASE_PATH') . Settings::RCB_IMG .'/'. $saveFilename);
			$this->rcb_file_name = $saveFilename;
		}

		return $this->update();
	}

	public function editRcbook($request)
	{
		$this->rcb_work = implode(',', $request->rcb_work);
		$this->rcb_regno = $request->rcb_regno;
		$this->rcb_reference = $request->rcb_reference;
		$this->rcb_vehicle_model = $request->rcb_vehicle_model;
		$this->rcb_job_in_date = $request->rcb_job_in_date;
		$this->rcb_job_finished_on = $request->rcb_job_finished_on;
		$this->rcb_chassis_no = $request->rcb_chassis_no;

		$this->rcb_customer_type = $request->rcb_customer_type;
		$this->rcb_customer_name = $request->rcb_customer_name;

		$this->rcb_customer_mobile = $request->rcb_customer_mobile ? $request->rcb_customer_mobile : NULL;
		$this->rcb_customer_email = $request->rcb_customer_email ? $request->rcb_customer_email : NULL;

		$this->rcb_fc_due = $request->rcb_fc_due ? $request->rcb_fc_due : $this->rcb_fc_due;
		$this->rcb_gt_due = $request->rcb_gt_due ? $request->rcb_gt_due : $this->rcb_gt_due;
		$this->rcb_puc_due = $request->rcb_puc_due ? $request->rcb_puc_due : $this->rcb_puc_due;
		$this->rcb_mv_tax_due = $request->rcb_mv_tax_due ? $request->rcb_mv_tax_due : $this->rcb_mv_tax_due;
		$this->rcb_permit_due = $request->rcb_permit_due ? $request->rcb_permit_due : $this->rcb_permit_due;
		$this->rcb_insurance_due = $request->rcb_insurance_due ? $request->rcb_insurance_due : $this->rcb_insurance_due;

		// $this->rcb_payable_amount = $request->rcb_payable_amount;
		// $this->rcb_remainder_flag = 0;
		// $this->rcb_status = 0;
		// dd($request -> rcb_payable_amount);
		if($this->rcb_payable_amount != $request->rcb_payable_amount){
			$this->rcb_payable_amount =$request->rcb_payable_amount;
        	$this->rcb_paid_history ="";
			$this->rcb_paid_amount = 0;
		    $this->rcb_balance_amount = $this->rcb_payable_amount;
		}

		if($request->paidnow && $request->paidat) {
			$this->rcb_paid_amount = $this->rcb_paid_amount + $request->paidnow;
		    $this->rcb_balance_amount = $this->rcb_balance_amount - $request->paidnow;
			$rcb_paid_history = [
				'at' => $request->paidat,
				'paidnow' => $request->paidnow,
				'balance' => $this->rcb_balance_amount,
			];
			if(($this->rcb_payable_amount != $request->rcb_payable_amount)){
				$this->rcb_paid_history = \json_encode($rcb_paid_history);
			} else {
				if($this->rcb_payable_amount == $request->paidnow) {
					$this->rcb_paid_history = \json_encode($rcb_paid_history);
				} else {
					$this->rcb_paid_history .= (($this->rcb_paid_history ? '|' : '') . \json_encode($rcb_paid_history) );
				}
			}
		}
		unset($this->paidnow);

		foreach ($this->getAttributes() as $key => $value) {
			if (isset($this->$key) && $this->$key) {
				$this->$key = trim($this->$key);
			}
		}
		// exit;
		$saved = $this->save();
		/*if($saved) {
			$oldFile = $this->rcb_file_name ? (public_path(Settings::RCB_IMG) . '/' . $this->rcb_file_name) : '';
			// $filepart = explode('.', $this->rcb_file_name);
			$filepart = isset($request->attached_file_name) && $request->attached_file_name ? explode('.', basename($request->attached_file_name)) : NULL;
			// Log('filepart='.json_encode($filepart));
			$saveFilename = $this->rcb_file_name ? $this->rcb_file_name : (Settings::cleanString($this->rcb_regno).'-'.$this->rcb_work.'.'.(isset($filepart[1]) ? $filepart[1] : 'jpg'));
			$this->rcb_file_name = isset($request->attached_file_name) && $request->attached_file_name ? $request->attached_file_name : NULL;
			if ($this->rcb_file_name && file_exists(public_path(Settings::RCB_IMG) . '/' . $this->rcb_file_name)) {
				copy(public_path(Settings::RCB_IMG) . '/' . $this->rcb_file_name, env('BASE_PATH') .Settings::RCB_IMG.'/' . $saveFilename);
				unlink(public_path(Settings::RCB_IMG) . '/' . $this->rcb_file_name);
				$this->rcb_file_name = $saveFilename;
			}
		}
		*/
		$oldFilename = $this->rcb_file_name;
		$saveFilename = isset($request->attached_file_name) && $request->attached_file_name ? $request->attached_file_name : NULL;
		$savePathFile = public_path(Settings::RCB_IMG) . '/' . $saveFilename;
		if ($saveFilename && file_exists($savePathFile)) {
			copy($savePathFile, env('BASE_PATH') . Settings::RCB_IMG .'/'. $saveFilename);
			$oldPathFile = env('BASE_PATH') . Settings::RCB_IMG .'/' . $oldFilename;
			if($oldFilename && file_exists($oldPathFile)) {
				unlink($oldPathFile);
			}
			$this->rcb_file_name = $saveFilename;
		}

		return $this->update();
	}

	public function filterQuery()
	{
		$request = request();
		$page_size = $request->get('n', 10);
		$DB = DB::table('rcbooks');

		$DB->where('rcb_remainder_flag', '!=', Settings::Deleted);
		// $DB->orderBy('llr_remainder_flag', 'DESC')->orderBy('llr_id', 'DESC');
		// const Pending = 0, Remainder = 1, Expired = 2, Completed = 3, Deleted = 4;
		$DB->orderByRaw("FIELD(rcb_remainder_flag , '1', '0', '3', '2', '4') ASC, rcb_id DESC");

		if ($this->rcb_id) {
			$DB->where('rcb_id', '=', $this->rcb_id);
		}
		if ($this->rcb_work) {
			$DB->where('rcb_work', '=', $this->rcb_work);
		}
		if ($this->rcb_customer_type) {
			$DB->where('rcb_customer_type', '=', $this->rcb_customer_type);
		}
		if ($this->rcb_remainder_flag) {
			$DB->where('rcb_remainder_flag', '=', $this->rcb_remainder_flag);
		}
		if ($this->rcb_reference) {
			$DB->where('rcb_reference', 'LIKE', '%' . $this->rcb_reference . '%');
		}
		if ($this->rcb_regno) {
			$DB->where('rcb_regno', 'LIKE', '%' . $this->rcb_regno . '%');
		}
		if ($this->rcb_vehicle_model) {
			$DB->where('rcb_vehicle_model', 'LIKE', '%' . $this->rcb_vehicle_model . '%');
		}
		if ($this->rcb_job_in_date) {
			$DB->where('rcb_job_in_date', '>=', $this->rcb_job_in_date);
		}
		if ($this->rcb_job_finished_on) {
			$DB->where('rcb_job_finished_on', '>=', $this->rcb_job_finished_on);
		}
		if ($this->rcb_chassis_no) {
			$DB->where('rcb_chassis_no', '=', $this->rcb_chassis_no);
		}
		if ($this->rcb_customer_name) {
			$DB->where('rcb_customer_name', 'LIKE', '%' . $this->rcb_customer_name . '%');
		}
		if ($this->rcb_payable_amount) {
			$DB->where('rcb_payable_amount', 'LIKE', '%' . $this->rcb_payable_amount . '%');
		}
		if ($this->rcb_paid_amount) {
			$DB->where('rcb_paid_amount', 'LIKE', '%' . $this->rcb_paid_amount . '%');
		}
		$RECORDS = $DB->paginate($page_size);
		return $RECORDS;
	}

	public static function datasent()
	{
		$counts = Rcbook::where('rcb_remainder_flag', Settings::Remainder)->count();
		return $counts;
	}

	public static function datasentexpired()
	{
		$counts = Rcbook::where('rcb_remainder_flag', Settings::Expired)->count();
		return $counts;
	}

} // end class Rcbook
