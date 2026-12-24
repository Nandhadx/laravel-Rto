<?php

namespace App\Http\Controllers;

use App\Models\product;
use App\Models\Productnames;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index(Request $request)
	{
		//
		$title = 'Product';
		$product = new product;
		$product->prod_id           =  $request->get('prod_id');
		$product->prod_name         =  $request->get('prod_name');
		$product->prod_code         = $request->get('prod_code');
		$product->prod_attr_brands  =  $request->get('prod_attr_brands ');
		$product->prod_attr_color   =  $request->get('prod_attr_color');
		$product->prod_attr_type    =  $request->get('prod_attr_type');
		$product->prod_attr_size    =  $request->get('prod_attr_size');
		$product->prod_attr_model   =  $request->get('prod_attr_model');
		$product->prod_stock_total  =  $request->get('prod_stock_total');
		$product->prod_stock        =  $request->get('prod_stock');
		$product->prod_stock_added  =  $request->get('prod_stock_added');
		$product->prod_stock_updated =  $request->get('prod_stock_updated');

		if ($request->post()) {
			$this->validate($request, [

				'prod_name' => 'required|max:180|regex:/^[a-zA-Z0-9\&\ \.]+$/',
				'prod_code' => 'nullable',
				'prod_attr_brands' => 'nullable',
				'prod_attr_color' => 'nullable',
				'prod_attr_type' => 'nullable',
				'prod_attr_size' => 'nullable',
				'prod_attr_model' => 'nullable',
				'prod_stock_total' => 'required',
				'prod_stock' => 'nullable',
				'prod_stock_added' => 'nullable',
				'prod_stock_updated' => 'nullable',
			]);
			$validator = Validator::make($request->all(), [
				['q' => 'nullable|max:60|regex:/^[a-zA-Z\ \.]+$/',]
			]);
			if ($validator->fails()) {
				return response()->json($validator->messages(), Response::HTTP_BAD_REQUEST);
			} else {
				if ($product->addproduct($request)) {
					$otherErro['status'] = 200;
					$otherErro['message'] = 'The Product saved successfully.';
					$otherErro['redirect'] = url("/products");
					Session::flash('success', $otherErro['message']);
				} else {
					$otherErro['staus'] = 103;
					$otherErro['message'] = 'Somthing went wrong';
				}
				return response()->json($otherErro, Response::HTTP_BAD_REQUEST);
			}
		}

		return view('products', compact(['title', 'product']));
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function newproduct(Request $request)
	{
		$title = 'Product';
		$product = new product;
		return view('newproduct', compact(['title', 'product']));

	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\Response
	 */
	public function getName(Request $request)
	{
		// $Productnames = new Productnames;
		$data = [];
		$request = request();
		$q = $request->get('q', '');
		$prod = $request->get('prod', '');
		if ($q) {
			Log::error("prod=".gettype($prod));
			if($prod=='true'){
				$exist = Productnames::where('product_name', '=', $q)->limit(10)->first();
				if($exist){
					$data[] = ['id' => null, 'text' => 'Already exist '.$q.', so no need to select new '];
				} else {
					// Productnames::create(['product_name'=>$q]);
					// $id = DB::getPdo()->lastInsertId();
					$data[] = ['id' => $q, 'text' => $q];
				}
				Log::error("LINE1=".__LINE__);
			}else{
				Log::error("LINE2=".__LINE__);
				$RECORDS = Productnames::where('product_name', 'LIKE', $q.'%')->limit(10)->get();
				foreach ($RECORDS as $key => $Productnames) {
					$data[] = ['id' => $Productnames->id, 'text' => $Productnames->product_name];
				}
			}
		}
		return \json_encode($data);
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  \App\Models\product  $product
	 * @return \Illuminate\Http\Response
	 */
	public function show(product $product)
	{
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  \App\Models\product  $product
	 * @return \Illuminate\Http\Response
	 */
	public function edit(product $product)
	{
		//
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \App\Models\product  $product
	 * @return \Illuminate\Http\Response
	 */
	public function update(Request $request, product $product)
	{
		//
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  \App\Models\product  $product
	 * @return \Illuminate\Http\Response
	 */
	public function destroy(product $product)
	{
		//
	}
}
