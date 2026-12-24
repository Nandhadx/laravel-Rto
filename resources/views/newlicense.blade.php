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
						<li class="breadcrumb-item"><a href="{{ url('/license') }}">Manage License</a></li>
						<li class="breadcrumb-item active">{{ $title }}</li>
					</ol>
				</div>
			</div>
		</div>
	</section>

	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-8 offset-md-2">
					<div class="card card-dark">
						<div class="card-header">
							<h3 class="card-title">{{ $title }}</h3>
						</div>
						<div class="card-body">
							{{ Form::open(['url' => '/upload-doc-file', 'method' => 'POST', 'id' => 'new-license-form', 'autocomplete' => 'off', 'enctype' => 'multipart/form-data']) }}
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
										{{ Form::label('fullname', $License::attributeLabel('lic_fullname'), ['for' => 'fullname', 'class' => 'required']) }}
										{{ Form::text('fullname', $License->lic_fullname, ['class' => 'form-control', 'placeholder' => 'Name']) }}
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										{{ Form::label('mobile', $License::attributeLabel('lic_mobile'), ['for' => 'mobile', 'class' => 'required']) }}
										{{ Form::number('mobile', $License->lic_mobile, ['class' => 'form-control', 'placeholder' => 'Mobile']) }}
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
										{{ Form::label('reference', $License::attributeLabel('lic_reference'), ['for' => 'reference']) }}
										{{ Form::text('reference', $License->lic_reference, ['class' => 'form-control', 'data-placeholder' => ' Select ' . $License::attributeLabel('lic_reference'), 'id' => 'refnumber']) }}
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										{{ Form::label('vehicle', $License::attributeLabel('lic_vehicle'), ['for' => 'vehicle']) }}
										<div class="select2-primary">
											{{ Form::select('vehicle[]', \App\Models\Settings::vehicleData(), $License->lic_vehicle, ['class' => 'form-control select2', 'data-placeholder' => ' Select ' . $License::attributeLabel('lic_vehicle'), 'multiple' => 'multiple', 'id' => 'vehicle']) }}
										</div>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										{{ Form::label('badge', $License::attributeLabel('lic_badge'), ['for' => 'badge']) }}
										<div class="select2-primary">
											{{ Form::select('badge[]', [null => ' Select ' . $License::attributeLabel('lic_badge')] + \App\Models\Settings::badgeData(), $License->lic_badge, ['class' => 'form-control', 'data-placeholder' => ' Select ' . $License::attributeLabel('lic_badge'), 'id' => 'badge']) }}
										</div>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										{{ Form::label('payable_amount', $License::attributeLabel('lic_payable_amount'), ['for' => 'payable_amount', 'class' => 'required']) }}
										{{ Form::number('payable_amount', $License->lic_payable_amount, ['class' => 'form-control', 'placeholder' => $License::attributeLabel('lic_payable_amount')]) }}
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										{{ Form::label('lic_paidnow', $License::attributeLabel('lic_paidnow'), ['for' => 'lic_paidnow', 'class' => 'required']) }}
										{{ Form::number('paidnow', $License->lic_mobile, ['class' => 'form-control', 'placeholder' => $License::attributeLabel('lic_paidnow')]) }}
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										{{ Form::label('paidat', $License::attributeLabel('lic_paidat'), ['for' => 'paidat']) }}
										{{ Form::date('paidat', $License->paidat, ['class' => 'form-control', 'placeholder' => $License::attributeLabel('lic_paidat')]) }}
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										{{ Form::label('file_name', $License::attributeLabel('lic_file_name'), ['for' => 'file_name', 'class' => 'col-12']) }}
										{{ Form::file('file_name', $License->lic_file_name, ['class' => 'form-control', 'id' => 'file_name', 'accept' => 'image/png,image/gif,image/jpeg']) }}
									</div>
									<div class="form-group hide file-up-group">
										<div class="progress">
											<div class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
												role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
												style="width: 0%"></div>
										</div>
									</div>
									<div class="form-group">
										<span class="file-up-state text-green"></span>
									</div>
								</div>
							</div>

							<div class="card-footer">
								{{ Form::button('Save', ['class' => 'btn btn-dark', 'id' => 'submit-button']) }}
								<a href="{{ url('/license') }}" class="btn btn-danger">Cancle</a>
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

			$('#file_name').change(function(e) {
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
					if (xhr.responseJSON && xhr.responseJSON.file_name) {
						$('.file-up-state').html('<?= $License::attributeLabel('lic_file_name') ?> ' +
							' attached' +
							' <input type="hidden" name="attached_file_name" value="' + xhr
							.responseJSON.file_name + '">');
					}
				}
			});

			$('#submit-button').click(function(e) {
				e.preventDefault();
				$.ajax({
					type: "POST",
					url: "/newlicense",
					data: $('#new-license-form').serialize(),
					cache: false,
					success: function(response) {
						handleResponses(response, 'new-license-form');
					},
					error: function(data) {
						handleResponses(data, 'new-license-form');
					}
				});
			});
		});
	</script>
@endsection
