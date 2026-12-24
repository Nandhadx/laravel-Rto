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
						<li class="breadcrumb-item"><a href="/newlicense">New Licence</a></li>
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
							$searchFieldsCount = count(
								array_filter($License->getAttributes(), function ($x) {
									return !empty($x);
								}),
							);
							?>
							{{ Form::open(['url' => '/license', 'method' => 'GET', 'id' => 'new-license-form', 'autocomplete' => 'off']) }}
							<div class="form-group">
								<div class="row mb-2">
									<div class="col-md-12 mt-2 text-right">
										<?= \App\Models\Settings::gridToolHtml(['new_url' => '/newlicense', 'manage_url' => '/license']) ?>
									</div>
								</div>
								<div class="row collapse <?= $searchFieldsCount ? 'show' : '' ?>" id="search-filter-form">
									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('lic_id', 'ID', ['for' => 'lic_id']) }}
											{{ Form::text('lic_id', $License->lic_id, ['class' => 'form-control']) }}
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('lic_fullname', $License::attributeLabel('lic_fullname'), ['for' => 'lic_fullname']) }}
											{{ Form::text('lic_fullname', $License->lic_fullname, ['class' => 'form-control']) }}
										</div>
									</div>

									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('lic_reference', $License::attributeLabel('lic_reference'), ['for' => 'lic_reference']) }}
											{{ Form::text('lic_reference', $License->lic_reference, ['class' => 'form-control']) }}
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('lic_refnumber', $License::attributeLabel('lic_refnumber'), ['for' => 'lic_refnumber']) }}
											{{ Form::text('lic_refnumber', $License->lic_refnumber, ['class' => 'form-control']) }}
										</div>
									</div>


									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('lic_vehicle', $License::attributeLabel('lic_vehicle'), ['for' => 'lic_vehicle']) }}
											{{ Form::select('lic_vehicle', [null => '-- Select --'] + \App\Models\Settings::vehicleData(), $License->lic_vehicle, ['class' => 'form-control', 'data-placeholder' => ' Select ' . $License::attributeLabel('lic_vehicle')]) }}
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('lic_from_date', $License::attributeLabel('lic_from_date'), ['for' => 'lic_from_date']) }}
											{{ Form::date('lic_from_date', $License->lic_from_date, ['class' => 'form-control', 'placeholder' => $License::attributeLabel('lic_from_date')]) }}
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('lic_end_date', $License::attributeLabel('lic_end_date'), ['for' => 'lic_end_date']) }}
											{{ Form::date('lic_end_date', $License->lic_end_date, ['class' => 'form-control', 'placeholder' => $License::attributeLabel('lic_end_date')]) }}
										</div>
									</div>

									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('lic_payable_amount', $License::attributeLabel('lic_payable_amount'), ['for' => 'lic_payable_amount']) }}
											{{ Form::number('lic_payable_amount', $License->lic_payable_amount, ['class' => 'form-control', 'placeholder' => $License->attributeLabel('lic_payable_amount')]) }}
										</div>
									</div>
									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('lic_paid_amount', $License::attributeLabel('lic_paid_amount'), ['for' => 'lic_paid_amount']) }}
											{{ Form::number('lic_paid_amount', $License->lic_paid_amount, ['class' => 'form-control', 'placeholder' => $License->attributeLabel('lic_paid_amount')]) }}
										</div>
									</div>

									<div class="col-md-2">
										<div class="form-group">
											{{ Form::label('lic_remainder_flag', $License::attributeLabel('lic_remainder_flag'), ['for' => 'lic_remainder_flag']) }}
											{{ Form::select('lic_remainder_flag', [null => '-- Select --'] + \App\Models\Settings::remainderData(), $License->lic_remainder_flag, ['class' => 'form-control', 'data-placeholder' => ' Select ' . $License::attributeLabel('lic_remainder_flag')]) }}
										</div>
									</div>

									<div class="col-md-12">
										<div class="form-group">
											<a href="{{ url('/license') }}" class="btn btn-dark">Clear Filter</a>
											<button type="submit" class="btn btn-md btn-dark">Go</button>
										</div>
									</div>

								</div>
							</div>
							{{ Form::close() }}
							<div id="table_data">
								@include('licenses_grid')
							</div>
						</div>
					</div>
				</div>
			</div>
	</section>
	<script>
		document.getElementById("downloadexcel").addEventListener('click', function() {
			var table2excel = new Table2Excel();
			table2excel.export(document.querySelectorAll("#licensedata"));
		})
		$('#number').change(function(e) {
			e.preventDefault();
			$('#new-license-form').submit();
		});
	</script>
@endsection
