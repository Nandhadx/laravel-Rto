<?php

namespace App\Models;

use App\Models\attribute;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Settings extends Model
{
	use HasFactory;
	const DFORMAT = 'd/m/Y';
	const FFORMAT = 'd/m/Y H:i:s';
	const LIC_IMG = 'licenses';
	const LLR_IMG = 'llrs';
	const RCB_IMG = 'rcbooks';
	const PAGINATE = '10';

	public static function vehicleData()
	{
		$data = [
			'MCWG' => 'MCWG',
			'MCWOG' => 'MCWOG', // MC With Gear or M/CYCL.WG
			'LMV' => 'LMV',
			'IDP' => 'IDP',
			'Change Of Address' => 'Change Of Address',
			'DUPLICATE LICENSE' => 'DUPLICATE LICENSE',
		];
		return $data;
	}

	public static function futureDate($model, $attr)
	{
		$date = [
			'nullable:date',
			function ($attribute, $value, $fail) use ($model, $attr) {
				$today = date("Y-m-d");
				if ($value <= $today) {
					$fail('Please select future date to ' . $model::attributeLabel($attr));
				}
			},
		];
		return $date;
	}

	public static function ruleCode($type)
	{
		$data = [
			'req_name' => 'required|max:60|regex:/^[a-zA-Z0-9\ \.]+$/',
			'req_app_number' => 'required|max:60|regex:/^[a-zA-Z0-9\ \.\&\/\\\]+$/',
			'req_number' => 'required|max:20|regex:/^[0-9\.]+$/',
			'req_mobile' => 'required|max:20|regex:/^[0-9\+]{10,20}$/',
			'req_landline' => 'required|max:20|regex:/^[0-9\+]{7,20}$/',
			'req_email' => 'required|email|max:300',

			'null_name' => 'nullable|max:60|regex:/^[a-zA-Z0-9\ \.]+$/',
			'null_number' => 'nullable|max:60|regex:/^[a-zA-Z0-9\ \.]+$/',
			'null_mobile' => 'nullable|max:20|regex:/^[0-9\+]{10,20}$/',
			'null_email' => 'nullable|email|max:300',
		];
		return isset($data[$type]) ? $data[$type] : '';
	}

	public static function fieldData($field)
	{
		$Settings = Settings::where('set_id', 1)->first();
		if ($Settings && isset($Settings->$field)) {
			return $Settings->$field;
		}

		// if setting is migration or not found record default value for assignend few variables to runtime error
		if ($field == 'set_remainder_days') {
			// if setting is missgin then default hard code
			return 30;
		}
	}

	public static function badgeData()
	{
		$data = [
			'Badge' => 'Badge',
			'Heavy' => 'Heavy',
			'Conductor' => 'Conductor',
			'hazardous' => 'hazardous',
		];
		return $data;
	}

	public static function faIconsClass($key = "")
	{
		$data = [
			0 => ' fa fa-solid fa-id-card ', // License
			1 => ' fa fa-solid fa-id-badge ', // LLR
			2 => ' fa fa-sharp fa-solid fa-file-certificate',
			3 => ' fa  fa-th-list ', // Common Grid
			4 => ' fas fa-exclamation ', // Common Expired, Critical
			5 => ' fas fa-book-open', // RC Book
			6 => ' fas fa-cubes', // Stocks
			7 => ' fas fa-map-marker', // location
			8 => ' fas fa-coins', //coins
			9 => ' fas fa-user-tie', // user eith tie
		];
		return isset($data[$key]) ? $data[$key] : ' fa fa-star';
	}

	public static function customerTypeData($key = "")
	{
		$data = [
			1	=> 'Customer',
			2	=> 'Delar',
		];
		return isset($data[$key]) ? $data[$key] : $data;
	}

	public static function bookWorkData($key = "")
	{
		$data = [
			1	=> 'Alteration',
			2	=> 'Change Of Address',
			3	=> 'Duplicate',
			4	=> 'FC',
			5	=> 'Form 25',
			6	=> 'Gas Alteration',
			7	=> 'GV',
			8	=> 'HP Continuation',
			9	=> 'HP Endorsement',
			10	=> 'HP Termination',
			11	=> 'If Any Addable',
			12	=> 'Insurance',
			13	=> 'Name Transfer',
			14	=> 'NCP Clearance',
			15	=> 'New Permit',
			16	=> 'New Registration',
			17	=> 'NOC',
			18	=> 'NP',
			19	=> 'Permit Surrender',
			20	=> 'Re-Registration',
		];
		return isset($data[$key]) ? $data[$key] : (array) $data;
	}

	public static function seedLlr($default = 25)
	{
		$NOW = date('Y-m-d H:i:s');
		$inserData = [];
		$reference = ['Arun', 'Ravi', 'Gopi'];
		$vehicle = Settings::vehicleData();
		$badge = Settings::badgeData();
		for ($n = 1; $n <= $default; $n++) {
			$daysBefore = rand(25, 50);
			$fromDate =  date("Y-m-d", strtotime("-" . $daysBefore . " day"));
			$endDate =  date("Y-m-d", strtotime("+6 month"));
			$oneRecord['llr_fullname'] = ucwords(Settings::randomWord(rand(1, 2))); // one or two words
			$oneRecord['llr_reference'] = $reference[rand(0, 2)];
			$oneRecord['llr_number'] = Settings::randomString(16, 'bignum');
			$oneRecord['llr_mobile'] = Settings::randomNumber(10);
			$oneRecord['llr_email'] =  str_replace(' ', '', strtolower($oneRecord['llr_fullname'])) . '@gmail.com';
			$oneRecord['llr_vehicle'] = array_rand($vehicle);
			$oneRecord['llr_badge'] = array_rand($badge);
			$oneRecord['llr_from_date'] = $fromDate;
			$oneRecord['llr_end_date'] = $endDate;
			$oneRecord['llr_remainder_flag'] = 0;
			$oneRecord['llr_payable_amount'] = ceil(rand(500, 10000) / 100) * 100;
			$oneRecord['llr_paid_amount'] = ceil(rand(500, 1000) / 100) * 100;
			$oneRecord['llr_balance_amount'] = $oneRecord['llr_payable_amount'] - $oneRecord['llr_paid_amount'];
			$oneRecord['llr_paid_history'] = json_encode(['at' => $NOW, 'paidnow' => $oneRecord['llr_paid_amount'], 'balance' => $oneRecord['llr_balance_amount']]);
			$oneRecord['created_at'] = $NOW;
			$oneRecord['updated_at'] = $NOW;
			$inserData[] = $oneRecord;
		}

		DB::table('llrs')->insert($inserData);
	}

	public static function seedLicense($default = 25)
	{
		$NOW = date('Y-m-d H:i:s');
		$inserData = [];
		$reference = ['Arun', 'Ravi', 'Gopi'];
		$vehicle = Settings::vehicleData();
		$badge = Settings::badgeData();
		for ($n = 1; $n <= $default; $n++) {
			$daysBefore = rand(25, 50);
			$yearExpire = rand(3, 15);
			$fromDate =  date("Y-m-d", strtotime("-" . $daysBefore . " day"));
			$endDate =  date("Y-m-d", strtotime("+" . $yearExpire . " year"));
			$oneRecord['lic_fullname'] = ucwords(Settings::randomWord(rand(1, 2))); // one or two words
			$oneRecord['lic_reference'] = $reference[rand(0, 2)];
			$oneRecord['lic_refnumber'] = Settings::randomString(16, 'bignum');
			$oneRecord['lic_mobile'] = Settings::randomNumber(10);
			$oneRecord['lic_email'] =  str_replace(' ', '', strtolower($oneRecord['lic_fullname'])) . '@gmail.com';
			$oneRecord['lic_vehicle'] = array_rand($vehicle);
			$oneRecord['lic_badge'] = array_rand($badge);
			$oneRecord['lic_from_date'] = $fromDate;
			$oneRecord['lic_end_date'] = $endDate;
			$oneRecord['lic_remainder_flag'] = 0;
			$oneRecord['lic_payable_amount'] = ceil(rand(500, 10000) / 100) * 100;
			$oneRecord['lic_paid_amount'] = ceil(rand(500, 1000) / 100) * 100;
			$oneRecord['lic_balance_amount'] = $oneRecord['lic_payable_amount'] - $oneRecord['lic_paid_amount'];
			$oneRecord['lic_paid_history'] = json_encode(['at' => $NOW, 'paidnow' => $oneRecord['lic_paid_amount'], 'balance' => $oneRecord['lic_balance_amount']]);
			$oneRecord['created_at'] = $NOW;
			$oneRecord['updated_at'] = $NOW;
			$inserData[] = $oneRecord;
		}

		DB::table('licenses')->insert($inserData);
	}


	public static function seedRcbbok($default = 25)
	{
		$NOW = date('Y-m-d H:i:s');
		$inserData = [];
		$reference = ['Arun', 'Ravi', 'Gopi'];
		for ($n = 1; $n <= $default; $n++) {
			$daysBefore = rand(25, 50);
			$fromDate =  date("Y-m-d", strtotime("-" . $daysBefore . " day"));
			$bookWorkData =  Settings::bookWorkData();
			$bookWorkCount = count($bookWorkData);
			$months = rand(3, 36);
			$endDate =  date("Y-m-d", strtotime("+" . $months . " month"));



			// $rcb_gt_due = date()
			// $rcb_puc_due = date()
			// $rcb_mv_tax_due = date()
			// $rcb_permit_due = date()

			$dueDate = Settings::addDateFull($endDate, rand(1, 8), 'month', 'Y-m-d');
			$oneRecord['rcb_fc_due'] = $dueDate;
			$oneRecord['rcb_gt_due'] = $dueDate;
			$oneRecord['rcb_puc_due'] = $dueDate;
			$oneRecord['rcb_mv_tax_due'] = $dueDate;
			$oneRecord['rcb_permit_due'] = $dueDate;

			$bookWorkData = \App\Models\Settings::bookWorkData();
			$worksNo = rand(1, 4);
			$select = [];
			for ($w = 1; $w <= $worksNo; $w++) {
				$index = rand(1, 19);
				$select[$index] = $bookWorkData[$index];
			}
			$oneRecord['rcb_work'] = implode(',', array_keys($select));
			$oneRecord['rcb_regno'] = Settings::randomString(rand(8, 16), 'bignum');
			$oneRecord['rcb_vehicle_model'] = Settings::randomString(8, 'bignum');
			$oneRecord['rcb_job_in_date'] = $fromDate;
			$oneRecord['rcb_job_finished_on'] = $endDate;
			$oneRecord['rcb_chassis_no'] =  Settings::randomString(8, 'bignum');
			$oneRecord['rcb_customer_name'] = ucwords(Settings::randomWord(rand(1, 2))); // one or two words
			$oneRecord['rcb_customer_mobile'] = Settings::randomNumber(10);
			$oneRecord['rcb_customer_type'] = rand(1, 2);
			$oneRecord['rcb_reference'] = $reference[rand(0, 2)];
			$oneRecord['rcb_customer_email'] =  str_replace(' ', '', strtolower($oneRecord['rcb_customer_name'])) . '@gmail.com';
			$oneRecord['rcb_remainder_flag'] = 0;
			$oneRecord['rcb_status'] = 0;
			$oneRecord['rcb_payable_amount'] = ceil(rand(500, 10000) / 100) * 100;
			$oneRecord['rcb_paid_amount'] = ceil(rand(500, 1000) / 100) * 100;
			$oneRecord['rcb_balance_amount'] = $oneRecord['rcb_payable_amount'] - $oneRecord['rcb_paid_amount'];
			$oneRecord['rcb_paid_history'] = json_encode(['at' => $endDate, 'paidnow' => $oneRecord['rcb_paid_amount'], 'balance' => $oneRecord['rcb_balance_amount']]);
			$oneRecord['created_at'] = $NOW;
			$oneRecord['updated_at'] = $NOW;
			$inserData[] = $oneRecord;
		}

		DB::table('rcbooks')->insert($inserData);
	}


	public static function cleanString($string)
	{
		$string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.

		return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
	}

	const Pending = 0, Remainder = 1, Expired = 2, Completed = 3, Deleted = 4;
	public static function remainderData($status = '')
	{
		$remainderData = [
			self::Pending => 'Pending',
			self::Remainder => 'Remainder Call',
			self::Expired => 'Expired',
			self::Completed => 'Completed',
			self::Deleted => 'Deleted',
		];
		return isset($remainderData[$status]) ? $remainderData[$status] : $remainderData;
	}

	public static function dispalyDate($dateString, $format = '')
	{
		return date_format(date_create($dateString), $format ? $format : Settings::DFORMAT);
	}

	public static function dispalyattributes($data)
	{
		$name = DB::table('attributes')->where('attr_id', '=', $data)->pluck('attr_value')->first();
		return $name;
	}
	public static function dispalyproductname($data,$val)
	{
		$name = DB::table('products')->where('prod_id', '=', $data)->pluck($val)->first();
		return $name;
	}

	public static function getvalue($table,$where,$Whereval,$sumcolume='')
	{
		if($sumcolume){
			$data = $table::where($where,'=',$Whereval)->sum($sumcolume);
		} else{

			$data = $table::where($where,'=',$Whereval);
		}
		return $data;
	}


	public static function log($data)
	{
		$path_folder = public_path('elog');
		if (!file_exists($path_folder)) {
			mkdir($path_folder, 0644, TRUE);
		}
		$filename = public_path('elog') . '/' . date('d-m-Y') . '.log';
		$file = fopen($filename, 'a+');
		$log = '';
		if (is_array($data) || is_object($data)) {
			$log .= print_r($data, 1);
		} else {
			$log .= $data;
		}
		if ($log) {
			fwrite($file, $log);
		}
		fclose($file);
	}

	public static function randomString($length, $inc = 'all')
	{
		if (!is_numeric($length) || $length < 1) {
			return '';
		}

		if ($inc == 'number') {
			$characters = '0123456789';
		} else if ($inc == 'smallnum') {
			$characters = '0123456789abcdefghijklmnopqrstuvwxyz';
		} else if ($inc == 'bignum') {
			$characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
		} else if ($inc == 'small') {
			$characters = 'abcdefghijklmnopqrstuvwxyz';
		} else if ($inc == 'big') {
			$characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
		} else if ($inc == 'both') {
			$characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		} else {
			$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		}

		$randstring = '';
		for ($i = 1; $i <= $length; $i++) {
			$offset = rand(1, strlen($characters));
			if (!isset($characters[$offset])) {
				$i--;
				continue;
			} else {
				$randstring .= $characters[$offset];
			}
		}
		return $randstring;
	}

	public static function randomNumber($digit)
	{
		$code = '';
		readddigits:
		for ($i = 0; $i < $digit; $i++) {
			renumbernonzero:
			$onedigit = mt_rand(0, 9);
			if ($i == 0 && $onedigit == 0) {
				goto renumbernonzero;
			}
			$code .= $onedigit;
		}
		if (strlen($code) < $digit) {
			$digit = $digit - strlen($code);
			goto readddigits;
		}
		return $code;
	}

	public static function gridToolHtml($params = [])
	{
		$n = request()->get('n', 10);
		$new_url = isset($params['new_url']) ? $params['new_url'] : '';
		$new_btn = $new_url ? '<a href="' . url($new_url) . '" class="btn btn-dark pull-left"><i class="fa far fa-newspaper"></i> Add New</a>' : '';
		$manage_url = isset($params['manage_url']) ? $params['manage_url'] : '';
		return
			$new_btn . '
		<input type="hidden" name="page" value="' . request()->get('page', 1) . '">
		<button id="downloadexcel" title="Download Excel" type="button" class="btn btn-dark btn-md"><i class="fas fa-download"></i></button>
		<a class="btn btn-dark btn-md collapsed" title="Filter Form" data-toggle="collapse" href="#search-filter-form" aria-expanded="false"><i class="fas fa-filter"></i></a>

		<select name="n" id="number" class="form-control n-select">
			<option value="">- Page Size -</option>
			<option ' . ($n == 10 ? 'selected' : '') . ' value="10">10</option>
			<option ' . ($n == 25 ? 'selected' : '') . ' value="25">25</option>
			<option ' . ($n == 50 ? 'selected' : '') . ' value="50">50</option>
			<option ' . ($n == 100 ? 'selected' : '') . ' value="100">100</option>
			<option ' . ($n == 150 ? 'selected' : '') . ' value="150">150</option>
			<option ' . ($n == 200 ? 'selected' : '') . ' value="200">200</option>
		</select>

		';
	}

	public static function randomWord($len = 5)
	{
		$lorum = "Lorem Ipsum is simply dummy text of the printing and typesetting industry Lorem Ipsum has been the industrys standard dummy text ever since the when an unknown printer took a galley of type and scrambled it to make a type specimen book It has survived not only five centuries but also the leap into electronic typesetting remaining essentially unchanged It was popularised in the with the release of Letraset sheets containing Lorem Ipsum passages and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum";
		$lorum = explode(' ', $lorum);
		$randomWord = '';
		for ($i = 1; $i <= $len; $i++) {
			$randomWord .= (' ' . $lorum[rand(0, count($lorum) - 1)]);
		}
		return $randomWord;
	}

	public static function addDateFull($dateString, $value, $interval, $format = 'Y-m-d H:i:s')
	{
		$date = new \DateTime($dateString);
		$date->modify('+' . $value . ' ' . $interval);
		$date = $date->format($format);
		return $date;
	}

	public static function getEnumValues($table, $column)
	{
		$type = DB::select(DB::raw("SHOW COLUMNS FROM $table WHERE Field = '{$column}'"))[0]->Type;
		preg_match('/^enum\((.*)\)$/', $type, $matches);
		$enum = array();
		foreach (explode(',', $matches[1]) as $value) {
			$v = trim($value, "'");
			$enum[$v] = $v;
		}
		return $enum;
	}

	//   $enumoption = General::getEnumValues('table_name','column_name') ;
} // end Settings class
