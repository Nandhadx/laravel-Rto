<?php

namespace App\Http\Controllers;

use App\Models\cart;
use App\Models\product;
use App\Models\sale;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    //
	public function index(Request $request)
	{
		$title = 'Sales';
		$cart = new cart;
		$sale = new sale;
		$cart->cart_token = $request->get('t', Settings::randomString(40,'smallnum'));
		if ($request->post()) {
			$cart->cart_token = $request->post('cart_token');
			$this->validate($request, [
				'cart_sale_id' =>'nullable',
				// 'cart_prod_id' =>'required',
				'cart_prod_id' => [
					'required',
					function ($attribute, $value, $fail) use ($cart,$request) {
						$request = request();
						$product = product::where('prod_id', $request->cart_prod_id)->first();
						if($product) {
							$var= $cart::where('cart_prod_code', $product->prod_code)->where('cart_token', '=', $cart->cart_token)->count('cart_id');
							if ( $var>0) {
								$fail('Already Exist In Cart');
							}
						}
					}
				],

				'cart_quantity' =>'required',
				'cart_quantity' => [
					'required:numeric',
					function ($attribute, $value, $fail) use ($cart,$request) {
						$request = request();
						$product = product::where('prod_id', $request->cart_prod_id)->first();
						if($product) {
							$var= $cart::where('cart_prod_code', $product->prod_code)->where('cart_token', '=', $cart->cart_token)->count('cart_id');
							if ( $var>0) {
								$fail('Already Exist In Cart');
							}
						}
					}
				],
				// 'cart_quantity' =>'required',
				'cart_amount' =>'required',
				'cart_total' =>'nullable',
				'cart_status' =>'nullable',
				'created_at' =>'nullable',
				'updated_at' =>'nullable',
			]);
			$validator = Validator::make($request->all(), [
				['q' => 'nullable|max:60|regex:/^[a-zA-Z\ \.]+$/',]
			]);
			if ($validator->fails()) {
				return response()->json($validator->messages(), Response::HTTP_BAD_REQUEST);
			} else {
				// Log::error("cart_prod_id=".$request->cart_prod_id);
				$product = \App\Models\product::where('prod_id','=',$request->cart_prod_id)->first();
				$cart->cart_prod_code = $product->prod_code;
				if ($cart->addcart($request)) {
					$otherErro['status'] = 200;
					$prod_name = $product->prod_name;
					$otherErro['message'] = $prod_name . ' added successfully.';
					$otherErro['cart_token'] = $request->cart_token ? $request->cart_token : '';
					$otherErro['redirect'] = url("/cart?t=".$otherErro['cart_token']);
					Session::flash('success', $otherErro['message']);
				} else {
					$otherErro['staus'] = 103;
					$otherErro['message'] = 'Somthing went wrong';
				}
				return response()->json($otherErro, Response::HTTP_BAD_REQUEST);
			}
		}
		return view('cart', compact('title','cart','sale'));

	}

	public function deletecart($cart_id)
	{
		DB::table('cart')->where('cart_id', $cart_id)->delete();
		return redirect()->back();

	}
}
