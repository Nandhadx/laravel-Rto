@extends('layouts.panel')
@section('content')
<style>
	.card{
    padding: 1.5em .5em .5em;
    border-radius: 2em;
    text-align: center;
    box-shadow: 0 5px 10px rgba(0,0,0,.2);
}
	</style>
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ $title }}</h1>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
			<div class="row">
				<div class="col-lg-3 col-sm-6">
					<div class="card small-box bg-gradient-purple border">
						<div class="inner">
							<h3>Stocks<br> List</h3>
							{{-- <p>License - Expired</p> --}}
						</div>
						<div class="icon">
							<i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(6) }}"></i>
						</div>
						<a href="{{ url('stocks')}}"
							class="small-box-footer ">Stocks List <i class="fas fa-arrow-circle-right"></i></a>
					</div>
				</div>
				<div class="col-lg-3 col-sm-6">
					<div class="card small-box bg-gradient-purple border">
						<div class="inner">
							<h3>Sales<br> Manager</h3>
							{{-- <p>License - Expired</p> --}}
						</div>
						<div class="icon">
							<i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(9) }}"></i>
						</div>
						<a href="{{ url('saleslist')}}"
							class="small-box-footer ">Sales Manager info <i class="fas fa-arrow-circle-right"></i></a>
					</div>
				</div>
				<div class="col-lg-3 col-sm-6">
					<div class="card small-box bg-gradient-purple border">
						<div class="inner">
							<h3>Sales<br> Entry</h3>
							{{-- <p>License - Expired</p> --}}
						</div>
						<div class="icon">
							<i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(8) }}"></i>
						</div>
						<a href="{{ url('cart')}}"
							class="small-box-footer ">Sales Entry info <i class="fas fa-arrow-circle-right"></i></a>
					</div>
				</div>
	</div>
            <div class="row">
                <?php
                // $sale = \App\Models\sale::where('sale_id', 1)->first();
                // if($sale) {
                // 	$sale->updateStocks();
                // 	dd($sale);
                // }
                // $stocks = \App\Models\product::where('prod_name', 'LIKE', "'Ref%'")->where('prod_stock', '>', 0)->groupBy('prod_name')->get();
                ?>
                {{-- remainder --}}
                <div class="col-lg-3 col-sm-6">
                    <div class="small-box card bg-gradient-success border">
                        <div class="inner">
                            <h3>{{ \App\Models\License::datasent() }}</h3>
                            <h5>License - Reminder</h5>
                        </div>
                        <div class="icon">
                            <i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(1) }}"></i>
                        </div>
                        <a href="{{ url('/license?lic_remainder_flag=' . \App\Models\Settings::Remainder) }}"
                            class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                {{-- remainder --}}
                <div class="col-lg-3 col-sm-6">
                    <div class="card small-box  bg-gradient-success border">
                        <div class="inner">

                            <h3>{{ \App\Models\Llr::datasent() }}<sup style="font-size: 20px"></sup></h3>
                            <h5>LLR - Reminder</h5>
                        </div>
                        <div class="icon ">
                            <i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(0) }}"></i>
                        </div>
                        <a href="{{ url('/llr?llr_remainder_flag=' . \App\Models\Settings::Remainder) }}"
                            class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                {{-- remainder --}}
                <div class="col-lg-3 col-sm-6">
                    <div class="card small-box bg-gradient-success border">
                        <div class="inner">
                            <h3>{{ \App\Models\Rcbook::datasent() }}</h3>
                            <h5>RCBook - Reminder</h5>
                        </div>
                        <div class="icon ">
                            <i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(5) }}"></i>
                        </div>
                        <a href="{{ url('/rcbook?rcb_remainder_flag=' . \App\Models\Settings::Remainder) }}"
                            class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                {{-- remainder --}}
                <div class="col-lg-3 col-sm-6">
                    <div class= "card small-box bg-gradient-warning border">
                        <div class="inner ">
                            <h3>{{ \App\Models\License::datasentexpired() }}</h3>
                            <h5>Gps - Reminder</h5>
                        </div>
                        <div class="icon ">
                            <i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(7) }}"></i>
                        </div>
                        <a href="{{ url('/saleslist?sale_remainder=' . \App\Models\Settings::Remainder) }}"
                            class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                {{-- remainderilla --}}
                <div class="col-lg-3 col-sm-6">
                    <div class="small-box card bg-gradient-danger border">
                        <div class="inner">
                            <h3>{{ \App\Models\Llr::datasentexpired() }}</h3>
                            <h5>LLR- Expired</h5>

                        </div>
                        <div class="icon ">
                            <i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(4) }}"></i>
                        </div>
                        <a href="{{ url('/llr?llr_remainder_flag=' . \App\Models\Settings::Expired) }}"
                            class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                {{-- remainderilla --}}
                <div class="col-lg-3 col-sm-6">
                    <div class="small-box card bg-gradient-danger border">
                        <div class="inner">
                            <h3>{{ \App\Models\License::datasentexpired() }}</h3>
                            <h5>License - Expired</h5>
                        </div>
                        <div class="icon">
                            <i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(4) }}"></i>
                        </div>
                        <a href="{{ url('/license?lic_remainder_flag=' . \App\Models\Settings::Expired) }}"
                            class="small-box-footer ">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
				<div class="col-lg-3 col-sm-6">
                    <div class="small-box card bg-gradient-danger border">
                        <div class="inner">
                            <h3>{{ \App\Models\Rcbook::datasentexpired() }}</h3>
                            <h5>RCBook - Expired</h5>
                        </div>
                        <div class="icon ">
                            <i class=" nav-icon mr-1{{ \App\Models\Settings::faIconsClass(4) }}"></i>
                        </div>
                        <a href="{{ url('/rcbook?rcb_remainder_flag=' . \App\Models\Settings::Expired) }}"
                            class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                {{-- remainderilla --}}
            </div>

        </div>
    </section>
@endsection
