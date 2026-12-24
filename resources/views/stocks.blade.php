@extends('layouts.panel')
@section('content')
    <style>
        .select2-selection.select2-selection--single {
            height: auto !important;
        }
    </style>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>{{ $title }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/newproduct">New Product</a></li>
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
                                array_filter($product->getAttributes(), function ($x) {
                                    return !empty($x);
                                }),
                            );
                            ?>
                            {{ Form::open(['url' => '/stocks', 'method' => 'GET', 'id' => 'new-products-form', 'autocomplete' => 'off']) }}
                            <div class="form-group">
                                <div class="row mb-2">
                                    <div class="col-md-12 mt-2 text-right">
                                        <?= \App\Models\Settings::gridToolHtml(['new_url' => '/newproduct', 'manage_url' => '/stocks']) ?>
                                    </div>
                                </div>
                                <div class="row collapse <?= $searchFieldsCount ? 'show' : '' ?>" id="search-filter-form">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            {{ Form::label('prod_code', $product->attributeLabel('prod_code'), ['for' => 'prod_code']) }}
                                            {{ Form::text('prod_code', $product->prod_code, ['class' => 'form-control']) }}
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            {{ Form::label('prod_attr_brands', $product::attributeLabel('prod_attr_brands'), ['for' => 'prod_attr_brands']) }}
                                            {{ Form::select('prod_attr_brands', [null => 'Type ' . $product::attributeLabel('prod_attr_brands')], $product->prod_attr_brands, ['class' => 'form-control brands']) }}
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            {{ Form::label('prod_attr_color', $product::attributeLabel('prod_attr_color'), ['for' => 'prod_attr_color']) }}
                                            {{ Form::select('prod_attr_color', [null => 'Type ' . $product::attributeLabel('prod_attr_color')], $product->prod_attr_brands, ['class' => 'form-control color']) }}
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            {{ Form::label('prod_attr_type', $product::attributeLabel('prod_attr_type'), ['for' => 'prod_attr_type']) }}
                                            {{ Form::select('prod_attr_type', [null => 'Type ' . $product::attributeLabel('prod_attr_type')], $product->prod_attr_brands, ['class' => 'form-control type']) }}
                                        </div>
                                    </div>


                                    <div class="col-md-2">
                                        <div class="form-group">
                                            {{ Form::label('prod_attr_size', $product::attributeLabel('prod_attr_size'), ['for' => 'prod_attr_size']) }}
                                            {{ Form::select('prod_attr_size', [null => 'Type ' . $product::attributeLabel('prod_attr_size')], $product->prod_attr_brands, ['class' => 'form-control size']) }}
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            {{ Form::label('prod_attr_model', $product::attributeLabel('prod_attr_model'), ['for' => 'prod_attr_model']) }}
                                            {{ Form::select('prod_attr_model', [null => 'Type ' . $product::attributeLabel('prod_attr_model')], $product->prod_attr_brands, ['class' => 'form-control model']) }}
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {{ Form::label('prod_stock_total', $product::attributeLabel('prod_stock_total'), ['for' => 'prod_stock_total']) }}
                                            {{ Form::number('prod_stock_total', $product->prod_stock_total, ['class' => 'form-control', 'placeholder' => $product::attributeLabel('prod_stock_total')]) }}
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            {{ Form::label('prod_stock', $product::attributeLabel('prod_stock'), ['for' => 'prod_stock']) }}
                                            {{ Form::number('prod_stock', $product->prod_stock, ['class' => 'form-control', 'placeholder' => $product->attributeLabel('prod_stock')]) }}
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            {{ Form::label('prod_stock_added', $product::attributeLabel('prod_stock_added'), ['for' => 'prod_stock_added']) }}
                                            {{ Form::date('prod_stock_added', $product->prod_stock_added, ['class' => 'form-control', 'placeholder' => $product->attributeLabel('prod_stock_added')]) }}
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <a href="{{ url('/stocks') }}" class="btn btn-dark">Clear Filter</a>
                                            <button type="submit" class="btn btn-md btn-dark">Go</button>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            {{ Form::close() }}
                            <div id="table_data">
                                <div class="table-responsive">
                                    <table class="table" id="productsdata">
                                        <thead class="text-center bg-dark">
                                            <tr>
                                                <th scope="col">{{ $product::attributeLabel('prod_name') }}</th>
                                                <th scope="col">{{ $product::attributeLabel('prod_code') }}</th>
                                                <th scope="col">{{ $product::attributeLabel('prod_attr_brands') }}</th>
                                                <th scope="col">{{ $product::attributeLabel('prod_attr_color') }}</th>
                                                <th scope="col">{{ $product::attributeLabel('prod_attr_type') }}</th>
                                                <th scope="col">{{ $product::attributeLabel('prod_attr_size') }}</th>
                                                <th scope="col">{{ $product::attributeLabel('prod_attr_model') }}</th>
                                                <th scope="col">{{ $product::attributeLabel('prod_stock_total') }}</th>
                                                <th colspan="3" scope="col">
                                                    {{ $product::attributeLabel('prod_stock') }}</th>
                                                <th scope="col">{{ $product::attributeLabel('prod_stock_added') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table-bordered">
                                            @php
                                                $Settings = new \App\Models\Settings();
                                                $data = $product->stockQuery();
                                            @endphp
                                            <?php
											$attribute = new \App\Models\attribute;
											foreach ($data as $row) {
											$brands = $attribute::where('attr_id', $row->prod_attr_brands)->where('attr_type', 'Brands')->first();
											$color = $attribute::where('attr_id', $row->prod_attr_color)->where('attr_type', 'Color')->first();
											$type = $attribute::where('attr_id', $row->prod_attr_type)->where('attr_type', 'Type')->first();
											$size = $attribute::where('attr_id', $row->prod_attr_size)->where('attr_type', 'Size')->first();
											$model = $attribute::where('attr_id', $row->prod_attr_model)->where('attr_type', 'Model')->first();
											?>
                                            <tr>
                                                <td>{{ $row->prod_name }}</td>
                                                <td>{{ $row->prod_code }}</td>
                                                <td>{{ $brands ? $brands->attr_value : '-' }}</td>
                                                <td>{{ $color ? $color->attr_value : '-' }}</td>
                                                <td>{{ $type ? $type->attr_value : '-' }}</td>
                                                <td>{{ $size ? $size->attr_value : '-' }}</td>
                                                <td>{{ $model ? $model->attr_value : '-' }}</td>
                                                <td>{{ $row->prod_stock_total }}</td>
                                                <td id="stockview" colspan="2">{{ $row->prod_stock }}</td>
                                                <td><button class="btn btn-sm btn-warning update-stock" data-id="<?= $row->prod_id ?>"
                                                        id="stockupdate"role="button">Update</button></td>
                                                <td>{{ $row->prod_stock_added }}</td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                        <tfoot>

                                        </tfoot>
                                    </table>
                                    <div colspan="10">{{ $data->appends($_GET)->links() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
    <script>
        // var a = prompt("Enter your name");
        document.getElementById("downloadexcel").addEventListener('click', function() {
            var table2excel = new Table2Excel();
            table2excel.export(document.querySelectorAll("#productsdata"));
        })
        $(".update-stock").click(function() {
            var id = $(this).data('id');
            var editstocks = prompt("Enter Stocks");
            console.log(editstocks);
            console.log(id);
            $.ajax({
                type: "POST",
                url: "/updatestocks",
				dataType: "json",
				data: {
                    prod_stock: editstocks,
                    pid: id
                },
                success: function(data) {
                    json = (data);
                    if (json.status == 422) {
                        alert(json.message);
                    } else if (json.status == 200) {
						location.reload();
                        // alert(json.message);
                    } else {
                        alert('Oops!, Try after some time');
                    }
                }
            });
        });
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
    </script>
@endsection
