<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<title> - {{ env('APP_NAME') }}</title>
	<link rel="stylesheet" href="/css/fonts.css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
	<link rel="stylesheet" href="/plugins/fontawesome-free/css/all.min.css">
	<link rel="stylesheet" href="/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
	<link rel="stylesheet" href="/dist/css/adminlte.min.css">
	<link rel="stylesheet" href="/dist/css/custom.css">
</head>

<body class="hold-transition login-page">
	<div class="error-page">
		<h2 class="headline text-warning"> @yield('code')</h2>

		<div class="error-content">
			<h3><i class="fas fa-exclamation-triangle text-warning"></i> @yield('title')</h3>

			<p>@yield('message')</p>
			<p>
				<a href="javascript:history.back();" class="btn btn-warning btn-md">Back</a>
				<a href="{{url('/')}}" class="btn btn-success btn-md ml-2">Home</a>
			</p>
		</div>
	</div>
	<script src="/plugins/jquery/jquery.min.js"></script>
	<script src="/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
