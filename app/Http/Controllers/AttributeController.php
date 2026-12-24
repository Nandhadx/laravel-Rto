<?php

namespace App\Http\Controllers;

use App\Models\attribute;
use App\Models\product;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class AttributeController extends Controller
{

	public function index(Request $request)
	{
		$title = 'Product Options';
		$attribute = new attribute;
		$attribute->attr_id = $request->get('attr_id');
		$attribute->attr_type = $request->get('attr_type');
		$attribute->attr_value = $request->get('attr_value');
		if ($request->post()) {
			$this->validate($request, [
				// 'attr_type' => 'required',
				'attr_value' => 'required',
				'attr_type' => 'required|in:' . implode(',', \App\Models\Settings::getEnumValues('attributes', 'attr_type')),
			]);
			$validator = Validator::make($request->all(), [
				['q' => 'nullable|max:60|regex:/^[a-zA-Z\ \.]+$/',]
			]);
			if ($validator->fails()) {
				return response()->json($validator->messages(), Response::HTTP_BAD_REQUEST);
			} else {
				if ($attribute->addproduct($request)) {
					$otherErro['status'] = 200;
					$otherErro['message'] = 'The Product Attributes saved successfully.';
					$otherErro['redirect'] = url("/attributes");
					Session::flash('success', $otherErro['message']);
				} else {
					$otherErro['staus'] = 103;
					$otherErro['message'] = 'Somthing went wrong';
				}
				return response()->json($otherErro, Response::HTTP_BAD_REQUEST);
			}
		}
		// return view('attributes', ['title' => $title, 'attribute' => $attribute]);
		return view('attributes', compact(['title', 'attribute']));
	}

	public function getAttributes()
	{
		$data = [];
		$request = request();
		$q = $request->get('q', '');
		$type = $request->get('type', '');
		if ($q) {

			$RECORDS = attribute::where('attr_type', '=', $type)->where('attr_value', 'LIKE', "%$q%")->limit(10)->get();
			foreach ($RECORDS as $key => $attribute) {
				$data[] = ['id' => $attribute->attr_id, 'text' => $attribute->attr_value];
			}
		}
		return \json_encode($data);
	}

	public function getproductvalue()
	{
		$product= new product;
		$data = [];
		$request = request();
		$q = $request->get('q', '');
		// $type = $request->get('type', '');
		if ($q) {

			$RECORDS = product::where('prod_code', 'LIKE', "$%$q%")->orWhere('prod_name', 'LIKE', "%$q%")->limit(10)->get();
			foreach ($RECORDS as $key => $product) {
				$data[] = ['id' => $product->prod_id, 'text' => $product->prod_name,'prod_code' =>$product->prod_code];
			}
		}
		return \json_encode($data);
	}


	public function getproductcode()
	{
		$product= new product;
		$data = [];
		$request = request();
		$q = $request->get('q', '');
		if ($q) {

			$RECORDS = product::where('prod_code', 'LIKE', "$%$q%")->orWhere('prod_name', 'LIKE', "%$q%")->limit(10)->get();
			foreach ($RECORDS as $key => $product) {
				$data[] = ['id' => $product->prod_id, 'text' => $product->prod_name,'prod_code' =>$product->prod_code];
			}
		}
		return \json_encode($data);
	}

	public function store(Request $request)
	{
		//
	}


	public function show(attribute $attribute)
	{
		//
	}


	public function edit(attribute $attribute)
	{
		//
	}

	public function update(Request $request, attribute $attribute)
	{
		//
	}

	public function destroy(attribute $attribute)
	{
		//
	}
}
