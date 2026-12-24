<?php

namespace App\Http\Controllers;

use App\Models\Llr;
use App\Models\User;
use App\Models\Rcbook;
use App\Models\product;
use App\Models\License;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
//use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
	public function login(Request $request)
	{
		return $this->index($request);
	}

	public function cronrun(Request $request)
	{
		if($request->get('run')=='remainder') {
			$RemainderCron = new \App\Console\Commands\RemainderCron;
			$RESULT = $RemainderCron->handle();
			return $RESULT ? ('<pre>'. $RESULT .'</pre>') : '';
		}
	}

	public function signout(Request $request)
	{
		Session::flush();
		Auth::logout();
		return redirect()->to(url(env('APP_URL')));
	}

	public function index(Request $request)
	{


		if (Session::get('id')) {
			return redirect()->to(url('/dashboard'));
		}
		$title = 'Login';
		$user = new User;
		if ($request->post()) {
			$request->validate([
				'email' => 'required|email',
				'password' => 'required'
			]);
			$remember_me = $request->has('remember') ? true : false;
			$email = $request->input('email');
			$password = $request->input('password');
			$user->email = $email;
			$user->password = $password;
			if (Auth::attempt(['email' => $email, 'password' => $password])) {
				$user = User::where('email', $email)->first();
				Auth::login($user);
				Session::put('id', $user->id);
				Session::flash('success', 'Logged In Successfully');
				return redirect()->to(url('/dashboard'));
			} else {
				Session::flash('danger', 'Invalid Credentials');
			}
		}

		return view('index', ['title' => $title, 'user' => $user]);
	}

	public function dashboard()
	{
		$llr = new llr;
		$title = 'Dashboard';
		// $RemainderCron = new \App\Console\Commands\RemainderCron;
		// $RemainderCron->handle();
		return view('dashboard', ['title' => $title, 'llr' => $llr]);
	}

	public function rcbook(Request $request)
	{
		$title = 'Manage RC Books';
		$Rcbook = new Rcbook;
		$Rcbook->rcb_id = $request->get('rcb_id');
		$Rcbook->rcb_work = $request->get('rcb_work');
		$Rcbook->rcb_regno = $request->get('rcb_regno');
		$Rcbook->rcb_vehicle_model = $request->get('rcb_vehicle_model');
		$Rcbook->rcb_job_in_date = $request->get('rcb_job_in_date');
		$Rcbook->rcb_job_finished_on = $request->get('rcb_job_finished_on');
		$Rcbook->rcb_chassis_no = $request->get('rcb_chassis_no');
		$Rcbook->rcb_fc_due = $request->get('rcb_fc_due');
		$Rcbook->rcb_gt_due = $request->get('rcb_gt_due');
		$Rcbook->rcb_puc_due = $request->get('rcb_puc_due');
		$Rcbook->rcb_mv_tax_due = $request->get('rcb_mv_tax_due');
		$Rcbook->rcb_permit_due = $request->get('rcb_permit_due');
		$Rcbook->rcb_insurance_due = $request->get('rcb_insurance_due');
		$Rcbook->rcb_customer_name = $request->get('rcb_customer_name');
		$Rcbook->rcb_customer_mobile = $request->get('rcb_customer_mobile');
		$Rcbook->rcb_customer_type = $request->get('rcb_customer_type');
		$Rcbook->rcb_customer_email = $request->get('rcb_customer_email');
		$Rcbook->rcb_remainder_flag = $request->get('rcb_remainder_flag');
		$Rcbook->rcb_payable_amount = $request->get('rcb_payable_amount');
		$Rcbook->rcb_paid_amount = $request->get('rcb_paid_amount');
		$Rcbook->rcb_balance_amount = $request->get('rcb_balance_amount');
		$Rcbook->rcb_reference = $request->get('rcb_reference');
		return view('rcbook', compact(['title', 'Rcbook']));
	}

	public function newrcbook(Request $request)
	{
		$Rcbook = new Rcbook;
		$title = 'New RC Book';

		if ($request->post()) {
			$validator = $this->validate(
				$request,
				[
					'rcb_work' => 'required',
					'rcb_chassis_no' => 'required',
					'rcb_customer_type' => 'required',
					'rcb_vehicle_model' => Settings::ruleCode('req_app_number'),
					'rcb_regno' => Settings::ruleCode('req_app_number'),
					'rcb_customer_name' => Settings::ruleCode('req_name'),
					'rcb_regno' => Settings::ruleCode('req_app_number'),
					'rcb_customer_mobile' => Settings::ruleCode('req_mobile'),
					'rcb_customer_email' => Settings::ruleCode('null_email'),
					'rcb_reference' => Settings::ruleCode('null_name'),
					'rcb_payable_amount' => Settings::ruleCode('req_number'),
					'rcb_paid_amount' => Settings::ruleCode('req_number'),
					'rcb_fc_due' => 'nullable:date',
					'rcb_gt_due' => 'nullable:date',
					'rcb_puc_due' => 'nullable:date',
					'rcb_mv_tax_due' => 'nullable:date',
					'rcb_permit_due' => 'nullable:date',
					'rcb_insurance_due' => 'nullable:date',
					'rcb_job_in_date' => [
						'required:date',
						function ($attribute, $value, $fail) {
							$today = date("Y-m-d");
							if ($value > $today) {
								$fail('Please select past or today date to ' . Rcbook::attributeLabel('rcb_job_in_date'));
							}
						},
					],
					'paidat' => [
						'required:date',
						function ($attribute, $value, $fail) use ($Rcbook) {
							$today = date("Y-m-d");
							$request = request();
							if ($request->paidat && $request->rcb_job_in_date) {
								if ($request->paidat < $request->rcb_job_in_date) {
									$fail($Rcbook::attributeLabel('paidat') . ' grater or equal ' . $Rcbook::attributeLabel('rcb_job_in_date'));
								}
							}
						},
					],
					'rcb_paid_amount' => [
						'required',
						function ($attribute, $value, $fail) {
							$request = request();
							if ($request->rcb_payable_amount < $request->rcb_paid_amount) {
								$fail('Please enter ' . Rcbook::attributeLabel('rcb_paid_amount') . ' less than or equal to ' . Rcbook::attributeLabel('rcb_payable_amount'));
							}
						}
					],
				],
				[
					'rcb_work.required' => Rcbook::attributeLabel('rcb_work') . ' is required. ',
					'rcb_regno.required' => Rcbook::attributeLabel('rcb_regno') . ' is required. ',
					'paidat.required' => Rcbook::attributeLabel('paidat') . ' is required. ',
					'rcb_chassis_no.required' => Rcbook::attributeLabel('rcb_chassis_no') . ' is required. ',
					'rcb_customer_type.required' => Rcbook::attributeLabel('rcb_customer_type') . ' is required. ',
					'rcb_customer_name.required' => Rcbook::attributeLabel('rcb_customer_name') . ' is required. ',
					'rcb_vehicle_model.required' => Rcbook::attributeLabel('rcb_vehicle_model') . ' is required. ',
					'rcb_job_in_date.required' => Rcbook::attributeLabel('rcb_job_in_date') . ' is required. ',
					'rcb_job_finished_on.required' => Rcbook::attributeLabel('rcb_job_finished_on') . ' is required. ',
					'rcb_paid_amount.required' => Rcbook::attributeLabel('rcb_paid_amount') . ' is required. ',
					'rcb_payable_amount.required' => Rcbook::attributeLabel('rcb_payable_amount') . ' is required. ',
					'rcb_customer_mobile.required' => Rcbook::attributeLabel('rcb_customer_mobile') . ' is required. ',

					'rcb_customer_name.max' => Rcbook::attributeLabel('rcb_customer_name') . ' must not be greater than 60 characters. ',
					'rcb_vehicle_model.max' => Rcbook::attributeLabel('rcb_vehicle_model') . ' must not be greater than 60 characters. ',
					'rcb_customer_mobile.max' => Rcbook::attributeLabel('rcb_customer_mobile') . ' must not be greater than 20 characters. ',
					'rcb_reference.max' => Rcbook::attributeLabel('rcb_reference') . ' must not be greater than 20 characters. ',

					'rcb_regno.regex' => Rcbook::attributeLabel('rcb_regno') . '  format is invalid. ',
					'rcb_customer_mobile.regex' => Rcbook::attributeLabel('rcb_customer_mobile') . '  format is invalid. ',
					'rcb_customer_name.regex' => Rcbook::attributeLabel('rcb_customer_name') . '  format is invalid. ',
					'rcb_vehicle_model.regex' => Rcbook::attributeLabel('rcb_vehicle_model') . '  format is invalid. ',
					'rcb_reference.regex' => Rcbook::attributeLabel('rcb_reference') . '  format is invalid. ',

					'rcb_customer_email.email' => Rcbook::attributeLabel('rcb_customer_email') . '  format is invalid. ',
				],
			);
			$validator = Validator::make($request->all(), [
				'q' => 'nullable|max:60|regex:/^[a-zA-Z\ \.]+$/',
			],
			);
			if ($validator->fails()) {
				return response()->json($validator->messages(), Response::HTTP_BAD_REQUEST);
			} else {
				if ($Rcbook->addRcbook($request)) {
					$otherErro['status'] = 200;
					$otherErro['message'] = 'The RC Book saved successfully.';
					$otherErro['redirect'] = url("/rcbook");
					Session::flash('success', $otherErro['message']);
				} else {
					$otherErro['staus'] = 103;
					$otherErro['message'] = 'Somthig went wrong';
				}
				return response()->json($otherErro, Response::HTTP_BAD_REQUEST);
			}
		}
		return view('newrcbook', compact('title', 'Rcbook'));
	}

	public function editRcbook($id, Request $request)
	{
		$title = 'Edit RC Books';
		$Rcbook =  Rcbook::where('rcb_id', $id)->first();
		if (!$Rcbook || ($Rcbook && $Rcbook->rcb_remainder_flag == Settings::Deleted)) {
			abort(404, "#$id record was not found");
			return false;
		}
		$Rcbook->paidnow = 0;
		$Rcbook->rcb_work = $Rcbook->rcb_work ? explode(',', $Rcbook->rcb_work) : [];
		if ($request->post()) {
			$this->validate(
				$request,
				[
					'rcb_work' => 'required',
					'rcb_chassis_no' => 'required:date',
					'rcb_customer_type' => 'required',
					'rcb_vehicle_model' => Settings::ruleCode('req_app_number'),
					'rcb_regno' => Settings::ruleCode('req_app_number'),
					'rcb_customer_name' => Settings::ruleCode('req_name'),
					'rcb_regno' => Settings::ruleCode('req_app_number'),
					'rcb_customer_mobile' => Settings::ruleCode('req_mobile'),
					'rcb_customer_email' => Settings::ruleCode('null_email'),
					'rcb_reference' => Settings::ruleCode('null_name'),
					'rcb_fc_due' => 'nullable:date',
					'rcb_gt_due' => 'nullable:date',
					'rcb_puc_due' => 'nullable:date',
					'rcb_mv_tax_due' => 'nullable:date',
					'rcb_permit_due' => 'nullable:date',
					'rcb_insurance_due' => 'nullable:date',
					'rcb_job_in_date' => [
						'required:date',
						function ($attribute, $value, $fail) {
							$today = date("Y-m-d");
							if ($value > $today) {
								$fail('Please select past or today date to ' . Rcbook::attributeLabel('rcb_job_in_date'));
							}
						},
					],

					'paidat' => [
						'nullable:date',
						function ($attribute, $value, $fail) use ($Rcbook) {
							$today = date("Y-m-d");
							$request = request();
							if ($request->paidat && $request->rcb_job_in_date) {
								if ($request->paidat < $request->rcb_job_in_date) {
									$fail($Rcbook::attributeLabel('paidat') . ' grater or equal ' . $Rcbook::attributeLabel('rcb_job_in_date'));
								}
							}
						},
					],
					'paidnow' => [
						'nullable:date',
						function ($attribute, $value, $fail) use ($Rcbook) {
							$request = request();
							if ($request->paidnow > 0 && $request->paidnow > $Rcbook->rcb_balance_amount) {
								$fail('Please enter ' . Rcbook::attributeLabel('paidnow') . ' less than or equal to ' . Rcbook::attributeLabel('rcb_balance_amount'));
							}
							if($request->paidnow>0 && !$request->paidat) {
								$fail('Please select ' . Rcbook::attributeLabel('paidat'));
							}
						}
					],
				],
				[
					'rcb_work.required' => Rcbook::attributeLabel('rcb_work') . ' is required. ',
					'rcb_regno.required' => Rcbook::attributeLabel('rcb_regno') . ' is required. ',
					'paidat.required' => Rcbook::attributeLabel('paidat') . ' is required. ',
					'rcb_chassis_no.required' => Rcbook::attributeLabel('rcb_chassis_no') . ' is required. ',
					'rcb_customer_type.required' => Rcbook::attributeLabel('rcb_customer_type') . ' is required. ',
					'rcb_customer_name.required' => Rcbook::attributeLabel('rcb_customer_name') . ' is required. ',
					'rcb_vehicle_model.required' => Rcbook::attributeLabel('rcb_vehicle_model') . ' is required. ',
					'rcb_job_in_date.required' => Rcbook::attributeLabel('rcb_job_in_date') . ' is required. ',
					'rcb_job_finished_on.required' => Rcbook::attributeLabel('rcb_job_finished_on') . ' is required. ',
					'rcb_paid_amount.required' => Rcbook::attributeLabel('rcb_paid_amount') . ' is required. ',
					'rcb_payable_amount.required' => Rcbook::attributeLabel('rcb_payable_amount') . ' is required. ',
					'rcb_customer_mobile.required' => Rcbook::attributeLabel('rcb_customer_mobile') . ' is required. ',

					'rcb_customer_name.max' => Rcbook::attributeLabel('rcb_customer_name') . ' must not be greater than 60 characters. ',
					'rcb_vehicle_model.max' => Rcbook::attributeLabel('rcb_vehicle_model') . ' must not be greater than 60 characters. ',
					'rcb_customer_mobile.max' => Rcbook::attributeLabel('rcb_customer_mobile') . ' must not be greater than 20 characters. ',
					'rcb_reference.max' => Rcbook::attributeLabel('rcb_reference') . ' must not be greater than 20 characters. ',

					'rcb_regno.regex' => Rcbook::attributeLabel('rcb_regno') . '  format is invalid. ',
					'rcb_customer_mobile.regex' => Rcbook::attributeLabel('rcb_customer_mobile') . '  format is invalid. ',
					'rcb_customer_name.regex' => Rcbook::attributeLabel('rcb_customer_name') . '  format is invalid. ',
					'rcb_vehicle_model.regex' => Rcbook::attributeLabel('rcb_vehicle_model') . '  format is invalid. ',
					'rcb_reference.regex' => Rcbook::attributeLabel('rcb_reference') . '  format is invalid. ',

					'rcb_customer_email.email' => Rcbook::attributeLabel('rcb_customer_email') . '  format is invalid. ',
				],

			);
			$validator = Validator::make(
				$request->all(),
				[
					'q' => 'nullable|max:60|regex:/^[a-zA-Z\ \.]+$/',
				]
			);
			if ($validator->fails()) {
				return response()->json($validator->messages(), Response::HTTP_BAD_REQUEST);
			} else {
				if ($Rcbook->editRcbook($request)) {
					// exit;
					$otherErro['status'] = 200;
					$otherErro['message'] = 'The RC Book saved successfully.';
					$otherErro['redirect'] = url("/rcbook");
					Session::flash('success', $otherErro['message']);
				} else {
					$otherErro['staus'] = 103;
					$otherErro['message'] = 'Somthig went wrong';
				}
				return response()->json($otherErro, Response::HTTP_BAD_REQUEST);
			}
		} else {
			return view('editrcbook', ['title' => $title, 'Rcbook' => $Rcbook]);
		}
	}

	public function uploadRcBook(Request $request)
	{
		$file = $request->file('rcb_file_name');
		if ($file !== null) {
			$name = md5(microtime().rand(0,999999).uniqid().$request->_token) . '.' . $file->getClientOriginalExtension();
			$file->move(public_path(Settings::RCB_IMG), $name);
			return response()->json(['success' => 'Successfully uploaded.', 'rcb_file_name' => $name]);
		}
	}

	public function uploadlicense(Request $request)
	{
		$file = $request->file('lic_file_name');
		if ($file !== null) {
			$name = md5(microtime().rand(0,999999).uniqid().$request->_token) . '.' . $file->getClientOriginalExtension();
			$file->move(public_path(Settings::LIC_IMG), $name);
			return response()->json(['success' => 'Successfully uploaded.', 'lic_file_name' => $name]);
		}
	}

	public function uploadllr(Request $request)
	{
		$file = $request->file('llr_file_name');
		if ($file !== null) {
			$name = md5(microtime().rand(0,999999).uniqid().$request->_token) . '.' . $file->getClientOriginalExtension();
			$file->move(public_path(Settings::LLR_IMG), $name);
			return response()->json(['success' => 'Successfully uploaded.', 'llr_file_name' => $name]);
		}
	}

	public function stocks(Request $request)
	{
		$product = new product;
		$product->prod_code = $request->get('prod_code');
		$product->prod_attr_brands = $request->get('prod_attr_brands');
		$product->prod_attr_color = $request->get('prod_attr_color');
		$product->prod_attr_type = $request->get('prod_attr_type');
		$product->prod_attr_size = $request->get('prod_attr_size');
		$product->prod_attr_mpodel = $request->get('prod_attr_mpodel');
		$product->prod_stock_total = $request->get('prod_stock_total');
		$product->prod_stock = $request->get('prod_stock');
		$product->prod_stock_added = $request->get('prod_stock_added');

		$title = 'Product Stocks';
		return view('stocks', compact('product', 'title'));
	}

	public function checkStock(Request $request) {
		$code = $request->get('q', '');
		$qty = $request->get('qty', 0);
		$json = [];
		$status = 422;
		if ($code && $qty > 0) {
			$stock_count = product::where('prod_name', 'LIKE', '%' . $code . '%')->where('prod_stock', '>', 0)->orWhere('prod_code', 'LIKE', '%' . $code . '%')->sum('prod_stock');
			// dd($stock_count);
			$stocks = product::where('prod_name', 'LIKE', '%' . $code . '%')->where('prod_stock', '>', 0)->orWhere('prod_code', 'LIKE', '%' . $code . '%')->groupBy('prod_name')->get();
			if ($qty <= $stock_count) {
				if ($stocks) {
					foreach ($stocks as $key => $product) {
						$json[] = ['id' => $product->prod_id, 'text' => $product->prod_name .' (' .$stock_count.' Stock)'];
					}
				}
			} else {
				$json[] = ['id' => null, 'text' => 'Product stock not available'];
			}
		} else {
			$json[] = ['id' => null, 'text' => 'Invalid quantity, name or code'];
		}
		return response()->json($json);
	}
	public function updatestocks(Request $request){
		$prod_stock = $request->post('prod_stock');
		$pid = $request->post('pid');
		$product =  product::where('prod_id', $pid)->first();
		$json['status'] = '422';
		$json['message'] = 'Unknown';
		if (!$product) {
			abort(404, "record was not found");
			return false;
		}

		$SALES_COUNT =$product->prod_stock_total -$product->prod_stock;
		// $OLD_STOCK = $product->prod_stock_total;
		$NEW_STOCK = $request->prod_stock;

		if(!$prod_stock) {
			$json['status'] = '422';
			$json['message'] = 'Invaild stock given';
			return response()->json($json);
		} else if(!is_numeric($prod_stock)) {
			$json['status'] = '422';
			$json['message'] = 'Total Stock shuld be number';
			return response()->json($json);
		} else if($NEW_STOCK < $SALES_COUNT) {
			$json['status'] = '422';
			$json['message'] = 'Total Stock shuld be grater than sales count';
			return response()->json($json);
		} else if ($product->updatestocks($request)) {
			$json['status'] = '200'	;
			$json['message'] = '#' . $pid.' Total stock and Balance calculation Updated Sucessfully';
			Session::flash('success', $json['message']);


		}
		return response()->json($json);

		// return $product;
	}
} // end class HomeController
