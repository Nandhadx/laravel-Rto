@extends('layouts.panel')
@section('content')
	<section class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h1>{{ $title }}</h1>
				</div>
				<div class="col-sm-6">
					<ol class="breadcrumb float-sm-right">
						<li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
						<li class="breadcrumb-item active">{{ $title }}</li>
					</ol>
					{{-- {{$cart->cart_token}} --}}
					{{-- {{\App\Models\Settings::getvalue($cart,'cart_token',$cart->cart_token,'cart_total');}} --}}
				</div>
			</div>
		</div>
	</section>
	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="offset-md-1 col-md-10">
					<div class="card" style="">
						<div class="card-header bg-dark text-right">
							<h3 class="card-title">Cart</h3>
						</div>
						<div class="card-body">
							@if ($success = Session::get('success') || ($danger = Session::get('danger')))
								<div class="card-body">
									@if ($success = Session::get('success'))
										<div class="alert alert-success alert-block">
											<button type="button" class="close" data-dismiss="alert">×</button>
											<strong>{{ $success }}</strong>
										</div>
									@endif
									@if ($danger = Session::get('danger'))
										<div class="alert alert-danger alert-block">
											<button type="button" class="close" data-dismiss="alert">×</button>
											<strong>{{ $danger }}</strong>
										</div>
									@endif
								</div>
							@endif
							{{ Form::open(['url' => '/carts', 'method' => 'post', 'id' => 'new-cart-form', 'autocomplete' => 'off']) }}
							<div class="form-group">
								@csrf
								<div class="row ">
									{{ Form::hidden('cart_token', $cart->cart_token, ['class' => 'form-control']) }}
									<div class="col-sm-4">
										{{ Form::label('cart_quantity', $cart::attributeLabel('cart_quantity'), ['for' => 'cart_quantity', 'class' => 'required']) }}
										{{ Form::number('cart_quantity', $cart->cart_quantity, ['class' => 'form-control qty']) }}
									</div>
									<div class="col-sm-4">
										{{ Form::label('cart_prod_id', $cart::attributeLabel('cart_prod_id'), ['for' => 'cart_prod_id', 'class' => 'required']) }}
										{{ Form::select('cart_prod_id', [null => 'Type ' . $cart::attributeLabel('cart_prod_id')], $cart->cart_prod_id, ['class' => 'form-control code']) }}
									</div>
									<div class="col-sm-4">
										{{ Form::label('cart_amount', $cart::attributeLabel('cart_amount'), ['for' => 'cart_amount', 'class' => 'required']) }}
										{{ Form::number('cart_amount', $cart->cart_amount, ['class' => 'form-control']) }}
									</div>
								</div>
								<div class="col-md-12 mt-5">
									<div class="form-group">
										{{-- <a href="{{ url('/products') }}" class="btn btn-dark">Cancel</a> --}}
										<button type="" id="submit-button-cart" class="btn btn-md btn-dark">Add
											Sales</button>
									</div>
								</div>
							</div>
							{{ Form::close() }}
							<div class="table-responsive">
								<table class="table" id="cart table">
									<thead class="text-center bg-dark">
										<tr>
											<th scope="col">Sno:</th>
											<th scope="col">{{ $cart::attributeLabel('cart_prod_id') }}</th>
											<th scope="col">{{ $cart::attributeLabel('cart_prod_code') }}</th>
											<th scope="col">{{ $cart::attributeLabel('cart_amount') }}</th>
											<th scope="col">{{ $cart::attributeLabel('cart_quantity') }}</th>
											<th scope="col">{{ $cart::attributeLabel('cart_total') }}</th>
											<th scope="col">Delete</th>
										</tr>
									</thead>
									<tbody class="table-bordered">
										@php
											$Settings = new \App\Models\Settings();
											$data = $cart->filterQuery();
											$i = 1;
										@endphp
										@foreach ($data as $row)
											<tr>
												<td>{{ $i }}</td>
												<td>{{ $Settings::dispalyproductname($row->cart_prod_id, 'prod_name') }}
												</td>
												<td>{{ $Settings::dispalyproductname($row->cart_prod_id, 'prod_code') }}
												</td>
												<td>{{ $row->cart_amount }}&nbsp;&#8377;</td>
												<td>{{ $row->cart_quantity }}&nbsp;</td>
												<td>{{ $row->cart_amount * $row->cart_quantity }}&nbsp;&#8377;</td>
												<td><a href="{{ url('/delete-cart/' . $row->cart_id) }}"
														class="btn btn-sm btn-danger2 ask-confirm"
														data-prompt="Are tou sure want to delete?"><i
															class="fas fa-trash"></i></a></td>

											</tr>
											<?php $i++; ?>
										@endforeach
										@if (!count($data))
											<tr>
												<td class="text-center" colspan="5"> No records Found</td>
											</tr>
										@endif
										<tr class="bg-dark">
											<td colspan="5"></td>
											<td colspan="1" class="text-center">Total</td>
											<td colspan="1"><b>{{ $cart->cart_sum() }}&nbsp;&#8377;</b></td>
										</tr>
									</tbody>
									<td></td>
									<tfoot>
									</tfoot>
								</table>
								<div colspan="10">{{ $data->appends($_GET)->links() }}</div>
							</div>
							<div class="d-flex justify-content-around bg-dark mb-3">

								<div class="p-2 bd-highlight">Payable Amount<span>
										<h3>{{ $cart->cart_sum() }}&nbsp;&#8377; </h3>
								</div>

							</div>
							{{ Form::open(['url' => '/sales', 'method' => 'post', 'id' => 'new-sales-form', 'autocomplete' => 'off']) }}
							<div class="row mb-2">
								<div class="col-sm-3">
									{{ Form::label('sale_paid_amount', $sale::attributeLabel('sale_paid_amount'), ['for' => 'sale_paid_amount', 'class' => 'required']) }}
									{{ Form::text('sale_paid_amount', $sale->sale_paid_amount, ['class' => 'form-control']) }}
								</div>
								<div class="col-sm-3">
									<label for="paidnow" class="required">Bill Date</label>
									{{ Form::date('paidnow', $sale->paidnow, ['class' => 'form-control']) }}
								</div>

								<div class="col-sm-3">
									{{ Form::label('sale_fitting_on', $sale::attributeLabel('sale_fitting_on'), ['for' => 'sale_fitting_on']) }}
									{{ Form::date('sale_fitting_on', $sale->sale_fitting_on, ['class' => 'form-control']) }}
								</div>
								<div class="col-sm-3">
									{{ Form::label('sale_notes', $sale::attributeLabel('sale_notes'), ['for' => 'sale_notes']) }}
									{{ Form::text('sale_notes', $sale->sale_notes, ['class' => 'form-control']) }}
								</div>
							</div>
							<div class="row m-1">
								<div class="col-sm-4">
									{{ Form::label('sale_customer_name', $sale::attributeLabel('sale_customer_name'), ['for' => 'sale_customer_name', 'class' => 'required']) }}
									{{ Form::text('sale_customer_name', $sale->sale_customer_name, ['class' => 'form-control']) }}
								</div>

								<div class="col-sm-4">
									{{ Form::label('sale_customer_mobile', $sale::attributeLabel('sale_customer_mobile'), ['for' => 'sale_customer_mobile', 'class' => 'required']) }}
									{{ Form::text('sale_customer_mobile', $sale->sale_customer_mobile, ['class' => 'form-control']) }}
								</div>
								<div class="col-sm-4">
									{{ Form::label('sale_customer_address', $sale::attributeLabel('sale_customer_address'), ['for' => 'sale_customer_address', 'class' => 'required']) }}
									{{ Form::text('sale_customer_address', $sale->sale_customer_address, ['class' => 'form-control']) }}
								</div>
							</div>
							{{ Form::hidden('cart_token', $cart->cart_token, ['class' => 'form-control']) }}
							{{ Form::close() }}
							<div class="col-sm-2">
								<button class="mt-3 btn btn-lg btn-success" id="submit-button-sales">Bill</button>
							</div>
						</div>
					</div>
				</div>
			</div>
			<p>{{ $sale->sale_id }}</p>
		</div>
		<script>
			$('#submit-button-cart').click(function(e) {
				console.log('cart click');
				e.preventDefault();
				$.ajax({
					type: "POST",
					url: "/cart",
					data: $('#new-cart-form').serialize(),
					cache: false,
					success: function(response) {
						handleResponses(response, 'new-cart-form');
					},
					error: function(data) {
						handleResponses(data, 'new-cart-form');
					}
				});
			});
			$('.qty').change(function(e) {
				e.preventDefault();
				$(".code").val('').trigger('change');

			});

			$('#submit-button-sales').click(function(e) {
				console.log('sales click');
				e.preventDefault();
				$.ajax({
					type: "POST",
					url: "/sales",
					data: $('#new-sales-form').serialize(),
					cache: false,
					success: function(response) {
						handleResponses(response, 'new-sales-form');
					},
					error: function(data) {
						handleResponses(data, 'new-sales-form');
					}
				});
			});

			$('select.code').select2({
				width: '100%',
				ajax: {
					url: '/check-stock',
					dataType: 'json',
					allowClear: true,
					data: function(params) {
						return {
							q: params.term,
							code: $('.code').val(),
							qty: $('.qty').val(),
						};
					},
					processResults: function(data) {
						console.log(data);
						return {
							results: data
						};
					},
					cache: true
				}
			});

			// $('select.type').select2({
			//     width: '100%',
			//     ajax: {
			//         url: '/get-attributes',
			//         dataType: 'json',
			//         allowClear: true,
			//         data: function(params) {
			//             return {
			//                 q: params.term,
			//                 type: 'type'
			//             };
			//         },
			//         processResults: function(data) {
			//             console.log(data);
			//             return {
			//                 results: data
			//             };
			//         },
			//         cache: true
			//     }
			// });

			// $('select.color').select2({
			//     width: '100%',
			//     ajax: {
			//         url: '/get-attributes',
			//         dataType: 'json',
			//         allowClear: true,
			//         data: function(params) {
			//             return {
			//                 q: params.term,
			//                 type: 'color'
			//             };
			//         },
			//         processResults: function(data) {
			//             console.log(data);
			//             return {
			//                 results: data
			//             };
			//         },
			//         cache: true
			//     }
			// });

			// $('select.size').select2({
			//     width: '100%',
			//     ajax: {
			//         url: '/get-attributes',
			//         dataType: 'json',
			//         allowClear: true,
			//         data: function(params) {
			//             return {
			//                 q: params.term,
			//                 type: 'size'
			//             };
			//         },
			//         processResults: function(data) {
			//             console.log(data);
			//             return {
			//                 results: data
			//             };
			//         },
			//         cache: true
			//     }
			// });
			// $('select.model').select2({
			//     width: '100%',
			//     ajax: {
			//         url: '/get-attributes',
			//         dataType: 'json',
			//         allowClear: true,
			//         data: function(params) {
			//             return {
			//                 q: params.term,
			//                 type: 'model'
			//             };
			//         },
			//         processResults: function(data) {
			//             console.log(data);
			//             return {
			//                 results: data
			//             };
			//         },
			//         cache: true
			//     }
			// });

			$(document).on('select2:open', () => {
				document.querySelector('.select2-search__field').focus();
			});

			$(document).on('select2:open', (e) => {
				const selectId = e.target.id

				$(".select2-search__field[aria-controls='select2-" + selectId + "-results']").each(function(
					key,
					value,
				) {
					value.focus();
				})
			})
		</script>
	</section>
	<style>
		.select2-selection.select2-selection--single {
			height: auto !important;
		}
	</style>
@endsection
