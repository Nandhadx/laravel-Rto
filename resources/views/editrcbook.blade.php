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
						<li class="breadcrumb-item"><a href="{{ url('/rcbook') }}">Manage RC Book</a></li>
						<li class="breadcrumb-item active">{{ $title }}</li>
					</ol>
				</div>
			</div>
		</div>
	</section>

	<section class="content">
		<div class="container-fluid">
			@php
				$Settings = new \App\Models\Settings();
			@endphp
			<div class="row">
				<div class="col-md-8 offset-md-2">
					<div class="card card-dark">
						<div class="card-header">
							<h3 class="card-title">{{ $title }}</h3>
						</div>
						<div class="card-body">
							<p>
								<?php
								// $bookWorkData = \App\Models\Settings::bookWorkData();
								// $index = rand(1, 27);
								// $select[$index] = $bookWorkData[$index];
								// $index = rand(1, 27);
								// $select[$index] = $bookWorkData[$index];
								// $index = rand(1, 27);
								// $select[$index] = $bookWorkData[$index];
								// echo '<p>' . print_r($select,1) . '</p>';
								// echo '<p>' . implode(',', array_keys($select)) . '</p>';
								// $Rcbook::errorMessageParsed('{"message":"The rcb customer mobile format is invalid. (and 3 more errors)","errors":{"rcb_customer_mobile":["The rcb customer mobile format is invalid."],"rcb_payable_amount":["The rcb payable amount field is required."],"paidat":["The rcb paid at field is required."],"rcb_paid_amount":["The rcb paid amount field is required."]}}')
								// echo $gg = date("2022-09-29", strtotime("+3 days"));
								// for ($i=1; $i <=20 ; $i++) {
								// 	$rcb_fc_due = \App\Models\Settings::addDateFull(date('Y-m-d'), rand(1, 6), 'month', 'Y-m-d');
								// 	echo '<p>date = '.$rcb_fc_due.'</p>';
								// }
								?>
							</p>
							{{ Form::open(['url' => '/upload-rcbook-file', 'method' => 'POST', 'id' => 'new-rcbook-form', 'autocomplete' => 'off', 'enctype' => 'multipart/form-data']) }}
							<div class="row">
								<div class="row m-0">
									<div class="col-md-12">
										<h3 class="bold text-center">Book Work & Job Dates</h3>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											{{ Form::label('rcb_work', $Rcbook::attributeLabel('rcb_work'), ['for' => 'rcb_work']) }}
											<div class="select2-primary">
												{{ Form::select('rcb_work[]', $Settings::bookWorkData(), $Rcbook->rcb_work, ['class' => 'form-control select2', 'data-placeholder' => ' Select ' . $Rcbook::attributeLabel('rcb_work'), 'multiple' => 'multiple', 'id' => 'rcb_work']) }}
											</div>
										</div>
									</div>

									<div class="col-md-4">
										<div class="form-group">
											{{ Form::label('rcb_regno', $Rcbook::attributeLabel('rcb_regno'), ['for' => 'rcb_regno', 'class' => 'required']) }}
											{{ Form::text('rcb_regno', $Rcbook->rcb_regno, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_regno')]) }}
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											{{ Form::label('rcb_vehicle_model', $Rcbook::attributeLabel('rcb_vehicle_model'), ['for' => 'rcb_vehicle_model', 'class' => 'required']) }}
											{{ Form::text('rcb_vehicle_model', $Rcbook->rcb_vehicle_model, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_vehicle_model')]) }}
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											{{ Form::label('rcb_job_in_date', $Rcbook::attributeLabel('rcb_job_in_date'), ['for' => 'rcb_job_in_date', 'class' => 'required']) }}
											{{ Form::date('rcb_job_in_date', $Rcbook->rcb_job_in_date, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_job_in_date')]) }}
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											{{ Form::label('rcb_job_finished_on', $Rcbook::attributeLabel('rcb_job_finished_on'), ['for' => 'rcb_job_finished_on', 'class' => 'required']) }}
											{{ Form::date('rcb_job_finished_on', $Rcbook->rcb_job_in_date, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_job_finished_on')]) }}
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											{{ Form::label('rcb_chassis_no', $Rcbook::attributeLabel('rcb_chassis_no'), ['for' => 'rcb_chassis_no', 'class' => 'required']) }}
											{{ Form::text('rcb_chassis_no', $Rcbook->rcb_chassis_no, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_chassis_no')]) }}
										</div>
									</div>
									<div class="col-12">
										<hr>
									</div>
								</div>
								<div class="row m-0">
									<div class="col-md-12">
										<h3 class="bold text-center">Due Dates</h3>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											{{ Form::label('rcb_fc_due', $Rcbook::attributeLabel('rcb_fc_due'), ['for' => 'rcb_fc_due', 'class' => '']) }}
											{{ Form::date('rcb_fc_due', $Rcbook->rcb_fc_due, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_fc_due')]) }}
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											{{ Form::label('rcb_gt_due', $Rcbook::attributeLabel('rcb_gt_due'), ['for' => 'rcb_gt_due', 'class' => '']) }}
											{{ Form::date('rcb_gt_due', $Rcbook->rcb_gt_due, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_gt_due')]) }}
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											{{ Form::label('rcb_puc_due', $Rcbook::attributeLabel('rcb_puc_due'), ['for' => 'rcb_puc_due', 'class' => '']) }}
											{{ Form::date('rcb_puc_due', $Rcbook->rcb_puc_due, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_puc_due')]) }}
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											{{ Form::label('rcb_mv_tax_due', $Rcbook::attributeLabel('rcb_mv_tax_due'), ['for' => 'rcb_mv_tax_due', 'class' => '']) }}
											{{ Form::date('rcb_mv_tax_due', $Rcbook->rcb_mv_tax_due, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_mv_tax_due')]) }}
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											{{ Form::label('rcb_permit_due', $Rcbook::attributeLabel('rcb_permit_due'), ['for' => 'rcb_permit_due', 'class' => '']) }}
											{{ Form::date('rcb_permit_due', $Rcbook->rcb_permit_due, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_permit_due')]) }}
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											{{ Form::label('rcb_insurance_due', $Rcbook::attributeLabel('rcb_insurance_due'), ['for' => 'rcb_insurance_due', 'class' => '']) }}
											{{ Form::date('rcb_insurance_due', $Rcbook->rcb_insurance_due, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_insurance_due')]) }}
										</div>
									</div>
									<div class="col-12">
										<hr>
									</div>
								</div>

								<div class="row m-0">
									<div class="col-md-12">
										<h3 class="bold text-center">Customer & Amount Detail</h3>
									</div>

									<div class="col-md-4">
										<div class="form-group">
											{{ Form::label('rcb_customer_type', $Rcbook::attributeLabel('rcb_customer_type'), ['for' => 'rcb_customer_type', 'class' => 'required']) }}
											{{ Form::select('rcb_customer_type', $Settings::customerTypeData(), $Rcbook->rcb_customer_type, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_customer_type')]) }}
										</div>
									</div>
									<div class="col-md-5">
										<div class="form-group">
											{{ Form::label('rcb_customer_name', $Rcbook::attributeLabel('rcb_customer_name'), ['for' => 'rcb_customer_name', 'class' => 'required']) }}
											{{ Form::text('rcb_customer_name', $Rcbook->rcb_customer_name, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_customer_name')]) }}
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('rcb_customer_mobile', $Rcbook::attributeLabel('rcb_customer_mobile'), ['for' => 'rcb_customer_mobile', 'class' => 'required']) }}
											{{ Form::text('rcb_customer_mobile', $Rcbook->rcb_customer_mobile, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_customer_mobile')]) }}
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('rcb_reference', $Rcbook::attributeLabel('rcb_reference'), ['for' => 'rcb_reference']) }}
											{{ Form::text('rcb_reference', $Rcbook->rcb_reference, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_reference')]) }}
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('rcb_customer_email', $Rcbook::attributeLabel('rcb_customer_email'), ['for' => 'rcb_customer_email']) }}
											{{ Form::text('rcb_customer_email', $Rcbook->rcb_customer_email, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_customer_email')]) }}
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('rcb_payable_amount', $Rcbook::attributeLabel('rcb_payable_amount'), ['for' => 'rcb_payable_amount']) }}
											{{ Form::text('rcb_payable_amount', $Rcbook->rcb_payable_amount, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('rcb_payable_amount')]) }}
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('rcb_paid_amount', $Rcbook::attributeLabel('rcb_paid_amount'), ['for' => 'rcb_paid_amount']) }}
											<div class="form-control bg-gray">{{ $Rcbook->rcb_paid_amount }}</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('rcb_balance_amount', $Rcbook::attributeLabel('rcb_balance_amount'), ['for' => 'rcb_balance_amount']) }}
											<div class="form-control bg-gray">{{ $Rcbook->rcb_balance_amount }}</div>
										</div>
									</div>
									<?php
									if($Rcbook->rcb_balance_amount >= 0 && $Rcbook->rcb_paid_amount < $Rcbook->rcb_payable_amount) {
									?>
									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('paidnow', $Rcbook::attributeLabel('paidnow'), ['for' => 'paidnow']) }}
											{{ Form::number('paidnow', $Rcbook->paidnow, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('paidnow')]) }}
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											{{ Form::label('paidat', $Rcbook::attributeLabel('paidat'), ['for' => 'paidat']) }}
											{{ Form::date('paidat', $Rcbook->paidat, ['class' => 'form-control', 'placeholder' => $Rcbook::attributeLabel('paidat')]) }}
										</div>
									</div>
									<?php
									}
									?>
									<div class="col-12">
										@php
											if ($Rcbook->rcb_balance_amount <= 0 && $Rcbook->rcb_paid_amount > 0) {
												echo '<h4 class="alert alert-success text-center">Full payments paid.</h4>';
											}
										@endphp
										<hr>
									</div>
								</div>
							</div> {{-- Row inputs end --}}
							<?php
							if ($Rcbook->rcb_paid_history) {
								$history = explode('|', $Rcbook->rcb_paid_history);
								echo '<div class="row"><div class="col-md-12"><table class="table  table-bordered"><thead class="text-center "><tr><th>Paid At</th><th>Paid Amount</th><th>Balance</th></tr></thead>';
								foreach ($history as $key => $entry) {
									$history_json = json_decode($entry);
									echo '<tbody><tr><td>' . $Settings::dispalyDate($history_json->at, $Settings::DFORMAT) . '</td><td>' . $history_json->paidnow . '</td><td>' . $history_json->balance . '</td></tr></tbody>';
								}
								echo '</table></div></div>';
							}
							?>
							<?php
							// if($Rcbook->rcb_balance_amount >= 0 && $Rcbook->rcb_paid_amount < $Rcbook->rcb_payable_amount){
							?>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										{{ Form::label('rcb_file_name', $Rcbook::attributeLabel('rcb_file_name'), ['for' => 'rcb_file_name', 'class' => 'col-12']) }}
										{{ Form::file('rcb_file_name', null, ['class' => 'form-control', 'id' => 'rcb_file_name', 'accept' => 'image/png,image/gif,image/jpeg']) }}
									</div>
									<div class="form-group hide file-up-group">
										<div class="progress">
											<div class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
												role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
												style="width: 0%"></div>
										</div>
									</div>
									<div class="form-group">
										<span class="file-up-state text-green">
											@if (isset($Rcbook->rcb_file_name))
											<div class="form-group">
												<?php echo '<a href="' . url('/' . $Settings::RCB_IMG) . '/' . $Rcbook->rcb_file_name . '" target="_blank" class="css-class btn btn-dark" >View Attachments</a>'; ?>
												<?php //echo '<img src="' . url('/' . $Settings::RCB_IMG) . '/' . $Rcbook->rcb_file_name . '" class="css-class img-fluid" >';
												?>
											</div>
											@endif
										</span>
									</div>
								</div>
							</div>
							<?php
							// }
								 ?>
							<div class="card-footer">
								{{ Form::button('Save', ['class' => 'btn btn-dark', 'id' => 'submit-button']) }}
								<?php
								if($Rcbook->rcb_balance_amount >= 0 && $Rcbook->rcb_paid_amount < $Rcbook->rcb_payable_amount){
								?>
								<?php }
									 ?>
								<a href="{{ url('/rcbook') }}" class="btn btn-danger">Back</a>
							</div>
							{{ Form::close() }}
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js"></script>

	<script>
		$(document).ready(function() {
			$('.select2').select2();

			$('#rcb_file_name').change(function(e) {
				// alert("hello");
				e.preventDefault();
				$('#new-rcbook-form').submit();
			});

			$('#new-rcbook-form').ajaxForm({
				beforeSend: function() {
					var percentage = '0';
					$('.file-up-group').removeClass('hide')
					$('.file-up-state').html('')
					// alert("before");
				},
				uploadProgress: function(event, position, total, percentComplete) {
					var percentage = percentComplete;
					$('.progress .progress-bar').css("width", percentage + '%', function() {
						return $(this).attr("aria-valuenow", percentage) + "%";
					})
				},
				complete: function(xhr) {
					$('.file-up-group').addClass('hide')
					if (xhr.responseJSON && xhr.responseJSON.rcb_file_name) {
						let previewHtml =
							'<div class="form-group"><img class="css-class img-fluid" src="fileUrl" name="alt text" type="image"></div>';
						if (xhr.responseJSON.fileUrl) {
							previewHtml = previewHtml.replace('fileUrl', xhr.responseJSON.fileUrl);
							$('.file-up-state').html(previewHtml +
								' <input type="hidden" name="attached_file_name" value="' + xhr
								.responseJSON.rcb_file_name + '">');
						} else {
							$('.file-up-state').html(
								'<?= $Rcbook::attributeLabel('rcb_file_name') ?> ' +
								' attached' +
								' <input type="hidden" name="attached_file_name" value="' + xhr
								.responseJSON.rcb_file_name + '">');
						}
					}
				}
			});

			$('#submit-button').click(function(e) {
				e.preventDefault();
				$.ajax({
					type: "POST",
					url: "/edit-rcbook/<?= $Rcbook->rcb_id ?>",
					data: $('#new-rcbook-form').serialize(),
					cache: false,
					success: function(response) {
						handleResponses(response, 'new-rcbook-form');
					},
					error: function(data) {
						handleResponses(data, 'new-rcbook-form');
					}
				});
			});
		});
	</script>
@endsection
