<?php

namespace App\Http\Controllers;

use App\Models\Llr;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class LlrController extends Controller
{
	public function index(Request $request)
	{
		$title = 'Manage LLR';
		$llr = new llr;
		$llr->llr_id = $request->get('llr_id');
		$llr->llr_fullname = $request->get('llr_fullname');
		$llr->llr_reference = $request->get('llr_reference');
		$llr->llr_number = $request->get('llr_number');
		$llr->llr_vehicle = $request->get('llr_vehicle');
		$llr->llr_from_date = $request->get('llr_from_date');
		$llr->llr_end_date = $request->get('llr_end_date');
		$llr->llr_payable_amount = $request->get('llr_payable_amount');
		$llr->llr_paid_amount = $request->get('llr_paid_amount');
		$llr->llr_remainder_flag = $request->get('llr_remainder_flag');
		return view('LLR', compact(['title', 'llr']));
	}


	public function deletellr($llr_id)
	{
		$llr = Llr::where('llr_id', $llr_id)->first();
		if (!$llr) {
			abort(404, "#is record was not found!");
		}
		if ($llr && $llr->llr_file_name) {
			$imgfilepath = public_path(Settings::LLR_IMG) . '/' . $llr->llr_file_name;
			if (file_exists($imgfilepath)) {
				unlink($imgfilepath);
			}
		}
		if ($llr) {
			$llr->delete();
		}
		Session::flash('danger', '#' . $llr_id . ' record was deleted.');
		return redirect()->route('llr');
	}

	public function uploadToServer(Request $request)
	{
		$file = $request->file('file_name');
		if ($file !== null) {
			$name = $request->_token . '.' . $file->getClientOriginalExtension();
			$file->move(public_path(Settings::LLR_IMG), $name);
			return response()->json(['success' => 'Successfully uploaded.', 'file_name' => $name]);
		}
	}

	public function newllr(Request $request)
	{
		$title = 'New LLR';
		$llr = new Llr;
		if ($request->post()) {
			// return print_r($request->payable_amount,1);
			$this->validate($request, [
				'fullname' => Settings::ruleCode('req_name'),
				'reference' => Settings::ruleCode('null_name'),
				'number' => Settings::ruleCode('req_app_number'),
				'mobile' => Settings::ruleCode('req_mobile'),
				'email' => Settings::ruleCode('null_email'),
				'vehicle' => 'required',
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
								$fail('Select atleast ' . $set_remainder_days . ' days to ' . Llr::attributeLabel('llr_end_date'));
							}
						}
					},
				],
				'from_date' => [
					'required:date',
					function ($attribute, $value, $fail) {
						$today = date("Y-m-d");
						if ($value > $today) {
							$fail('Please select past or today date to ' . Llr::attributeLabel('llr_from_date'));
						}
					},
				],
				'payable_amount' => Settings::ruleCode('req_number'),
				'paidnow' => 'required|numeric|min:0',
				'paidat' => 'nullable:date',
				'paidat' => [
					function ($attribute, $value, $fail) use ($request) {
						if($request->paidnow >0 && !$request->paidat) {
							$fail(Llr::attributeLabel('llr_paidat') . ' should not be empty.');
						}
					}
				],

				'paidnow' => [
					'required',
					function ($attribute, $value, $fail) {
						$request = request();
						if ($request->payable_amount < $request->paidnow) {
							$fail('Please enter ' . Llr::attributeLabel('llr_paidnow') . ' less than or equal to ' . Llr::attributeLabel('llr_payable_amount'));
						}
					}
				],
			], [
				'fullname.required' => Llr::attributeLabel('llr_fullname') . ' field is required. ',
				'from_date.required' => Llr::attributeLabel('llr_from_date') . ' field is required. ',
				'end_date.required' => Llr::attributeLabel('llr_end_date') . ' field is required. ',
				'number.required' => Llr::attributeLabel('llr_number') . ' field is required. ',
				'mobile.required' => Llr::attributeLabel('llr_mobile') . ' field is required. ',
				'paidnow.required' => Llr::attributeLabel('llr_paidnow') . ' field is required. ',

				'email.email' => Llr::attributeLabel('llr_email') . ' is not a valid address! ',

				'fullname.max' => Llr::attributeLabel('llr_fullname') . ' must not be greater than 60 characters@ ',
				'reference.max' => Llr::attributeLabel('llr_reference') . ' must not be greater than 60 characters. ',
				'number.max' => Llr::attributeLabel('llr_number') . ' must not be greater than 60 characters. ',
				'mobile.max' => Llr::attributeLabel('llr_mobile') . ' must not be greater than 20 characters. ',
				'paidnow.min' => Llr::attributeLabel('llr_reference') . ' must be at least 0. ',

				'fullname.regex' => Llr::attributeLabel('llr_fullname') . ' is invalid. ',
				'reference.regex' => Llr::attributeLabel('llr_reference') . ' is invalid. ',
				'number.regex' => Llr::attributeLabel('llr_number') . ' is invalid. ',
				'mobile.regex' => Llr::attributeLabel('llr_mobile') . ' is invalid. ',
			]);
			$validator = Validator::make($request->all(), [
				'q' => 'nullable|max:60|regex:/^[a-zA-Z\ \.]+$/',
			]);
			if ($validator->fails()) {
				return response()->json($validator->messages(), Response::HTTP_BAD_REQUEST);
			} else {
				if ($llr->addllr($request)) {
					$otherErro['status'] = 200;
					$otherErro['message'] = 'The LLR saved successfully.';
					$otherErro['redirect'] = url("/llr");
					Session::flash('success', $otherErro['message']);
				} else {
					$otherErro['staus'] = 103;
					$otherErro['message'] = 'Something Went Wrong';
				}
				return response()->json($otherErro, Response::HTTP_BAD_REQUEST);
			}
		}
		return view('newllr', ['title' => $title, 'llr' => $llr]);
	}



	public function editLlr($id, Request $request)
	{
		$title = 'Edit llr';
		$llr =  Llr::where('llr_id', $id)->first();
		$llr->paidnow = 0;
		if (!$llr || ($llr && $llr->llr_remainder_flag == Settings::Deleted)) {
			abort(404, "#$id record was not found");
		} else {
			if ($request->post()) {
				$this->validate($request, [
					'fullname' => Settings::ruleCode('req_name'),
					'reference' => Settings::ruleCode('null_name'),
					'number' => Settings::ruleCode('req_app_number'),
					'mobile' => Settings::ruleCode('req_mobile'),
					'email' => Settings::ruleCode('null_email'),
					'paidnow' => 'required|numeric|min:0',
					'paidnow' => [
						'nullable',
						function ($attribute, $value, $fail) use ($llr) {
							$request = request();
							if ($request->paidnow > $llr->llr_balance_amount) {
								$fail('Please enter ' . Llr::attributeLabel('llr_paid_amount') . ' less than or equal to ' . Llr::attributeLabel('llr_balance_amount'));
							}
						}
					],
					'paidat' => 'nullable|date',
					'from_date' => 'required:date',
					'end_date' => 'required:date',
					'paidat' => 'nullable:date',
					'paidat' => [
						function ($attribute, $value, $fail) use ($request) {
							if($request->paidnow >0 && !$request->paidat) {
								$fail(Llr::attributeLabel('llr_paidat') . ' should not be empty.');
							}
						}
					]
				], [
					'fullname.required' => Llr::attributeLabel('llr_fullname') . ' field is required! ',
					'from_date.required' => Llr::attributeLabel('llr_from_date') . ' field is required! ',
					'end_date.required' => Llr::attributeLabel('llr_end_date') . ' field is required! ',
					'number.required' => Llr::attributeLabel('llr_number') . ' field is required! ',
					'mobile.required' => Llr::attributeLabel('llr_mobile') . ' field is required! ',

					'email.email' => Llr::attributeLabel('llr_email') . ' is not a valid address! ',

					'fullname.max' => Llr::attributeLabel('llr_fullname') . ' must not be greater than 60 characters. ',
					'reference.max' => Llr::attributeLabel('llr_reference') . ' must not be greater than 60 characters. ',
					'number.max' => Llr::attributeLabel('llr_number') . ' must not be greater than 60 characters. ',
					'mobile.max' => Llr::attributeLabel('llr_mobile') . ' must not be greater than 20 characters. ',

					'paidnow.min' => Llr::attributeLabel('llr_paidnow') . ' must be at least 0. ',

					'fullname.regex' => Llr::attributeLabel('llr_fullname') . ' is invalid. ',
					'reference.regex' => Llr::attributeLabel('llr_reference') . ' is invalid. ',
					'number.regex' => Llr::attributeLabel('llr_number') . ' is invalid. ',
					'mobile.regex' => Llr::attributeLabel('llr_mobile') . ' is invalid. ',
				]);
				$validator = Validator::make($request->all(), [
					'q' => 'nullable|max:60|regex:/^[a-zA-Z\ \.]+$/',
				]);
				if ($validator->fails()) {
					return response()->json($validator->messages(), Response::HTTP_BAD_REQUEST);
				} else {
					if ($llr->updatellr($request)) {
						$otherErro['status'] = 200;
						$otherErro['message'] = 'The LLR (#'. $llr->llr_id .') update successfully.';
						$otherErro['redirect'] = url("/llr");
						Session::flash('success', $otherErro['message']);
					} else {
						$otherErro['staus'] = 103;
						$otherErro['message'] = 'Somthig went wrong';
					}
					return response()->json($otherErro, Response::HTTP_BAD_REQUEST);
				}
			} else {
				return view('editllr', ['title' => $title, 'llr' => $llr]);
			}
		}
	}
}
