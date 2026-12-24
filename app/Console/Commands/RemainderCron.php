<?php

namespace App\Console\Commands;

use App\Models\Llr;
use App\Models\Rcbook;
use App\Models\License;
use App\Models\Settings;
use App\Mail\RemainderMail;
use App\Models\sale;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class RemainderCron extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'remainder:cron';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Command description';

	// public $queue 			= 0; // mean it's new follow-up
	// public $yes				= 1; // mean it's on follow-up
	// public $expired			= 2; // mean it's expired follow-up (user not process further step)
	// public $completed		= 3; // mean it's completed follow-up
	public $PROCESS_LIMIT 	= 10; // don't give more than 5, because per scecond email more than system may slow, spam email or memory error make possibility
	public $LOG_PROCESS 	= '';
	public $FROM_MAIL		= '';
	public $MAIL_TO_CUSTOMER= false; // this doamin per hour 5 maily only can send so stopped the optional send remainder to customer email
	public $MAIL_TO_ADMIN   = false; // this doamin per hour 5 maily only can send so stopped the optional send remainder to customer email
	// Refer Settings.php const Pending = 0, Remainder = 1, Expired = 2, Completed = 3, Deleted = 4;

	public function __construct()
    {
		if(!$this->FROM_MAIL)
		{
			$FROM_MAIL = Settings::fieldData('set_from_email');
			if($FROM_MAIL) {
				$FROM_MAIL = 'admin@exciteon.com'; // to avoid error
			}
			$this->FROM_MAIL = $FROM_MAIL;
		}
		parent::__construct();
    }

	/**
	 * Execute the console command.
	 *
	 * @return int
	 */
	public function handle()
	{
		// set_error_handler(function ($errno, $errstr, $errfile, $errline) {
		// 	$LOG_ERROR = ('ERR_NO: ' . $errno . ', ERR_STR: ' . $errstr . ', ERR_FILE: ' . $errfile . ', ERR_LINE: ' . $errline);
		// 	$finalData = array();
		// 	$backtraceData = debug_backtrace();
		// 	foreach ($backtraceData as $key => $backRow) {
		// 		if (isset($backRow['file'])) { // && stripos($backRow['file'], 'protected')!==false
		// 			$finalDataOne['file'] = $backRow['file'];
		// 			$finalDataOne['line'] = isset($backRow['line']) ? $backRow['line'] : '';
		// 			$finalDataOne['function'] = isset($backRow['function']) ? $backRow['function'] : '';
		// 			$finalDataOne['class'] = isset($backRow['class']) ? $backRow['class'] : '';
		// 			$finalData[] = $finalDataOne;
		// 		}
		// 	}
		// 	$LOG_ERROR .= '<br>debug_backtrace<br><pre>' . print_r($finalData, 1) . '</pre>';
		// 	info($errstr . '' . $LOG_ERROR);
		// });

		$min = date('i');
		$FULL_LOG = '';
		// even minutes cron
		// DB::beginTransaction();
		if($min % 2 == 0) {
			$this->LOG_PROCESS = '';
			$this->LlrExpiredProcess();
			$FULL_LOG .= $this->LOG_PROCESS;

			$this->LOG_PROCESS = '';
			$this->LicenseExpiredProcess();
			$FULL_LOG .= $this->LOG_PROCESS;

			$this->LOG_PROCESS = '';
			$this->RcbookRemainderProcess();
			$FULL_LOG .= $this->LOG_PROCESS;
		} else {
			// odd minutes cron
			$this->LOG_PROCESS = '';
			$this->LlrRemainderProcess();
			$FULL_LOG .= $this->LOG_PROCESS;

			$this->LOG_PROCESS = '';
			$this->LicenseRemainderProcess();
			$FULL_LOG .= $this->LOG_PROCESS;

			$this->LOG_PROCESS = '';
			$this->gsmFittingRemainderProcess();
			$FULL_LOG .= $this->LOG_PROCESS;
		}
		// DB::rollBack();
		// DB::commit();

		return $FULL_LOG;
		// restore_error_handler();
	}

	private function gsmFittingRemainderProcess() {
		$TODAY			= date('Y-m-d');
		// before 1 month remainder
		$gsmfitAllSql = "SELECT * FROM sales WHERE sale_remainder = '". Settings::Pending ."' AND '$TODAY' >= ADDDATE(sale_fitting_on,INTERVAL 11 MONTH) LIMIT 0, $this->PROCESS_LIMIT";
		$gsmfitAll = DB::select($gsmfitAllSql);

		$tabbr = "<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		foreach ($gsmfitAll as $key => $Onesale) {
			$sale = sale::where('sale_id', $Onesale->sale_id)->first();
			$sale->sale_remainder = Settings::Remainder;
			$VIEW_URL = url('/salesview/' . $sale->sale_id);
			$subject = $sale::attributeLabel('sale_fitting_on').' Remainder - Bill ID #'.$sale->sale_id .' '.$sale->sale_customer_name;
			$body = "<p>Dear Customer,$tabbr $subject<br>";
			$body .= ($tabbr . $sale::attributeLabel('sale_id') . ': #' . $sale->sale_id . ',');
			$userBody = $body;

			$body .= ($tabbr . $sale::attributeLabel('sale_customer_name') . ': ' . $sale->sale_customer_name . ',');
			$body .= ($tabbr . $sale::attributeLabel('sale_customer_mobile') . ': ' . $sale->sale_customer_mobile . ',');
			$body .= ($tabbr . $sale::attributeLabel('sale_notes') . ': ' . $sale->sale_notes . ',');
			$body .= ($tabbr . '<a class="btn" href="' . $VIEW_URL . '">View</a></p>');

			$mailData = [
				'subject' => $subject,
				'body' => $body,
				'for' => 'queue',
				'url' => $VIEW_URL,
			];
			if($this->MAIL_TO_ADMIN) {
				Mail::to($this->FROM_MAIL)->send(new RemainderMail($mailData));
			}
			if ($this->MAIL_TO_CUSTOMER && $sale->sale_customer_email) {
				$userBody = str_replace('Hello Officer', 'Dear ' . $sale->sale_customer_name, $userBody);
				$mailData['body'] = $userBody;
				Mail::to($sale->sale_customer_email)->send(new RemainderMail($mailData));
			}
			$sale->update();
		} // end for
		if($this->LOG_PROCESS) {
			$this->LOG_PROCESS .= 'On = ' . date('H:i:s') . PHP_EOL;
			$this->LOG_PROCESS .= 'gsmfitAllSql = ' . $gsmfitAllSql . PHP_EOL . PHP_EOL;
			Settings::log(__FUNCTION__. "() " . $this->LOG_PROCESS);
			return $this->LOG_PROCESS;
		}
	}

	private function RcbookRemainderProcess() {
		$TODAY			= date('Y-m-d');
		// rcb_fc_due, rcb_gt_due, rcb__puc_due, rcb_mv_tax_due, rcb_permit_due, rcb_insurance_due
		$REMAINDER_DAYS	= Settings::fieldData('set_remainder_days');
		$RcbookAllSql = "SELECT * FROM rcbooks WHERE rcb_remainder_flag = '". Settings::Pending ."' AND
		(
			'$TODAY' >= SUBDATE(rcb_fc_due,INTERVAL $REMAINDER_DAYS DAY) OR
			'$TODAY' >= SUBDATE(rcb_gt_due,INTERVAL $REMAINDER_DAYS DAY) OR
			'$TODAY' >= SUBDATE(rcb_puc_due,INTERVAL $REMAINDER_DAYS DAY) OR
			'$TODAY' >= SUBDATE(rcb_mv_tax_due,INTERVAL $REMAINDER_DAYS DAY) OR
			'$TODAY' >= SUBDATE(rcb_permit_due,INTERVAL $REMAINDER_DAYS DAY) OR
			'$TODAY' >= SUBDATE(rcb_insurance_due,INTERVAL $REMAINDER_DAYS DAY)
		)
		LIMIT 0, $this->PROCESS_LIMIT";
		$RcbookAll = DB::select($RcbookAllSql);
		foreach ($RcbookAll as $key => $OneRcbook) {
			$this->LOG_PROCESS .= 'rcb_id = ' . $OneRcbook->rcb_id . ' processed ' . PHP_EOL;
			$Rcbook = Rcbook::where('rcb_id', $OneRcbook->rcb_id)->first();
			$Rcbook->rcb_remainder_flag = Settings::Remainder;
			$VIEW_URL = url('/edit-rcbook/' . $Rcbook->rcb_id);
			$Heading = [];
			if($Rcbook->rcb_fc_due) {
				$Heading[] = Rcbook::attributeLabel('rcb_fc_due');
			}
			if($Rcbook->rcb_gt_due) {
				$Heading[] = Rcbook::attributeLabel('rcb_gt_due');
			}
			if($Rcbook->rcb_puc_due) {
				$Heading[] = Rcbook::attributeLabel('rcb_puc_due');
			}
			if($Rcbook->rcb_mv_tax_due) {
				$Heading[] = Rcbook::attributeLabel('rcb_mv_tax_due');
			}
			if($Rcbook->rcb_permit_due) {
				$Heading[] = Rcbook::attributeLabel('rcb_permit_due');
			}
			if($Rcbook->rcb_insurance_due) {
				$Heading[] = Rcbook::attributeLabel('rcb_insurance_due');
			}
			$Heading = implode(', ', $Heading) . ' Remainder';

			$tab = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			$tabbr = "<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			$subject = $Heading . ' ' . $Rcbook::attributeLabel('rcb_regno') . " (" . $Rcbook->rcb_regno . ")";
			$body = "<p>Dear Customer,$tabbr $subject<br>";
			$body .= ($tabbr . $Rcbook::attributeLabel('rcb_customer_name') . ': ' . $Rcbook->rcb_customer_name . ',');
			$body .= ($tabbr . $Rcbook::attributeLabel('rcb_customer_mobile') . ': ' . $Rcbook->rcb_customer_mobile . ',');
			$body .= ($tabbr . $Rcbook::attributeLabel('rcb_regno') . ': ' . $Rcbook->rcb_regno . ',');
			$body .= ($tabbr . $Rcbook::attributeLabel('rcb_vehicle_model') . ': ' . $Rcbook->rcb_vehicle_model . ',');
			$body .= ($tabbr . $Rcbook::attributeLabel('rcb_fc_due') . ': ' . ($Rcbook->rcb_fc_due ? Settings::dispalyDate($Rcbook->rcb_fc_due) : '-') . ',');
			$body .= ($tabbr . $Rcbook::attributeLabel('rcb_gt_due') . ': ' . ($Rcbook->rcb_gt_due ? Settings::dispalyDate($Rcbook->rcb_gt_due) : '-') . ',');
			$body .= ($tabbr . $Rcbook::attributeLabel('rcb_puc_due') . ': ' . ($Rcbook->rcb_puc_due ? Settings::dispalyDate($Rcbook->rcb_puc_due) : '-') . ',');
			$body .= ($tabbr . $Rcbook::attributeLabel('rcb_mv_tax_due') . ': ' . ($Rcbook->rcb_mv_tax_due ? Settings::dispalyDate($Rcbook->rcb_mv_tax_due) : '-') . ',');
			$body .= ($tabbr . $Rcbook::attributeLabel('rcb_permit_due') . ': ' . ($Rcbook->rcb_permit_due ? Settings::dispalyDate($Rcbook->rcb_permit_due) : '-') . ',');
			$body .= ($tabbr . $Rcbook::attributeLabel('rcb_insurance_due') . ': ' . ($Rcbook->rcb_insurance_due ? Settings::dispalyDate($Rcbook->rcb_insurance_due) : '-') . ',');

			$body .= ($tabbr . $Rcbook::attributeLabel('rcb_payable_amount') . ': ' . $Rcbook->rcb_payable_amount . ',');
			$body .= ($tabbr . $Rcbook::attributeLabel('rcb_paid_amount') . ': ' . $Rcbook->rcb_paid_amount . ',');
			$body .= ($tabbr . $Rcbook::attributeLabel('rcb_balance_amount') . ': ' . $Rcbook->rcb_balance_amount);
			$userBody = $body;
			$body .= ($tabbr . '<a class="btn" href="' . $VIEW_URL . '">View</a></p>');
			$body .= ('<p>' . env('APP_NAME') . ',' . $tabbr . 'System automated email job</p>');
			$body .= '<p><a href="'. env('APP_URL') .'">Visit ' . env('APP_NAME') . '</a></p>';
			$userBody .= ('<p>' . env('APP_NAME') . ',' . $tabbr . 'Administrator</p>');
			$mailData = [
				'subject' => $subject,
				'body' => $body,
				'for' => 'queue',
				'url' => $VIEW_URL,
			];
			if($this->MAIL_TO_ADMIN) {
				Mail::to($this->FROM_MAIL)->send(new RemainderMail($mailData));
			}
			if ($this->MAIL_TO_CUSTOMER && $Rcbook->rcb_customer_email) {
				$userBody = str_replace('Hello Officer', 'Dear ' . $Rcbook->rcb_customer_name, $userBody);
				$mailData['body'] = $userBody;
				Mail::to($Rcbook->rcb_customer_email)->send(new RemainderMail($mailData));
			}
			$update = $Rcbook->update();
		}
		if($this->LOG_PROCESS) {
			$this->LOG_PROCESS .= 'On = ' . date('H:i:s') . PHP_EOL;
			$this->LOG_PROCESS .= 'RcbookAllSql = ' . $RcbookAllSql . PHP_EOL . PHP_EOL;
			Settings::log(__FUNCTION__. "() " . $this->LOG_PROCESS);
			return $this->LOG_PROCESS;
		}
	}

	private function LicenseExpiredProcess()
	{
		$TODAY			= date('Y-m-d');
		$LicenseAllSql = "SELECT * FROM licenses WHERE lic_remainder_flag != '". Settings::Expired ."' AND '$TODAY' >= lic_end_date LIMIT 0, $this->PROCESS_LIMIT";
		$LicenseAll = DB::select($LicenseAllSql);
		foreach ($LicenseAll as $key => $OneLicense) {
			$this->LOG_PROCESS .= 'lic_id = ' . $OneLicense->lic_id . ' processed ' . PHP_EOL;
			$License = License::where('lic_id', $OneLicense->lic_id)->first();
			$License->lic_remainder_flag = Settings::Expired;
			$VIEW_URL = url('/edit-license/' . $License->lic_id);
			$tab = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			$tabbr = "<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			$subject = "License is Expired " . $License::attributeLabel('lic_refnumber') . " (" . $License->lic_refnumber . ")";
			$body = "<p>Hello Officer,$tabbr $subject<br>";
			$body .= ($tabbr . $License::attributeLabel('lic_fullname') . ': ' . $License->lic_fullname . ',');
			$body .= ($tabbr . $License::attributeLabel('lic_mobile') . ': ' . $License->lic_mobile . ',');
			$body .= ($tabbr . $License::attributeLabel('lic_from_date') . ': ' . Settings::dispalyDate($License->lic_from_date) . ',');
			$body .= ($tabbr . $License::attributeLabel('lic_end_date') . ': ' . Settings::dispalyDate($License->lic_end_date) . ',');
			$body .= ($tabbr . $License::attributeLabel('lic_vehicle') . ': ' . $License->lic_vehicle . ',');
			$body .= ($tabbr . $License::attributeLabel('lic_badge') . ': ' . $License->lic_badge . ',');
			$userBody = $body;
			$body .= ($tabbr . '<a class="btn" href="' . $VIEW_URL . '">View</a></p>');
			$body .= ('<p>' . env('APP_NAME') . ',' . $tabbr . 'System automated email job</p>');
			$body .= '<p><a href="'. env('APP_URL') .'">Visit ' . env('APP_NAME') . '</a></p>';
			$userBody .= ('<p>' . env('APP_NAME') . ',' . $tabbr . 'Administrator</p>');
			$mailData = [
				'subject' => $subject,
				'body' => $body,
				'for' => 'queue',
				'url' => $VIEW_URL,
			];
			if($this->MAIL_TO_ADMIN) {
				Mail::to($this->FROM_MAIL)->send(new RemainderMail($mailData));
			}
			if ($this->MAIL_TO_CUSTOMER && $License->lic_email) {
				$userBody = str_replace('Hello Officer', 'Dear ' . $License->lic_fullname, $userBody);
				$mailData['body'] = $userBody;
				Mail::to($License->lic_email)->send(new RemainderMail($mailData));
			}
			$License->update();
		}
		if($this->LOG_PROCESS) {
			$this->LOG_PROCESS .= 'On = ' . date('H:i:s') . PHP_EOL;
			$this->LOG_PROCESS .= 'LicenseAllSql = ' . $LicenseAllSql . PHP_EOL . PHP_EOL;
			Settings::log(__FUNCTION__. "() " . $this->LOG_PROCESS);
			return $this->LOG_PROCESS;
		}
	}

	private function LicenseRemainderProcess()
	{
		$TODAY			= date('Y-m-d');
		$REMAINDER_DAYS	= Settings::fieldData('set_remainder_days');
		$LicenseAllSql = "SELECT * FROM licenses WHERE lic_remainder_flag = '". Settings::Pending ."' AND '$TODAY' >= SUBDATE(lic_end_date,INTERVAL $REMAINDER_DAYS DAY) LIMIT 0, $this->PROCESS_LIMIT";
		$LicenseAll = DB::select($LicenseAllSql);
		foreach ($LicenseAll as $key => $OneLicense) {
			$this->LOG_PROCESS .= 'lic_id = ' . $OneLicense->lic_id . ' processed ' . PHP_EOL;
			$License = License::where('lic_id', $OneLicense->lic_id)->first();
			$License->lic_remainder_flag = Settings::Remainder;
			$VIEW_URL = url('/edit-license/' . $License->lic_id);
			$tab = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			$tabbr = "<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			$subject = "License Renewal Remainder " . $License::attributeLabel('lic_refnumber') . " (" . $License->lic_refnumber . ")";
			$body = "<p>Hello Officer,$tabbr $subject<br>";
			$body .= ($tabbr . $License::attributeLabel('lic_fullname') . ': ' . $License->lic_fullname . ',');
			$body .= ($tabbr . $License::attributeLabel('lic_mobile') . ': ' . $License->lic_mobile . ',');
			$body .= ($tabbr . $License::attributeLabel('lic_from_date') . ': ' . Settings::dispalyDate($License->lic_from_date) . ',');
			$body .= ($tabbr . $License::attributeLabel('lic_end_date') . ': ' . Settings::dispalyDate($License->lic_end_date) . ',');
			$body .= ($tabbr . $License::attributeLabel('lic_vehicle') . ': ' . $License->lic_vehicle . ',');
			$body .= ($tabbr . $License::attributeLabel('lic_badge') . ': ' . $License->lic_badge . ',');
			$body .= ($tabbr . $License::attributeLabel('lic_payable_amount') . ': ' . $License->lic_payable_amount . ',');
			$body .= ($tabbr . $License::attributeLabel('lic_paid_amount') . ': ' . $License->lic_paid_amount . ',');
			$body .= ($tabbr . $License::attributeLabel('lic_balance_amount') . ': ' . $License->lic_balance_amount);
			$userBody = $body;
			$body .= ($tabbr . '<a class="btn" href="' . $VIEW_URL . '">View</a></p>');
			$body .= ('<p>' . env('APP_NAME') . ',' . $tabbr . 'System automated email job</p>');
			$body .= '<p><a href="'. env('APP_URL') .'">Visit ' . env('APP_NAME') . '</a></p>';
			$userBody .= ('<p>' . env('APP_NAME') . ',' . $tabbr . 'Administrator</p>');
			$mailData = [
				'subject' => $subject,
				'body' => $body,
				'for' => 'queue',
				'url' => $VIEW_URL,
			];
			if($this->MAIL_TO_ADMIN) {
				Mail::to($this->FROM_MAIL)->send(new RemainderMail($mailData));
			}
			if ($this->MAIL_TO_CUSTOMER && $License->lic_email) {
				$userBody = str_replace('Hello Officer', 'Dear ' . $License->lic_fullname, $userBody);
				$mailData['body'] = $userBody;
				Mail::to($License->lic_email)->send(new RemainderMail($mailData));
			}
			$License->update();
		}

		if($this->LOG_PROCESS) {
			$this->LOG_PROCESS .= 'On = ' . date('H:i:s') . PHP_EOL;
			$this->LOG_PROCESS .= 'LicenseAllSql = ' . $LicenseAllSql . PHP_EOL . PHP_EOL;
			Settings::log(__FUNCTION__. " = " . $this->LOG_PROCESS);
			return $this->LOG_PROCESS;
		}
	}

	private function LlrRemainderProcess()
	{
		$TODAY			= date('Y-m-d');
		$REMAINDER_DAYS	= Settings::fieldData('set_remainder_days');
		$LlrAllSql = "SELECT * FROM llrs WHERE llr_remainder_flag = '". Settings::Pending ."' AND '$TODAY' >= ADDDATE(llr_from_date, INTERVAL $REMAINDER_DAYS DAY) LIMIT 0, $this->PROCESS_LIMIT";
		$LlrAll = DB::select($LlrAllSql);
		foreach ($LlrAll as $key => $OneLlr) {
			$this->LOG_PROCESS .= 'llr_id = ' . $OneLlr->llr_id . ' processed ' . PHP_EOL;
			$Llr = Llr::where('llr_id', $OneLlr->llr_id)->first();
			$Llr->llr_remainder_flag = Settings::Remainder;
			$VIEW_URL = url('/edit-llr/' . $Llr->llr_id);
			$tab = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			$tabbr = "<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			$subject = "LLR to License Apply remainder " . $Llr::attributeLabel('llr_number') . " (" . $Llr->llr_number . ")";
			$body = "<p>Hello Officer,$tabbr $subject<br>";
			$body .= ($tabbr . $Llr::attributeLabel('llr_fullname') . ': ' . $Llr->llr_fullname . ',');
			$body .= ($tabbr . $Llr::attributeLabel('llr_mobile') . ': ' . $Llr->llr_mobile . ',');
			$body .= ($tabbr . $Llr::attributeLabel('llr_from_date') . ': ' . Settings::dispalyDate($Llr->llr_from_date) . ',');
			$body .= ($tabbr . $Llr::attributeLabel('llr_end_date') . ': ' . Settings::dispalyDate($Llr->llr_end_date) . ',');
			$body .= ($tabbr . $Llr::attributeLabel('llr_vehicle') . ': ' . $Llr->llr_vehicle . ',');
			$body .= ($tabbr . $Llr::attributeLabel('llr_badge') . ': ' . $Llr->llr_badge . ',');
			$body .= ($tabbr . $Llr::attributeLabel('llr_payable_amount') . ': ' . $Llr->llr_payable_amount . ',');
			$body .= ($tabbr . $Llr::attributeLabel('llr_paid_amount') . ': ' . $Llr->llr_paid_amount . ',');
			$body .= ($tabbr . $Llr::attributeLabel('llr_balance_amount') . ': ' . $Llr->llr_balance_amount);
			$userBody = $body;
			$body .= ($tabbr . '<a class="btn" href="' . $VIEW_URL . '">View</a></p>');
			$body .= ('<p>' . env('APP_NAME') . ',' . $tabbr . 'System automated email job</p>');
			$body .= '<p><a href="'. env('APP_URL') .'">Visit ' . env('APP_NAME') . '</a></p>';
			$userBody .= ('<p>' . env('APP_NAME') . ',' . $tabbr . 'Administrator</p>');
			$mailData = [
				'subject' => $subject,
				'body' => $body,
				'for' => 'queue',
				'url' => $VIEW_URL,
			];
			if($this->MAIL_TO_ADMIN) {
				Mail::to($this->FROM_MAIL)->send(new RemainderMail($mailData));
			}
			if ($this->MAIL_TO_CUSTOMER && $Llr->llr_email) {
				$userBody = str_replace('Hello Officer', 'Dear ' . $Llr->llr_fullname, $userBody);
				$mailData['body'] = $userBody;
				Mail::to($Llr->llr_email)->send(new RemainderMail($mailData));
			}
			$Llr->update();
		}

		if($this->LOG_PROCESS) {
			$this->LOG_PROCESS .= 'On = ' . date('H:i:s') . PHP_EOL;
			$this->LOG_PROCESS .= 'LlrAllSql = ' . $LlrAllSql . PHP_EOL . PHP_EOL;
			Settings::log(__FUNCTION__. " = " . $this->LOG_PROCESS);
			return $this->LOG_PROCESS;
		}
	}

	private function LlrExpiredProcess()
	{
		$TODAY			= date('Y-m-d');
		$LlrAllSql = "SELECT * FROM llrs WHERE llr_remainder_flag != '". Settings::Expired ."' AND '$TODAY' >= llr_end_date LIMIT 0, $this->PROCESS_LIMIT";
		$LlrAll = DB::select($LlrAllSql);
		foreach ($LlrAll as $key => $OneLlr) {
			$this->LOG_PROCESS .= 'llr_id = ' . $OneLlr->llr_id . ' processed ' . PHP_EOL;
			$Llr = Llr::where('llr_id', $OneLlr->llr_id)->first();
			$Llr->llr_remainder_flag = Settings::Expired;
			$VIEW_URL = url('/edit-llr/' . $Llr->llr_id);
			$tab = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			$tabbr = "<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			$subject = "LLR is expired " . $Llr::attributeLabel('llr_number') . " (" . $Llr->llr_number . ")";
			$body = "<p>Hello Officer,$tabbr $subject<br>";
			$body .= ($tabbr . $Llr::attributeLabel('llr_fullname') . ': ' . $Llr->llr_fullname . ',');
			$body .= ($tabbr . $Llr::attributeLabel('llr_mobile') . ': ' . $Llr->llr_mobile . ',');
			$body .= ($tabbr . $Llr::attributeLabel('llr_from_date') . ': ' . Settings::dispalyDate($Llr->llr_from_date) . ',');
			$body .= ($tabbr . $Llr::attributeLabel('llr_end_date') . ': ' . Settings::dispalyDate($Llr->llr_end_date) . ',');
			$body .= ($tabbr . $Llr::attributeLabel('llr_vehicle') . ': ' . $Llr->llr_vehicle . ',');
			$body .= ($tabbr . $Llr::attributeLabel('llr_badge') . ': ' . $Llr->llr_badge . ',');
			$userBody = $body;
			$body .= ($tabbr . '<a class="btn" href="' . $VIEW_URL . '">View</a></p>');
			$body .= ('<p>' . env('APP_NAME') . ',' . $tabbr . 'System automated email job</p>');
			$body .= '<p><a href="'. env('APP_URL') .'">Visit ' . env('APP_NAME') . '</a></p>';
			$userBody .= ('<p>' . env('APP_NAME') . ',' . $tabbr . 'Administrator</p>');
			$mailData = [
				'subject' => $subject,
				'body' => $body,
				'for' => 'queue',
				'url' => $VIEW_URL,
			];
			if($this->MAIL_TO_ADMIN) {
				Mail::to($this->FROM_MAIL)->send(new RemainderMail($mailData));
			}

			if ($this->MAIL_TO_CUSTOMER && $Llr->llr_email) {
				$userBody = str_replace('Hello Officer', 'Dear ' . $Llr->llr_fullname, $userBody);
				$mailData['body'] = $userBody;
				Mail::to($Llr->llr_email)->send(new RemainderMail($mailData));
			}
			$Llr->update();
		}
		if($this->LOG_PROCESS) {
			$this->LOG_PROCESS .= 'On = ' . date('H:i:s') . PHP_EOL;
			$this->LOG_PROCESS .= 'LlrAllSql = ' . $LlrAllSql . PHP_EOL . PHP_EOL;
			Settings::log(__FUNCTION__. " = " . $this->LOG_PROCESS);
			return $this->LOG_PROCESS;
		}
	}
}
