@extends('layouts.panel')
@section('content')
	<section class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h1>Manage - LLR</h1>
				</div>
				<div class="col-sm-6">
					<ol class="breadcrumb float-sm-right">
						<li class="breadcrumb-item"><a href="/newllr">New LLR</a></li>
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
							$searchFieldsCount = count(array_filter($llr->getAttributes(), function($x) { return !empty($x); }));
							?>
							{{ Form::open(['url' => '/llr', 'method' => 'GET', 'id' => 'new-llr-form', 'autocomplete' => 'off']) }}
							<div class="form-group">
								<div class="row mb-2">
									<div class="col-md-12 mt-2 text-right">
										<?= \App\Models\Settings::gridToolHtml(['new_url' => '/newllr', 'manage_url' => '/llr']) ?>
									</div>
								</div>
								<div class="row collapse <?= $searchFieldsCount ? 'show' : '' ?>" id="search-filter-form">
									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('llr_number', 'ID', ['for' => 'llr_number']) }}
											{{ Form::text('llr_id', $llr->llr_id, ['class' => 'form-control']) }}
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('llr_fullname', $llr::attributeLabel('llr_fullname'), ['for' => 'llr_fullname']) }}
											{{ Form::text('llr_fullname', $llr->llr_fullname, ['class' => 'form-control']) }}
										</div>
									</div>

									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('llr_reference', $llr::attributeLabel('llr_reference'), ['for' => 'llr_reference']) }}
											{{ Form::text('llr_reference', $llr->llr_reference, ['class' => 'form-control']) }}
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('llr_number', $llr::attributeLabel('llr_number'), ['for' => 'llr_number']) }}
											{{ Form::text('llr_number', $llr->llr_number, ['class' => 'form-control']) }}
										</div>
									</div>

									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('llr_vehicle', $llr::attributeLabel('llr_vehicle'), ['for' => 'llr_vehicle']) }}
											{{ Form::select('llr_vehicle', [null=>'-- Select --'] + \App\Models\Settings::vehicleData(), $llr->llr_vehicle, ['class' => 'form-control', 'data-placeholder' => ' Select ' . $llr::attributeLabel('llr_vehicle')]) }}
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('llr_from_date', $llr::attributeLabel('llr_from_date'), ['for' => 'llr_from_date']) }}
											{{ Form::date('llr_from_date', $llr->llr_from_date, ['class' => 'form-control', 'placeholder' => $llr::attributeLabel('llr_from_date')]) }}
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('llr_end_date', $llr::attributeLabel('llr_end_date'), ['for' => 'llr_end_date']) }}
											{{ Form::date('llr_end_date', $llr->llr_end_date, ['class' => 'form-control', 'placeholder' => $llr::attributeLabel('llr_end_date')]) }}
										</div>
									</div>

									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('llr_payable_amount', $llr::attributeLabel('llr_payable_amount'), ['for' => 'llr_payable_amount']) }}
											{{ Form::number('llr_payable_amount', $llr->llr_payable_amount, ['class' => 'form-control', 'placeholder' => $llr->attributeLabel('llr_payable_amount')]) }}
										</div>
									</div>
									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('llr_paid_amount', $llr::attributeLabel('llr_paid_amount'), ['for' => 'llr_paid_amount']) }}
											{{ Form::number('llr_paid_amount', $llr->llr_paid_amount, ['class' => 'form-control', 'placeholder' => $llr->attributeLabel('llr_paid_amount')]) }}
										</div>
									</div>

									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('llr_remainder_flag', $llr::attributeLabel('llr_remainder_flag'), ['for' => 'llr_remainder_flag']) }}
											{{ Form::select('llr_remainder_flag', [null=>'-- Select --'] + \App\Models\Settings::remainderData(), $llr->llr_remainder_flag, ['class' => 'form-control', 'data-placeholder' => ' Select ' . $llr::attributeLabel('llr_remainder_flag')]) }}
										</div>
									</div>

									<div class="col-md-12">
										<div class="form-group">
											<a href="{{ url('/llr') }}" class="btn btn-dark">Clear Filter</a>
											<button type="submit" class="btn btn-md btn-dark">Go</button>
										</div>
									</div>
								</div>
							</div>
							{{ Form::close() }}
							<div class="container">
								<div id="table_data">
									<div class="table-responsive">
										<table class="table" id="llrdata">
											<thead class="text-center bg-dark">
												<tr>
													<th scope="col">ID</th>
													<th scope="col">{{ $llr::attributeLabel('llr_fullname') }}</th>
													<th scope="col">{{ $llr::attributeLabel('llr_reference') }}</th>
													<th scope="col">{{ $llr::attributeLabel('llr_number') }}</th>
													<th scope="col">{{ $llr::attributeLabel('llr_vehicle') }}</th>
													<th scope="col">{{ $llr::attributeLabel('llr_from_date') }}</th>
													<th scope="col">{{ $llr::attributeLabel('llr_end_date') }}</th>
													<th scope="col">{{ $llr::attributeLabel('llr_payable_amount') }}</th>
													<th scope="col">{{ $llr::attributeLabel('llr_paid_amount') }}</th>
													<th scope="col">{{ $llr::attributeLabel('llr_remainder_flag') }}</th>
													<th scope="col" colspan="1">Actions</th>
												</tr>
											</thead>
											<tbody class="table-bordered">
												@php
												$Settings = new \App\Models\Settings;
												$data = $llr->filterQuery();
												@endphp
												@foreach ($data as $row)
													<tr>
														<td>{{ $row->llr_id }}</td>
														<td>{{ $row->llr_fullname }}</td>
														<td>{{ $row->llr_reference }}</td>
														<td>{{ $row->llr_number }}</td>
														<td>{{ $row->llr_vehicle }}</td>
														<td>{{ $Settings::dispalyDate($row->llr_from_date) }}</td>
														<td>{{ $Settings::dispalyDate($row->llr_end_date) }}</td>
														<td>{{ $row->llr_payable_amount }}</td>
														<td>{{ $row->llr_paid_amount }}</td>
														<td>{{ $Settings::remainderData($row->llr_remainder_flag) }}</td>
														<td class="bg-" style="white-space:nowrap;">
														<a href="{{url('/edit-llr/'.$row->llr_id)}}" class="btn btn-sm btn-secondary "><i class="fa fa-edit" aria-hidden="true"></i>&nbsp; Edit </a>
														<?php
														/*
														<a href="{{url('/delete-llr/'.$row->llr_id)}}" class="btn btn-danger2   ask-confirm" data-prompt="Are tou sure want to delete?"><i class="fas fa-trash "></i></a>
														*/
														?>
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
			table2excel.export(document.querySelectorAll("#llrdata"));
		})
		$('#number').change(function(e) {
			e.preventDefault();
			$('#new-llr-form').submit();
		});
	</script>
@endsection
