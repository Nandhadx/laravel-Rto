<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<title>{{ $title }} - {{ env('APP_NAME') }}</title>

	<link rel="stylesheet" href="/css/fonts.css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
	<link rel="stylesheet" href="/plugins/fontawesome-free/css/all.min.css">
	<link rel="stylesheet" href="/css/ionicons.min.css">
	<link rel="stylesheet" href="/dist/css/custom.css">
	<link rel="stylesheet" href="/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
	<link rel="stylesheet" href="/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
	<link rel="stylesheet" href="/plugins/jqvmap/jqvmap.min.css">
	<link rel="stylesheet" href="/dist/css/adminlte.min.css">
	<link rel="stylesheet" href="/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
	<link rel="stylesheet" href="/plugins/daterangepicker/daterangepicker.css">
	<link rel="stylesheet" href="/plugins/summernote/summernote-bs4.min.css">
	<!-- jQuery -->
	<script src="/plugins/jquery/jquery.min.js"></script>
	<script src="/dist/js/project.js"></script>
	{{-- table to excel --}}
	<script src="/dist/js/table2excel.js"></script>
	<!-- Select2 -->
	<script src="/plugins/select2/js/select2.full.min.js"></script>
	<!-- Select2 -->
	<link rel="stylesheet" href="/plugins/select2/css/select2.min.css">
	<link rel="stylesheet" href="/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
</head>

<body class=" sidebar-mini layout-fixed">
	<?php
	$user = \App\Models\User::where('id', Session::get('id'))->first();
	if (!$user) {
		$user = new \App\Models\User();
	}
	?>
	<div class="wrapper">
		<nav class="main-header navbar navbar-expand navbar-dark navbar-dark">
			<ul class="navbar-nav">
				<li class="nav-item">
					<a class="nav-link" data-widget="pushmenu" href="javascript:void(0);" role="button"><i
							class="fas fa-bars"></i></a>
				</li>
			</ul>

			<ul class="navbar-nav ml-auto">
				<!-- Notifications Dropdown Menu -->
				@php
					$Llr_Remainder_Count = \App\Models\Llr::datasent();
					$License_Remainder_Count = \App\Models\License::datasent();
					$Total_Notification_Count = $Llr_Remainder_Count + $License_Remainder_Count;
				@endphp
				<li class="nav-item dropdown hide">
					<a class="nav-link" data-toggle="dropdown" href="javascript:void(0);">
						<i class="far fa-bell"></i>
						@if (0 && $Total_Notification_Count > 0)
							<span class="badge badge-primary navbar-badge">{{ $Total_Notification_Count }}</span>
						@endif
					</a>
					<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
						<span class="dropdown-item dropdown-header">Notifications</span>
						@if ($Llr_Remainder_Count || $License_Remainder_Count)
							<div class="dropdown-divider"></div>
							@if ($Llr_Remainder_Count)
								<a href="#" class="dropdown-item">
									<i class="fas fa-envelope mr-2"></i> LLR Remainder
									<span class="float-right text-muted text-sm"><span
											class="badge badge-success">{{ $Llr_Remainder_Count }}</span></span>
								</a>
							@endif
							@if ($License_Remainder_Count)
								<a href="#" class="dropdown-item">
									<i class="fas fa-envelope mr-2"></i> License Remainder
									<span class="float-right text-muted text-sm"><span
											class="badge badge-warning">{{ $License_Remainder_Count }}</span></span>
								</a>
							@endif
						@endif
					</div>
				</li>
				<li class="nav-item">
				</li>
			</ul>
		</nav>
		<!-- /.navbar -->

		<!-- Main Sidebar Container -->
		<aside class="main-sidebar sidebar-dark-primary elevation-4">
			<?php
			$URI = strtolower(str_replace('/', '', \Request::getRequestUri()));
			// Log::error('$URI = ' . $URI);
			?>
			<!-- Brand Logo -->
			<a href="/" class="brand-link">
				<img src="/dist/img/logo.png" alt="{{ env('APP_NAME') }}" class="brand-image "
					style="opacity: .8">
				<span class="brand-text font-weight-light">{{ env('APP_NAME') }}</span>
			</a>

			<!-- Sidebar -->
			<div class="sidebar">
				<!-- Sidebar user panel (optional) -->
				<div class="user-panel mt-3 pb-3 mb-3 d-flex">
					<div class="info">
						<a href="{{ url('dashboard') }}" class="d-block">{{ $user->name }}</a>
					</div>
				</div>

				<!-- Sidebar Menu -->
				<nav class="mt-2">
					<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
						data-accordion="false">
						<li class="nav-item">
							<a href="{{ url('/llr') }}" class="nav-link">
								<i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(3) }}"></i>
								<p>Manage LLR</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="{{ url('/license') }}" class="nav-link">
								<i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(3) }}"></i>
								<p>Manage License</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="{{ url('/rcbook') }}" class="nav-link">
								<i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(3) }}"></i>
								<p>Manage RC Book</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="/newlicense" class="nav-link <?= $URI == 'newlicense' ? ' active' : '' ?>">
								<i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(0) }}"></i>
								<p>New License</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="{{ url('newllr') }}" class="nav-link">
								<i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(1) }}"></i>
								<p>New LLR</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="{{ url('newrcbook') }}" class="nav-link">
								<i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(5) }}"></i>
								<p>New RC Book</p>
							</a>
						</li>

						{{-- <li class="nav-item">
							<a href="{{ url('attributes') }}" class="nav-link">
								<i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(5) }}"></i>
								<p>Product Options</p>
							</a>
						</li> --}}



						<li class="nav-item">
							<a href="#" class="nav-link">
								<i class="nav-icon far fa-envelope"></i>
								<p>
									Products
									<i class="fas fa-angle-left right"></i>
								</p>
							</a>
							<ul class="nav nav-treeview">
								<li class="nav-item">
									<a href="{{ url('attributes') }}" class="nav-link">
										<i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(5) }}"></i>
										<p>Attributes</p>
									</a>
								</li>
								<li class="nav-item">
									<a href="{{ url('stocks') }}" class="nav-link">
										<i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(6) }}"></i>
										<p>Stocks</p>
									</a>
								</li>
								<li class="nav-item">
									<a href="{{ url('newproduct') }}" class="nav-link">
										<i class="nav-icon mr-1 fas fa-plus-circle"></i>
										<p>Add</p>
									</a>
								</li>
								<li class="nav-item">
									<a href="{{ url('products') }}" class="nav-link">
										<i class="nav-icon mr-1  fa far fa-tasks"></i>
										<p>Manage Products</p>
									</a>
								</li>
							</ul>
						</li>

						<li class="nav-item">
							<a href="#" class="nav-link">
								<i class="nav-icon far fa-envelope"></i>
								<p>
									Sales
									<i class="fas fa-angle-left right"></i>
								</p>
							</a>
							<ul class="nav nav-treeview">
								<li class="nav-item">
									<a href="{{ url('cart') }}" class="nav-link">
										<i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(5) }}"></i>
										<p>Sales Entry</p>
									</a>
								</li>
								<li class="nav-item">
									<a href="{{ url('saleslist') }}" class="nav-link">
										<i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(6) }}"></i>
										<p>Sales Manager</p>
									</a>
								</li>
								{{-- <li class="nav-item">
									<a href="{{ url('newproduct') }}" class="nav-link">
										<i class="nav-icon mr-1 fas fa-plus-circle"></i>
										<p>Add</p>
									</a>
								</li> --}}

							</ul>
						</li>

						<li class="nav-item">
							<a href="{{ url('signout') }}" class="nav-link">
								<i class="nav-icon fas fa-sign-out-alt fa-fw"></i>
								<p>Logout</p>
							</a>
						</li>
					</ul>
				</nav>
				<!-- /.sidebar-menu -->
			</div>
			<!-- /.sidebar -->
		</aside>

		<!-- Content Wrapper. Contains page content -->
		<div class="content-wrapper">
			@yield('content')
		</div>
		<!-- /.content-wrapper -->
		<footer class="main-footer">
			<strong>&nbsp;</strong>
			<div class="float-right d-none d-sm-inline-block"><b>Date:</b> <?= date('d/m/Y H:i:s') ?></div>
		</footer>

		<!-- Control Sidebar -->
		<aside class="control-sidebar control-sidebar-dark">
			<!-- Control sidebar content goes here -->
		</aside>
		<!-- /.control-sidebar -->
	</div>
	<!-- ./wrapper -->

	<!-- jQuery UI 1.11.4 -->
	<script src="/plugins/jquery-ui/jquery-ui.min.js"></script>
	<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
	<script>
		$.widget.bridge('uibutton', $.ui.button)
	</script>
	<!-- Bootstrap 4 -->
	<script src="/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
	<!-- ChartJS -->
	<script src="/plugins/chart.js/Chart.min.js"></script>
	<!-- Sparkline -->
	<script src="/plugins/sparklines/sparkline.js"></script>
	<!-- JQVMap -->
	<script src="/plugins/jqvmap/jquery.vmap.min.js"></script>
	<script src="/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
	<!-- jQuery Knob Chart -->
	<script src="/plugins/jquery-knob/jquery.knob.min.js"></script>
	<!-- daterangepicker -->
	<script src="/plugins/moment/moment.min.js"></script>
	<script src="/plugins/daterangepicker/daterangepicker.js"></script>
	<!-- Tempusdominus Bootstrap 4 -->
	<script src="/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
	<!-- Summernote -->
	<script src="/plugins/summernote/summernote-bs4.min.js"></script>
	<!-- overlayScrollbars -->
	<script src="/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
	<!-- AdminLTE App -->
	<script src="/dist/js/adminlte.js"></script>
</body>

</html>
