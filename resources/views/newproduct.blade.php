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

                            {{ Form::open(['url' => '/products', 'method' => 'post', 'id' => 'new-product-form', 'autocomplete' => 'off']) }}
                            <div class="row">
                                @csrf
                                {{-- <div class=" col-sm-6">
									{{ Form::label('prod_name', $product::attributeLabel('prod_name'), ['for' => 'prod_name']) }}
									{{ Form::text('prod_name', $product->prod_name, ['class' => 'form-control']) }}
								</div> --}}
                                <div class="col-sm-6">

                                    {{ Form::label('prod_name', $product::attributeLabel('prod_name'), ['for' => 'prod_name','class' => 'required']) }}
                                    {{ Form::select('prod_name', [null => 'Type ' . $product::attributeLabel('prod_name')], $product->prod_name, ['class' => 'form-control names','id' => 'checkid']) }}
									<div class="text-left">
										{{ Form::label('checkbox','New Product', ['for' => 'checkbox']) }}
										<input type="checkbox" name="newprod" id="newprod"/>
									</div>
								</div>
                                <div class="col-sm-6">
                                    {{ Form::label('prod_attr_brands', $product::attributeLabel('prod_attr_brands'), ['for' => 'prod_attr_brands']) }}
                                    {{ Form::select('prod_attr_brands', [null => 'Type ' . $product::attributeLabel('prod_attr_brands')], $product->prod_attr_brands, ['class' => 'form-control brands']) }}
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-sm-6">
                                    {{ Form::label('prod_attr_color', $product::attributeLabel('prod_attr_color'), ['for' => 'prod_attr_color']) }}
                                    {{ Form::select('prod_attr_color', [null => 'Type ' . $product::attributeLabel('prod_attr_color')], $product->prod_attr_color, ['class' => 'form-control color']) }}
                                </div>
                                <div class="col-sm-6">
                                    {{ Form::label('prod_attr_type', $product::attributeLabel('prod_attr_type'), ['for' => 'prod_attr_type']) }}
                                    {{ Form::select('prod_attr_type', [null => 'Type ' . $product::attributeLabel('prod_attr_type')], $product->prod_attr_type, ['class' => 'form-control type']) }}
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-sm-6">
                                    {{ Form::label('prod_attr_size', $product::attributeLabel('prod_attr_size'), ['for' => 'prod_attr_size']) }}
                                    {{ Form::select('prod_attr_size', [null => 'Type ' . $product::attributeLabel('prod_attr_size')], $product->prod_attr_size, ['class' => 'form-control size']) }}
                                </div>
                                <div class="col-sm-6">
                                    {{ Form::label('prod_attr_model', $product::attributeLabel('prod_attr_model'), ['for' => 'prod_attr_model']) }}
                                    {{ Form::select('prod_attr_model', [null => 'Type ' . $product::attributeLabel('prod_attr_model')], $product->prod_attr_model, ['class' => 'form-control  model']) }}
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-sm-6">
                                    {{ Form::label('prod_stock_total', $product::attributeLabel('prod_stock_total'), ['for' => 'prod_stock_total','class' => 'required']) }}
                                    {{ Form::text('prod_stock_total', $product->prod_stock_total, ['class' => 'form-control']) }}
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button type="submit" id="submit-button" class="btn btn-md btn-dark">ADD
                                        Products</button>
                                    <button type="reset" class="btn btn-md btn-success">Clear
                                        Products</button>
                                </div>
                            </div>
                        </div>
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
        <script>
            $('#submit-button').click(function(e) {
                e.preventDefault();
                $.ajax({
                    type: "POST",
                    url: "/products",
                    data: $('#new-product-form').serialize(),
                    cache: false,
                    success: function(response) {
                        handleResponses(response, 'new-product-form');
                    },
                    error: function(data) {
                        handleResponses(data, 'new-product-form');
                    }
                });
            });

            $('select.names').select2({
                width: '100%',
                ajax: {
                    url: '/getname',
                    dataType: 'json',
                    allowClear: true,
                    data: function(params) {
                        return {
                            q: params.term,
                            prod: $('#newprod').prop('checked')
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

        input[type='checkbox'] {

            width: 25px;
			height: 25px;
            background: white;
            margin-top: 20px;

        }

        input[type='checkbox']:checked {
            background: rgb(7, 7, 7);
        }
    </style>
@endsection
