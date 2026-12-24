<?php

namespace App\Http\Controllers;

use App\Models\Rcbook;
use App\Models\License;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\Console\Input\Input;
// use Illuminate\Validation\Validator;

class LicenseController extends Controller
{
	public function index(Request $request)
	{
		$title = 'Manage Licenses';
		$License = new License;
		$License->lic_id = $request->get('lic_id');
		$License->lic_fullname = $request->get('lic_fullname');
		$License->lic_reference = $request->get('lic_reference');
		$License->lic_refnumber = $request->get('lic_refnumber');
		$License->lic_vehicle = $request->get('lic_vehicle');
		$License->lic_from_date = $request->get('lic_from_date');
		$License->lic_end_date = $request->get('lic_end_date');
		$License->lic_payable_amount = $request->get('lic_payable_amount');
		$License->lic_paid_amount = $request->get('lic_paid_amount');
		$License->lic_remainder_flag = $request->get('lic_remainder_flag');
		return view('licenses', compact(['title', 'License']));
	}

	/* function fetch_data(Request $request)
	{
		if ($request->ajax()) {
			$data = DB::table('llrs')->paginate(10);
			return view('licenses_grid', compact('data'))->render();
		}
	} */

	public function newlicense(Request $request)
	{
		$title = 'New License';
		$License = new License;
		$License->lic_paid_amount = 0;
		if ($request->post()) {
			$this->validate($request, [
				'fullname' => Settings::ruleCode('req_name'),
				'reference' => Settings::ruleCode('null_name'),
				'mobile' => Settings::ruleCode('req_mobile'),
				'email' => Settings::ruleCode('null_email'),
				'refnumber' => 'required|max:20|regex:/^[a-zA-Z0-9\-\,\.\/]+$/',
				'badge' => 'nullable',
				'vehicle' => 'nullable',
				'payable_amount' => 'required',
				'from_date' => [
					'required:date',
					function ($attribute, $value, $fail) {
						$today = date("Y-m-d");
						if ($value > $today) {
							$fail('Please select past or today date to ' . License::attributeLabel('lic_from_date'));
						}
					},
				],
				'end_date' => [
					'required:date',
					function ($attribute, $value, $fail) {
						$today = date("Y-m-d");
						$request = request();
						if ($request->end_date && $request->from_date) {
							$set_remainder_days = Settings::fieldData('set_remainder_days');
							$min_remainder_date = date('Y-m-d', strtotime('+' . $set_remainder_days . ' days', strtotime($request->from_date)));
							// $fail("value = $value , min_remainder_date = $min_remainder_date");
							if ($value < $min_remainder_date) {
								$fail('Select atleast ' . $set_remainder_days . ' days to ' . License::attributeLabel('lic_end_date'));
							}
						}
					},
				],
				'paidnow' => 'required|numeric|min:0',
				'paidnow' => [
					'required',
					function ($attribute, $value, $fail) use ($License) {
						$request = request();
						if ($request->payable_amount < $request->paidnow) {
							$fail('Please enter ' . License::attributeLabel('lic_paidnow') . ' less than or equal to ' . License::attributeLabel('lic_payable_amount'));
						}
					}
				],
				'paidat' => [
					function ($attribute, $value, $fail) use ($request) {
						if ($request->paidnow > 0 && !$request->paidat) {
							$fail(License::attributeLabel('lic_paidat') . ' should not be empty.');
						}
					}
				]
			], [
				'fullname.required' => License::attributeLabel('lic_fullname') . ' field is required! ',
				'from_date.required' => License::attributeLabel('lic_from_date') . ' field is required! ',
				'end_date.required' => License::attributeLabel('lic_end_date') . ' field is required! ',
				'refnumber.required' => License::attributeLabel('lic_refnumber') . ' field is required! ',
				'mobile.required' => License::attributeLabel('lic_mobile') . ' field is required! ',
				'payable_amount.required' => License::attributeLabel('lic_payable_amount') . ' field is required! ',
				'paidnow.required' => License::attributeLabel('lic_paidnow') . ' field is required! ',

				'refnumber.regex' => License::attributeLabel('lic_refnumber') . ' field is invalid! ',
				'fullname.regex' => License::attributeLabel('lic_fullname') . ' field is invalid! ',
				'mobile.regex' => License::attributeLabel('lic_mobile') . ' field is invalid! ',
				'reference.regex' => License::attributeLabel('lic_reference') . ' format is invalid. ',
				'paidnow.min' => License::attributeLabel('lic_paidnow') . ' must be at least 0. ',
				'mobile.min' => License::attributeLabel('lic_mobile') . ' must be at least 10. ',
				'mobile.max' => License::attributeLabel('lic_mobile') . ' must not be greater than 20 characters. ',

				'email.email' => License::attributeLabel('lic_email') . ' must be a valid email address. ',
			]);

			$validator = Validator::make($request->all(), [
				['q' => 'nullable|max:60|regex:/^[a-zA-Z\ \.]+$/',]
			]);
			if ($validator->fails()) {
				return response()->json($validator->messages(), Response::HTTP_BAD_REQUEST);
			} else {
				if ($License->addLicense($request)) {
					$otherErro['status'] = 200;
					$otherErro['message'] = 'The lecense saved successfully.';
					$otherErro['redirect'] = url("/license");
					Session::flash('success', $otherErro['message']);
				} else {
					$otherErro['staus'] = 103;
					$otherErro['message'] = 'Somthig went wrong';
				}
				return response()->json($otherErro, Response::HTTP_BAD_REQUEST);
			}
		}

		return view('newlicense', ['title' => $title, 'License' => $License]);
	}

	public function editLicense($id, Request $request)
	{
		$title = 'Edit License';
		$License =  License::where('lic_id', $id)->first();
		if (!$License || ($License && $License->lic_remainder_flag == Settings::Deleted)) {
			abort(404, "#$id record was not found");
		} else {
			$License->paidnow = 0;
			if ($request->post()) {
				// dd($request->post());
				$this->validate($request, [
					'fullname' => Settings::ruleCode('req_name'),
					'reference' => Settings::ruleCode('null_name'),
					'vehicle' => 'nullable:string',
					'refnumber' => Settings::ruleCode('req_app_number'),
					'mobile' => Settings::ruleCode('req_mobile'),
					'email' => Settings::ruleCode('null_email'),
					'from_date' => [
						'required:date',
						function ($attribute, $value, $fail) {
							$today = date("Y-m-d");
							if ($value > $today) {
								$fail('Please select past or today date to ' . License::attributeLabel('lic_from_date'));
							}
						},
					],
					'end_date' => [
						'required:date',
						function ($attribute, $value, $fail) {
							$today = date("Y-m-d");
							$request = request();
							if ($request->end_date && $request->from_date) {
								$set_remainder_days = Settings::fieldData('set_remainder_days');
								$min_remainder_date = date('Y-m-d', strtotime('+' . $set_remainder_days . ' days', strtotime($request->from_date)));
								if ($value < $min_remainder_date) {
									$fail('Select atleast ' . $set_remainder_days . ' days to ' . License::attributeLabel('lic_end_date'));
								}
							}
						},
					],

					'paidnow' => 'nullable|numeric|min:0',
					'paidnow' => [
						'nullable',
						function ($attribute, $value, $fail) use ($License) {
							$request = request();
							if ($License->lic_balance_amount < $request->paidnow) {
								$fail('Please enter ' . License::attributeLabel('lic_paidnow') . ' less than or equal to ' . License::attributeLabel('lic_balance_amount'));
							}
						}
					],
					'paidat' => [
						function ($attribute, $value, $fail) use ($request) {
							if ($request->paidnow > 0 && !$request->paidat) {
								$fail(License::attributeLabel('lic_paidat') . ' should not be empty.');
							}
						}
					]
				], [
					'fullname.required' => License::attributeLabel('lic_fullname') . ' field is required! ',
					'from_date.required' => License::attributeLabel('lic_from_date') . ' field is required! ',
					'end_date.required' => License::attributeLabel('lic_end_date') . ' field is required! ',
					'refnumber.required' => License::attributeLabel('lic_refnumber') . ' field is required! ',
					'mobile.required' => License::attributeLabel('lic_mobile') . ' field is required! ',
					'payable_amount.required' => License::attributeLabel('lic_payable_amount') . ' field is required! ',
					'paidnow.required' => License::attributeLabel('lic_paidnow') . ' field is required! ',

					'refnumber.regex' => License::attributeLabel('lic_refnumber') . ' field is invalid! ',
					'fullname.regex' => License::attributeLabel('lic_fullname') . ' field is invalid! ',
					'mobile.regex' => License::attributeLabel('lic_mobile') . ' field is invalid! ',
					'reference.regex' => License::attributeLabel('lic_reference') . ' format is invalid. ',
					'paidnow.min' => License::attributeLabel('lic_paidnow') . ' must be at least 0. ',
					'mobile.min' => License::attributeLabel('lic_mobile') . ' must be at least 10. ',
					'mobile.max' => License::attributeLabel('lic_mobile') . ' must not be greater than 20 characters. ',

					'email.email' => License::attributeLabel('lic_email') . ' must be a valid email address. ',

				]);

				$validator = Validator::make($request->all(), [
					'q' => 'nullable|max:60|regex:/^[a-zA-Z\ \.]+$/',
				]);
				if ($validator->fails()) {
					return response()->json($validator->messages(), Response::HTTP_BAD_REQUEST);
				} else {
					if ($t = $License->updateLicense($request)) {
						$otherErro['status'] = 200;
						$otherErro['message'] = 'The License (#' . $License->lic_id . ') updated successfully.';
						$otherErro['redirect'] = url("/license");
						Session::flash('success', $otherErro['message']);
					} else {
						$otherErro['staus'] = 103;
						$otherErro['message'] = 'Somthig went wrong';
					}
					return response()->json($otherErro, Response::HTTP_BAD_REQUEST);
				}
			} else {
				return view('editlicense', ['title' => $title, 'License' => $License]);
			}
		}
	}

	public function deleteLicense($lic_id)
	{
		$License = License::where('lic_id', $lic_id)->first();
		if (!$License) {
			abort(404, "#is record was not found!");
		}
		$License->lic_remainder_flag = Settings::Deleted;
		$License->update();
		// if ($License && $License->lic_file_name) {
		// 	$imgfilepath = public_path(Settings::LIC_IMG) . '/' . $License->lic_file_name;
		// 	if (file_exists($imgfilepath)) {
		// 		unlink($imgfilepath);
		// 	}
		// }
		// if ($License) {
		// 	$License->delete();
		// }
		Session::flash('danger', '#' . $lic_id . ' record was deleted.');
		return redirect()->route('license');
	}

	public function uploadToServer(Request $request)
	{
		$file = $request->file('file_name');
		if ($file !== null) {
			$name = $request->_token . '.' . $file->getClientOriginalExtension();
			$file->move(public_path(Settings::LIC_IMG), $name);
			return response()->json(['success' => 'Successfully uploaded.', 'file_name' => $name]);
		}
	}
} // end LicenseController
