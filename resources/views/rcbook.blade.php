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
						<li class="breadcrumb-item"><a href="/newrcbook">New RC Book</a></li>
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
							$searchFieldsCount = count(array_filter($Rcbook->getAttributes(), function ($x) {return !empty($x);}),);
							?>
							{{ Form::open(['url' => '/rcbook', 'method' => 'GET', 'id' => 'new-rcbook-form', 'autocomplete' => 'off']) }}
							<div class="form-group">
								<div class="row mb-2">
									<div class="col-md-12 mt-2 text-right">
										<?= \App\Models\Settings::gridToolHtml(['new_url' => '/newrcbook', 'manage_url' => '/rcbook']) ?>
									</div>
								</div>
								<div class="row collapse <?= $searchFieldsCount ? 'show' : '' ?>" id="search-filter-form">
									<div class="col-md-1">
										<div class="form-group">
											{{ Form::label('rcb_id', 'ID', ['for' => 'rcb_id']) }}
											{{ Form::text('rcb_id', $Rcbook->rcb_id, ['class' => 'form-control']) }}
										</div>
									</div>

									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('rcb_customer_name', $Rcbook::attributeLabel('rcb_customer_name'), ['for' => 'rcb_customer_name']) }}
											{{ Form::text('rcb_customer_name', $Rcbook->rcb_customer_name, ['class' => 'form-control']) }}
										</div>
									</div>

									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('rcb_customer_type', $Rcbook::attributeLabel('rcb_customer_type'), ['for' => 'rcb_customer_type']) }}
											{{ Form::select('rcb_customer_type', [null=>'-- Select --'] + \App\Models\Settings::customerTypeData(), $Rcbook->rcb_customer_type, ['class' => 'form-control', 'data-placeholder' => ' Select ' . $Rcbook::attributeLabel('rcb_customer_type')]) }}
										</div>
									</div>

									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('rcb_reference', $Rcbook::attributeLabel('rcb_reference'), ['for' => 'rcb_reference']) }}
											{{ Form::text('rcb_reference', $Rcbook->rcb_reference, ['class' => 'form-control']) }}
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('rcb_regno', $Rcbook::attributeLabel('rcb_regno'), ['for' => 'rcb_regno']) }}
											{{ Form::text('rcb_regno', $Rcbook->rcb_regno, ['class' => 'form-control']) }}
										</div>
									</div>


									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('rcb_vehicle_model', $Rcbook::attributeLabel('rcb_vehicle_model'), ['for' => 'rcb_vehicle_model']) }}
											{{ Form::text('rcb_vehicle_model', $Rcbook->rcb_vehicle_model, ['class' => 'form-control', 'data-placeholder' => ' Select ' . $Rcbook::attributeLabel('rcb_vehicle_model')]) }}
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('rcb_job_in_date', $Rcbook::attributeLabel('rcb_job_in_date'), ['for' => 'rcb_job_in_date']) }}
											{{ Form::date('rcb_job_in_date', $Rcbook->rcb_job_in_date, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_job_in_date')]) }}
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('rcb_job_finished_on', $Rcbook::attributeLabel('rcb_job_finished_on'), ['for' => 'rcb_job_finished_on']) }}
											{{ Form::date('rcb_job_finished_on', $Rcbook->rcb_job_finished_on, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_job_finished_on')]) }}
										</div>
									</div>

									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('rcb_payable_amount', $Rcbook::attributeLabel('rcb_payable_amount'), ['for' => 'rcb_payable_amount']) }}
											{{ Form::number('rcb_payable_amount', $Rcbook->rcb_payable_amount, ['class' => 'form-control', 'placeholder' => $Rcbook->attributeLabel('rcb_payable_amount')]) }}
										</div>
									</div>
									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('rcb_paid_amount', $Rcbook::attributeLabel('rcb_paid_amount'), ['for' => 'rcb_paid_amount']) }}
											{{ Form::number('rcb_paid_amount', $Rcbook->rcb_paid_amount, ['class' => 'form-control', 'placeholder' => $Rcbook->attributeLabel('rcb_paid_amount')]) }}
										</div>
									</div>

									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('rcb_remainder_flag', $Rcbook::attributeLabel('rcb_remainder_flag'), ['for' => 'rcb_remainder_flag']) }}
											{{ Form::select('rcb_remainder_flag', [null=>'-- Select --'] + \App\Models\Settings::remainderData(), $Rcbook->rcb_remainder_flag, ['class' => 'form-control', 'data-placeholder' => ' Select ' . $Rcbook::attributeLabel('rcb_remainder_flag')]) }}
										</div>
									</div>

									<div class="col-md-12">
										<div class="form-group">
											<a href="{{ url('/rcbook') }}" class="btn btn-dark">Clear Filter</a>
											<button type="submit" class="btn btn-md btn-dark">Go</button>
										</div>
									</div>

								</div>
							</div>
							{{ Form::close() }}

							<div>
								<div class="table-responsive">
									<table class="table" id="rcbookdata">
										<thead class="text-center bg-dark">
											<tr>
												<th scope="col">ID</th>
												<th scope="col">{{$Rcbook::attributeLabel('rcb_customer_name')}}</th>
												<th scope="col">{{$Rcbook::attributeLabel('rcb_customer_type')}}</th>
												<th scope="col">{{$Rcbook::attributeLabel('rcb_regno')}}</th>
												<th scope="col">{{$Rcbook::attributeLabel('rcb_reference')}}</th>
												<th scope="col">{{$Rcbook::attributeLabel('rcb_vehicle_model')}}</th>
												<th scope="col">{{$Rcbook::attributeLabel('rcb_job_in_date')}}</th>
												<th scope="col">{{$Rcbook::attributeLabel('rcb_job_finished_on')}}</th>
												<th scope="col">{{$Rcbook::attributeLabel('rcb_payable_amount')}}</th>
												<th scope="col">{{$Rcbook::attributeLabel('rcb_paid_amount')}}</th>
												<th scope="col">{{$Rcbook::attributeLabel('rcb_remainder_flag')}}</th>
												<th scope="col" colspan="1">Actions</th>
											</tr>
										</thead>
										<tbody class="table-bordered">
											@php
											$Settings = new \App\Models\Settings;
											$data = $Rcbook->filterQuery();
											@endphp
											@foreach ($data as $row)
												<tr>
													<td>{{ $row->rcb_id }}</td>
													<td>{{ $row->rcb_customer_name }}</td>
													<td>{{ $Settings::customerTypeData($row->rcb_customer_type) }}</td>
													<td>{{ $row->rcb_regno }}</td>
													<td>{{ $row->rcb_reference }}</td>
													<td>{{ $row->rcb_vehicle_model }}</td>
													<td>{{ $Settings::dispalyDate($row->rcb_job_in_date) }}</td>
													<td>{{ $Settings::dispalyDate($row->rcb_job_finished_on) }}</td>
													<td>{{ $row->rcb_payable_amount }}</td>
													<td>{{ $row->rcb_paid_amount }}</td>
													<td>{{ $Settings::remainderData($row->rcb_remainder_flag) }}</td>
													<td class="bg" style="white-space:nowrap;">
														<a href="{{url('/edit-rcbook/'.$row->rcb_id)}}" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i> Edit</a>
														{{-- <a href="{{url('/delete-rcbook/'.$row->rcb_id)}}" class="btn btn-sm btn-danger2 ask-confirm" data-prompt="Are tou sure want to delete?"><i class="fas fa-trash"></i></a> --}}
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
	</section>

	<script>
		document.getElementById("downloadexcel").addEventListener('click', function() {
			var table2excel = new Table2Excel();
			table2excel.export(document.querySelectorAll("#rcbookdata"));
		})
		$('#number').change(function(e) {
			e.preventDefault();
			$('#new-rcbook-form').submit();
		});
	</script>

@endsection
