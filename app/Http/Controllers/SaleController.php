<?php

namespace App\Http\Controllers;

use App\Models\sale;
use App\Models\cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Session;
use App\Models\Settings;
use Illuminate\Support\Facades\Log;

class SaleController extends Controller
{
	public function index(Request $request)
	{
		//
		$title = 'Sales';
		$cart = new cart;
		$sale = new sale;
		$settings=new Settings;
		if ($request->post()) {
			// Log::error("log".$request->post('cart_token'));
			$cart->cart_token=$request->cart_token;
			// dd($cart->cart_token);
			$data= $settings::getvalue($cart,'cart_token',$cart->cart_token,'cart_total');
			$this->validate($request, [

				// 'paidnow' =>' required',
				'sale_customer_name' =>Settings::ruleCode('req_name'),
				'sale_customer_mobile' =>Settings::ruleCode('req_mobile'),
				'sale_customer_address' =>'required',
				'sale_fitting_on' =>'nullable|date_format:Y-m-d',
				'sale_notes' => 'nullable|max:60|regex:/^[a-zA-Z0-9\ \.]+$/',
				'sale_paid_amount' => [
					'required:numeric',
					function ($attribute, $value, $fail) use ($data) {
						$request = request();
						if ($request->sale_paid_amount > $data ) {

							$fail('Enter With In Bill Amount');
						}
					}
				],

				'paidnow' => [
					'required:date',
					function ($attribute, $value, $fail) use ($request , $sale) {
						if($request->paidnow > date('Y-m-d') ) {
							$fail($sale::attributeLabel('paidnow') . ' Don\'t Enter Future Date .');
						}
					}
				],

			]);
			$validator = Validator::make($request->all(), [
				['q' => 'nullable|max:60|regex:/^[a-zA-Z\ \.]+$/',]
			]);
			if ($validator->fails()) {
				return response()->json($validator->messages(), Response::HTTP_BAD_REQUEST);
			} else {
				if ($sale->addsales($request)) {
					$otherErro['status'] = 200;
					$otherErro['message'] = 'The sale saved successfully.';
					$otherErro['redirect'] = url("/saleslist");
					Session::flash('success', $otherErro['message']);
				} else {
					$otherErro['staus'] = 103;
					$otherErro['message'] = 'Somthing went wrong';
				}
				return response()->json($otherErro, Response::HTTP_BAD_REQUEST);
			}
		}

		return view('sales', compact(['title', 'sale' ,'cart']));
	}

	public function salesview($id, Request $request)

	{
		//salesview
		$sale = new sale;
		$sale =  sale::where('sale_id', $id)->first();
		if (!$sale) {
			abort(404, "#$id record was not found");
		}
		$title = 'Sales';
		$cart = new cart;
		$cart->cart_sale_id=$id;
		$settings=new Settings;
		if ($request->post()) {
			// Log::error("log".$request->post());
			// dd($cart->cart_token);
			// $data= $settings::getvalue($cart,'cart_token',$cart->cart_token,'cart_total');
			$this->validate($request, [

				'sale_paid_amount' => [
					'required:numeric',
					function ($attribute, $value, $fail) use ($sale) {
						$request = request();
						if ($request->sale_paid_amount > $sale->sale_balance_amount ) {
							$fail('Enter With In Bill Amount');
						}
					}
				],

				'paidnow' => [
					'required:date',
					function ($attribute, $value, $fail) use ($request , $sale) {
						if($request->paidnow > date('Y-m-d') ) {
							$fail($sale::attributeLabel('paidnow') . ' Don\'t Enter Future Date .');
						}
					}
				]

			]);
			$validator = Validator::make($request->all(), [
				['q' => 'nullable|max:60|regex:/^[a-zA-Z\ \.]+$/',]
			]);
			if ($validator->fails()) {
				return response()->json($validator->messages(), Response::HTTP_BAD_REQUEST);
			} else {
				if ($sale->updatesales($request)) {
					$otherErro['status'] = 200;
					$otherErro['message'] = 'The sale saved successfully.';
					$otherErro['redirect'] = url("/saleslist");
					Session::flash('success', $otherErro['message']);
				} else {
					$otherErro['staus'] = 103;
					$otherErro['message'] = 'Somthing went wrong';
				}
				return response()->json($otherErro, Response::HTTP_BAD_REQUEST);
			}
		}

		return view('salesview', compact(['title', 'sale' ,'cart']));
	}


	public function saleslist(Request $request)
	{
		$title = 'Sales Manage';
		$sale= new sale;
		$sale->sale_customer_name = $request->get('sale_customer_name');
		$sale->sale_customer_mobile = $request->get('sale_customer_mobile');
		$sale->sale_customer_address = $request->get('sale_customer_address');
		$sale->sale_billed_on = $request->get('sale_billed_on');
		$sale->sale_fitting_on = $request->get('sale_fitting_on');
		$sale->sale_remainder = $request->get('sale_remainder');
		$sale->sale_id = $request->get('sale_id');

		return view('saleslist', compact(['title', 'sale']));
	}
}
