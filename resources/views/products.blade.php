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
                        <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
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
                        <div class="card-header text-right">
                            <h3 class="card-title">{{ $title }}</h3>
                            <a type="button" class="btn btn-success"
                                href="/newproduct">
                                <i class=" fa fa-plus-circle"></i>
						</a>
                        </div>
                        <div class="card-body">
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
                                    array_filter($product->getAttributes(), function ($x) {
                                        return !empty($x);
                                    }),
                                );
                                $types = \App\Models\Settings::getEnumValues('attributes', 'attr_type');
                                ?>
                                {{ Form::open(['url' => '/products', 'method' => 'GET', 'id' => 'search-product-form', 'autocomplete' => 'off']) }}
                                <div class="form-group">
                                    <div class="row mb-2">
                                        <div class="col-md-12 mt-2 text-right">
                                            <?= \App\Models\Settings::gridToolHtml(['manage_url' => '/products']) ?>
                                        </div>
                                    </div>
                                    <div class=" collapse <?= $searchFieldsCount ? 'show' : '' ?>" id="search-filter-form">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                {{ Form::label('prod_id', $product::attributeLabel('prod_id'), ['for' => 'prod_id']) }}
                                                {{ Form::text('prod_id', $product->prod_id, ['class' => 'form-control']) }}
                                            </div>
                                            <div class="col-sm-4">
                                                {{ Form::label('prod_name', $product::attributeLabel('prod_name'), ['for' => 'prod_name']) }}
                                                {{ Form::text('prod_name', $product->prod_name, ['class' => 'form-control']) }}
                                            </div>
                                            <div class="col-sm-4">
                                                {{ Form::label('prod_code', $product::attributeLabel('prod_code'), ['for' => 'prod_code']) }}
                                                {{ Form::text('prod_code', $product->prod_code, ['class' => 'form-control']) }}
                                            </div>
                                        </div>
                                        @csrf
                                        <div class="row mt-5">
                                            <div class="col-sm-4">
                                                {{ Form::label('prod_attr_brands', $product::attributeLabel('prod_attr_brands'), ['for' => 'prod_attr_brands']) }}
												{{ Form::select('prod_attr_brands', [null => 'Type ' . $product::attributeLabel('prod_attr_brands')], $product->prod_attr_brands, ['class' => 'form-control brands']) }}
                                            </div>
                                            <div class="col-sm-4">
                                                {{ Form::label('prod_attr_color', $product::attributeLabel('prod_attr_color'), ['for' => 'prod_attr_color']) }}
												{{ Form::select('prod_attr_color',[null => 'Type ' . $product::attributeLabel('prod_attr_color')] ,$product->prod_attr_color, ['class' => 'form-control color']) }}
                                            </div>
                                            <div class="col-sm-4">
                                                {{ Form::label('prod_attr_type', $product::attributeLabel('prod_attr_type'), ['for' => 'prod_attr_type']) }}
												{{ Form::select('prod_attr_type',[null => 'Type ' . $product::attributeLabel('prod_attr_type')] ,$product->prod_attr_type, ['class' => 'form-control type']) }}
                                            </div>
                                        </div>
                                        <div class="row mt-5">
                                            <div class="col-sm-4">
                                                {{ Form::label('prod_attr_size', $product::attributeLabel('prod_attr_size'), ['for' => 'prod_attr_size']) }}
												{{ Form::select('prod_attr_size',[null => 'Type ' . $product::attributeLabel('prod_attr_size')], $product->prod_attr_size, ['class' => 'form-control size']) }}
                                            </div>
                                            <div class="col-sm-4">
                                                {{ Form::label('prod_attr_model', $product::attributeLabel('prod_attr_model'), ['for' => 'prod_attr_model']) }}
												{{ Form::select('prod_attr_model',[null => 'Type ' . $product::attributeLabel('prod_attr_model')], $product->prod_attr_model, ['class' => 'form-control  model']) }}
                                            </div>
                                            <div class="col-sm-4">
                                                {{ Form::label('prod_stock_total', $product::attributeLabel('prod_stock_total'), ['for' => 'prod_stock_total']) }}
                                                {{ Form::text('prod_stock_total', $product->prod_stock_total, ['class' => 'form-control']) }}
                                            </div>
                                        </div>
                                        <div class="row mt-5">
                                            <div class="col-sm-4">
                                                {{ Form::label('prod_stock', $product::attributeLabel('prod_stock'), ['for' => 'prod_stock']) }}
                                                {{ Form::text('prod_stock', $product->prod_stock, ['class' => 'form-control']) }}
                                            </div>
                                            <div class="col-sm-4">
                                                {{ Form::label('prod_stock_added', $product::attributeLabel('prod_stock_added'), ['for' => 'prod_stock_added']) }}
                                                {{ Form::date('prod_stock_added', $product->prod_stock_added, ['class' => 'form-control']) }}
                                            </div>
                                            <div class="col-sm-4">
                                                {{ Form::label('prod_stock_updated', $product::attributeLabel('prod_stock_updated'), ['for' => 'prod_stock_updated']) }}
                                                {{ Form::date('prod_stock_updated', $product->prod_stock_updated, ['class' => 'form-control']) }}
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-3">
                                            <div class="form-group">
                                                <a href="{{ url('/products') }}" class="btn btn-dark">Clear Filter</a>
                                                <button type="submit" class="btn btn-md btn-dark">Go</button>
                                            </div>
                                        </div>
                                    </div>
                                    {{ Form::close() }}
                                </div>
                                <div class="container">
                                    <div id="table_data">
                                        <div class="table-responsive">
                                            <table class="table" id="productdata">
                                                <thead class="text-center bg-dark">
                                                    <tr>
                                                        <th scope="col">{{ $product::attributeLabel('prod_id') }}</th>
                                                     <th scope="col">{{ $product::attributeLabel('prod_name') }}</th>
                                                        <th scope="col">{{ $product::attributeLabel('prod_code') }}</th>
                                                        <th scope="col">
                                                            {{ $product::attributeLabel('prod_attr_brands') }}</th>
                                                        <th scope="col">
                                                            {{ $product::attributeLabel('prod_attr_color') }}</th>
                                                        <th scope="col">{{ $product::attributeLabel('prod_attr_type') }}
                                                        </th>
                                                        <th scope="col">{{ $product::attributeLabel('prod_attr_size') }}
                                                        </th>
                                                        <th scope="col">
                                                            {{ $product::attributeLabel('prod_attr_model') }}</th>
                                                        <th scope="col">
                                                            {{ $product::attributeLabel('prod_stock_total') }}</th>
                                                        <th scope="col">{{ $product::attributeLabel('prod_stock') }}
                                                        </th>
                                                        <th scope="col">
                                                            {{ $product::attributeLabel('prod_stock_added') }}</th>
                                                        <th scope="col">
                                                            {{ $product::attributeLabel('prod_stock_updated') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table-bordered ">
                                                    @php
                                                        $Settings = new \App\Models\Settings();
                                                        $data = $product->filterQuery();
                                                    @endphp
                                                    @foreach ($data as $row)
                                                        <tr>
                                                            <td>{{ $row->prod_id }}</td>
                                                            <td>{{ $row->prod_name }}</td>
                                                            <td>{{ $row->prod_code }}</td>
                                                            <td>{{  $Settings::dispalyattributes($row->prod_attr_brands) }}</td>
                                                            <td>{{  $Settings::dispalyattributes($row->prod_attr_color) }}</td>
                                                            <td>{{  $Settings::dispalyattributes($row->prod_attr_type) }}</td>
                                                            <td>{{  $Settings::dispalyattributes($row->prod_attr_size) }}</td>
                                                            <td>{{  $Settings::dispalyattributes($row->prod_attr_model) }}</td>
                                                            <td>{{ $row->prod_stock_total }}</td>
                                                            <td>{{ $row->prod_stock }}</td>
                                                            <td>{{ $row->prod_stock_added }}</td>
                                                            <td>{{ $row->prod_stock_updated }}</td>
                                                        </tr>
                                                    @endforeach
                                                    @if (!count($data))
                                                        <tr>
                                                            <td colspan="12"> No records Found</td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                            <div colspan="10">{{ $data->appends($_GET)->links() }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Modal -->
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.getElementById("downloadexcel").addEventListener('click', function() {
                var table2excel = new Table2Excel();
                table2excel.export(document.querySelectorAll("#productdata"));
            })
            // $('#submit-button').click(function(e) {
            //     e.preventDefault();
            //     $.ajax({
            //         type: "POST",
            //         url: "/products",
            //         data: $('#new-product-form').serialize(),
            //         cache: false,
            //         success: function(response) {
            //             handleResponses(response, 'new-product-form');
            //         },
            //         error: function(data) {
            //             handleResponses(data, 'new-product-form');
            //         }
            //     });
            // });

			$('select.brands').select2({
                    width: '100%',
                    ajax: {
                        url: '/get-attributes',
                        dataType: 'json',
                        allowClear: true,
                        data: function(params) {
                            return {
                                q: params.term,
                                type: 'Brands'
                            };
                        },
                        processResults: function(data) {
                            console.log(data);
                            return {
                                results: data
                            };
                        },
                        cache: true
                    }
                });

				$('select.type').select2({
                    width: '100%',
                    ajax: {
                        url: '/get-attributes',
                        dataType: 'json',
                        allowClear: true,
                        data: function(params) {
                            return {
                                q: params.term,
                                type: 'type'
                            };
                        },
                        processResults: function(data) {
                            console.log(data);
                            return {
                                results: data
                            };
                        },
                        cache: true
                    }
                });

				$('select.color').select2({
                    width: '100%',
                    ajax: {
                        url: '/get-attributes',
                        dataType: 'json',
                        allowClear: true,
                        data: function(params) {
                            return {
                                q: params.term,
                                type: 'color'
                            };
                        },
                        processResults: function(data) {
                            console.log(data);
                            return {
                                results: data
                            };
                        },
                        cache: true
                    }
                });

				$('select.size').select2({
                    width: '100%',
                    ajax: {
                        url: '/get-attributes',
                        dataType: 'json',
                        allowClear: true,
                        data: function(params) {
                            return {
                                q: params.term,
                                type: 'size'
                            };
                        },
                        processResults: function(data) {
                            console.log(data);
                            return {
                                results: data
                            };
                        },
                        cache: true
                    }
                });
				$('select.model').select2({
                    width: '100%',
                    ajax: {
                        url: '/get-attributes',
                        dataType: 'json',
                        allowClear: true,
                        data: function(params) {
                            return {
                                q: params.term,
                                type: 'model'
                            };
                        },
                        processResults: function(data) {
                            console.log(data);
                            return {
                                results: data
                            };
                        },
                        cache: true
                    }
                });

                $(document).on('select2:open', () => {
                    document.querySelector('.select2-search__field').focus();
                });

                $(document).on('select2:open', (e) => {
                    const selectId = e.target.id

                    $(".select2-search__field[aria-controls='select2-" + selectId + "-results']").each(function(
                        key,
                        value,
                    ) {
                        value.focus();
                    })
                })
            </script>
    </section>
    <style>
        .select2-selection.select2-selection--single {
            height: auto !important;
        }
    </style>
@endsection
