@extends('layouts.home')
@section('content')
	<div class="login-box">
		<div class="card "  style="border-radius:20px;">
			<div class="card-body login-card-body bg-gray"  style="border-radius:20px;">
				<div class="col-12 text-center">
					<p class="login-box-msg ">Auto Idea Parts</p>
					<img src="/dist/img/logo.png" alt="{{ env('APP_NAME') }}" class="brand-image img-responsive"
                    style="opacity: .8">				</div>
				<form action="{{ url('/') }}" method="post">
					@csrf
					<div class="input-group mt-3">
						{{ Form::text('email', $user->email, ['class' => 'form-control', 'placeholder' => 'Login Email ID']) }}

					</div>
					@if ($errors->has('email'))
						<div class="error text-warning">{{ $errors->first('email') }}</div>
					@endif
					<div class="input-group mt-3">
						<input type="password" name="password" class="form-control" placeholder="Password">

					</div>
					@if ($errors->has('password'))
						<div class="error text-warning">{{ $errors->first('password') }}</div>
					@endif
					@if (Session::has('danger'))
						<div class="error text-warning">{{ Session::get('danger') }}</div>
					@endif
					<div class="row mt-3">
						<div class="col-8">
						</div>
						<div class="col-4">
							<button type="submit" class="btn btn-light btn-block">Sign In</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
	<script>
		$(document).ready(function () {
			$('.form-control:first').focus();
			$('[name="email"]').focus();
		});
	</script>
@endsection
