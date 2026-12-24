@extends('layouts.panel')
@section('content')
	<section class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h1>Sales Manager</h1>
				</div>
				<div class="col-sm-6">
					<ol class="breadcrumb float-sm-right">
						<li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
						<li class="breadcrumb-item active">{{ $title }}</li>
					</ol>
				</div>
			</div>
		</div>
	</section>
	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-12 offset-md-0">
					<div class="card card-dark">
						<div class="card-header">
							<h3 class="card-title">{{ $title }}</h3>
						</div>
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
						<div class="container">
							<?php
							$searchFieldsCount = count(array_filter($sale->getAttributes(), function($x) { return !empty($x); }));
							?>
							{{ Form::open(['url' => '/saleslist', 'method' => 'GET', 'id' => 'new-sale-form', 'autocomplete' => 'off']) }}
							<div class="form-group">
								<div class="row mb-2">
									<div class="col-md-12 mt-2 text-right">
										<?= \App\Models\Settings::gridToolHtml([ 'manage_url' => '/sale']) ?>
									</div>
								</div>
								<div class="row collapse <?= $searchFieldsCount ? 'show' : '' ?>" id="search-filter-form">
									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('sale_customer_name', $sale::attributeLabel('sale_customer_name'), ['for' => 'sale_customer_name']) }}
											{{ Form::text('sale_customer_name', $sale->sale_customer_name, ['class' => 'form-control']) }}
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('sale_customer_address', $sale::attributeLabel('sale_customer_address'), ['for' => 'sale_customer_address']) }}
											{{ Form::text('sale_customer_address', $sale->sale_customer_address, ['class' => 'form-control']) }}
										</div>
									</div>

									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('sale_billed_on', $sale::attributeLabel('sale_billed_on'), ['for' => 'sale_billed_on']) }}
											{{ Form::date('sale_billed_on', $sale->sale_billed_on, ['class' => 'form-control']) }}
										</div>
									</div>
									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('sale_fitting_on', $sale::attributeLabel('sale_fitting_on'), ['for' => 'sale_fitting_on']) }}
											{{ Form::date('sale_fitting_on', $sale->sale_fitting_on, ['class' => 'form-control']) }}
										</div>
									</div>
									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('sale_remainder', $sale::attributeLabel('sale_remainder'), ['for' => 'sale_remainder']) }}
											{{ Form::select('sale_remainder', [null=>'-- Select --'] + \App\Models\Settings::remainderData(), $sale->sale_remainder, ['class' => 'form-control', 'data-placeholder' => ' Select ' . $sale::attributeLabel('sale_remainder')]) }}
										</div>
									</div>
									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('sale_id','Sales ID', ['for' => 'sale_id']) }}
											{{ Form::text('sale_id', $sale->sale_id, ['class' => 'form-control']) }}
										</div>
									</div>

									<div class="col-md-12">
										<div class="form-group">
											<a href="{{ url('/sale') }}" class="btn btn-dark">Clear Filter</a>
											<button type="submit" class="btn btn-md btn-dark">Go</button>
										</div>
									</div>
								</div>
							</div>
							{{ Form::close() }}
							<div class="container">
								<div id="table_data">
									<div class="table-responsive">
										<table class="table" id="saledata">
											<thead class="text-center bg-dark">
												<tr>
													<th scope="col">ID</th>
													<th scope="col">{{ $sale::attributeLabel('sale_customer_name') }}</th>
													<th scope="col">{{ $sale::attributeLabel('sale_customer_mobile') }}</th>
													<th scope="col">{{ $sale::attributeLabel('sale_customer_address') }}</th>
													<th scope="col">{{ $sale::attributeLabel('sale_billed_on') }}</th>
													<th scope="col">{{ $sale::attributeLabel('sale_fitting_on') }}</th>
													<th scope="col">{{ $sale::attributeLabel('sale_total_amount') }}</th>
													<th scope="col">{{ $sale::attributeLabel('sale_balance_amount') }}</th>
													<th scope="col" colspan="1">Actions</th>
												</tr>
											</thead>
											<tbody class="table-bordered">
												@php
												$Settings = new \App\Models\Settings;
												$data = $sale->filterQuery();
												@endphp
												@foreach ($data as $row)
													<tr>
														<td>{{ $row->sale_id }}</td>
														<td>{{ $row->sale_customer_name }}</td>
														<td>{{ $row->sale_customer_mobile }}</td>
														<td>{{ $row->sale_customer_address }}</td>
														<td>{{ $Settings::dispalyDate($row->sale_billed_on) }}</td>
														<td>{{ $Settings::dispalyDate($row->sale_fitting_on) }}</td>
														<td>{{ $row->sale_total_amount }}</td>
														<td>{{ $row->sale_balance_amount }}</td>
														<td class="bg-" style="white-space:nowrap;">
														<a href="{{url('/salesview/'.$row->sale_id)}}" class="btn btn-sm btn-secondary "><i class="fa fa-edit" aria-hidden="true"></i>&nbsp; Update </a>
														</td>
													</tr>
												@endforeach
											</tbody>
											<tfoot>
											</tfoot>
										</table>
										<div colspan="10">{{ $data->appends($_GET)->links()}}</div>
									</div>

								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<script>
		document.getElementById("downloadexcel").addEventListener('click', function() {
			var table2excel = new Table2Excel();
			table2excel.export(document.querySelectorAll("#saledata"));
		})
		$('#number').change(function(e) {
			e.preventDefault();
			$('#new-sale-form').submit();
		});
	</script>
@endsection
