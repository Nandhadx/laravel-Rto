@extends('layouts.panel')
@section('content')
	<section class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
				</div>
				<div class="col-sm-6">
					<ol class="breadcrumb float-sm-right">
						<li class="breadcrumb-item"><a href="{{ url('/license') }}">Manage License</a></li>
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
							<div class=" bg-success m-2  p-1 px-2 py-2 d-inline"style="border-radius:20px;">
								{{ $License::attributeLabel('lic_remainder_flag') }}:
								{{ $Settings::remainderData($License->lic_remainder_flag) }}
							</div>
						</div>
						<div class="card-body">
							{{ Form::open(['url' => '/upload-license-file', 'method' => 'POST', 'id' => 'new-license-form', 'autocomplete' => 'off', 'enctype' => 'multipart/form-data']) }}
							@csrf
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										{{ Form::label('refnumber', $License::attributeLabel('lic_refnumber'), ['for' => 'refnumber', 'class' => 'required']) }}
										{{ Form::text('refnumber', $License->lic_refnumber, ['class' => 'form-control', 'placeholder' => $License::attributeLabel('lic_refnumber')]) }}
									</div>
								</div>
								<div class="col-md-6">
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												{{ Form::label('from_date', $License::attributeLabel('lic_from_date'), ['for' => 'from_date', 'class' => 'required']) }}
												{{ Form::date('from_date', $License->lic_from_date, ['class' => 'form-control', 'placeholder' => $License::attributeLabel('lic_from_date')]) }}
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												{{ Form::label('end_date', $License::attributeLabel('lic_end_date'), ['for' => 'end_date', 'class' => 'required']) }}
												{{ Form::date('end_date', $License->lic_end_date, ['class' => 'form-control', 'placeholder' => $License::attributeLabel('lic_end_date')]) }}
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										{{ Form::label('fullname', $License::attributeLabel('lic_fullname'), ['for' => 'fullname']) }}
										{{ Form::text('fullname', $License->lic_fullname, ['class' => 'form-control', 'placeholder' => $License::attributeLabel('lic_fullname')]) }}
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										{{ Form::label('reference', $License::attributeLabel('lic_reference'), ['for' => 'reference']) }}
										{{ Form::text('reference', $License->lic_reference, ['class' => 'form-control', 'placeholder' => $License::attributeLabel('lic_reference')]) }}
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										{{ Form::label('email', $License::attributeLabel('lic_email'), ['for' => 'email']) }}
										{{ Form::text('email', $License->lic_email, ['class' => 'form-control', 'placeholder' => 'Email']) }}
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										{{ Form::label('mobile', $License::attributeLabel('lic_mobile'), ['for' => 'mobile']) }}
										{{ Form::number('mobile', $License->lic_mobile, ['class' => 'form-control', 'placeholder' => 'Mobile']) }}
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										{{ Form::label('vehicle', $License::attributeLabel('lic_vehicle'), ['for' => 'vehicle']) }}
										<div class="select2-primary">
											{{ Form::select('vehicle[]', $Settings::vehicleData(), $License->lic_vehicle, ['class' => 'form-control select2', 'data-placeholder' => ' Select ' . $License::attributeLabel('lic_vehicle'), 'multiple' => 'multiple', 'id' => 'vehicle']) }}
										</div>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										{{ Form::label('badge', $License::attributeLabel('lic_badge'), ['for' => 'badge']) }}
										<div class="form-control bg-gray">{{ $License->lic_badge }}</div>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										{{ Form::label('payable_amount', $License::attributeLabel('lic_payable_amount'), ['for' => 'payable_amount']) }}
										{{ Form::number('lic_payable_amount', $License->lic_payable_amount, ['class' => 'form-control', 'placeholder' => 'lic_payable_amount']) }}
										{{-- <div class="form-control bg-gray">{{ $License->lic_payable_amount }}</div> --}}
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										{{ Form::label('paid_amount', $License::attributeLabel('lic_paid_amount'), ['for' => 'paid_amount']) }}
										<div class="form-control bg-gray">{{ $License->lic_paid_amount }}</div>
									</div>
								</div>
							</div>
							@php
								if ($License->lic_balance_amount == 0) {
									echo '<h4 class="alert alert-success text-center">Full payments paid.</h4>';
								}
							@endphp
							<?php
							if($License->lic_balance_amount > 0) {
							?>
							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										{{ Form::label('balance_amount', $License::attributeLabel('lic_balance_amount'), ['for' => 'balance_amount']) }}
										<div class="form-control bg-gray">{{ $License->lic_balance_amount }}</div>
									</div>
								</div>

								<div class="col-md-4">
									<div class="form-group">
										{{ Form::label('paidnow', $License::attributeLabel('lic_paidnow'), ['for' => 'paidnow']) }}
										{{ Form::number('paidnow', $License->paidnow, ['class' => 'form-control', 'placeholder' => $License::attributeLabel('lic_paidnow')]) }}
									</div>
								</div>

								<div class="col-md-4">
									<div class="form-group">
										{{ Form::label('paidat', $License::attributeLabel('lic_paidat'), ['for' => 'paidat']) }}
										{{ Form::date('paidat', $License->paidat, ['class' => 'form-control', 'placeholder' => $License::attributeLabel('lic_paidat')]) }}
									</div>
								</div>
							</div>
							<?php
							}
							?>
							<?php
							if ($License->lic_paid_history) {
								$history = explode('|', $License->lic_paid_history);
								echo '<div class="row"><div class="col-md-12"><table class="table  table-bordered"><thead class="text-center "><tr><th>Paid At</th><th>Paid Amount</th><th>Balance</th></tr></thead>';
								foreach ($history as $key => $entry) {
									$history_json = json_decode($entry);
									// $at = $Settings::dispalyDate($history_json->at, $Settings::FFORMAT);
									$at = $history_json->at;
									echo '<tbody><tr><td>' . $at . '</td><td>' . $history_json->paidnow . '</td><td>' . $history_json->balance . '</td></tr></tbody>';
								}
								echo '</table></div></div>';
							}
							?>
							<?php
							// if($License->lic_balance_amount >= 0 && $License->lic_paid_amount < $License->lic_payable_amount){
							?>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										{{ Form::label('lic_file_name', $License::attributeLabel('lic_file_name'), ['for' => 'lic_file_name', 'class' => 'col-12']) }}
										{{ Form::file('lic_file_name', null, ['class' => 'form-control', 'id' => 'lic_file_name', 'accept' => 'image/png,image/gif,image/jpeg']) }}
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
											@if (isset($License->lic_file_name))
										   <div class="form-group">
											   <?php echo '<a href="' . url('/' . $Settings::LIC_IMG) . '/' . $License->lic_file_name . '" target="_blank" class="css-class btn btn-dark" >View Attachments</a>'; ?>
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
								{{ Form::button('Update', ['class' => 'btn btn-dark', 'id' => 'submit-button']) }}
								<?php
if($License->lic_balance_amount >= 0 && $License->lic_paid_amount < $License->lic_payable_amount){
?>
								<?php
}
?>
								<a href="{{ url('/license') }}" class="btn btn-danger">Back</a>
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
			$('.datetimepicker').datetimepicker();

			// $('#new-license-form').submit(function(e) {
			// 	$('#submit-button').trigger('click');
			// 	return false;
			// });

			$('#lic_file_name').change(function(e) {
				e.preventDefault();
				$('#new-license-form').submit();
			});



			$('#new-license-form').ajaxForm({
				beforeSend: function() {
					var percentage = '0';
					$('.file-up-group').removeClass('hide')
					$('.file-up-state').html('')
				},
				uploadProgress: function(event, position, total, percentComplete) {
					var percentage = percentComplete;
					$('.progress .progress-bar').css("width", percentage + '%', function() {
						return $(this).attr("aria-valuenow", percentage) + "%";
					})
				},
				complete: function(xhr) {
					$('.file-up-group').addClass('hide')
					if (xhr.responseJSON && xhr.responseJSON.lic_file_name) {
						let previewHtml =
							'<div class="form-group"><img class="css-class img-fluid" src="fileUrl" name="alt text" type="image"></div>';
						if (xhr.responseJSON.fileUrl) {
							previewHtml = previewHtml.replace('fileUrl', xhr.responseJSON.fileUrl);
							$('.file-up-state').html(previewHtml +
								' <input type="hidden" name="attached_file_name" value="' + xhr
								.responseJSON.lic_file_name + '">');
						} else {
							$('.file-up-state').html(
								'<?= $License::attributeLabel('lic_file_name') ?> ' +
								' attached' +
								' <input type="hidden" name="attached_file_name" value="' + xhr
								.responseJSON.lic_file_name + '">');
						}
					}
				}
			});

			$('#submit-button').click(function(e) {
				e.preventDefault();
				$.ajax({
					type: "POST",
					url: "/edit-license/<?= $License->lic_id ?>",
					data: $('#new-license-form').serialize(),
					cache: false,
					success: function(response) {
						handleResponses(response, 'new-license-form');
					},
					error: function(data) {
						handleResponses(data, 'new-license-form');
					}
				});
				return false;
			});
		});
	</script>
@endsection
