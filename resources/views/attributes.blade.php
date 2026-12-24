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
							<button type="button" class="btn btn-success" data-toggle="modal"
							data-target="#Modal">
							<i class=" fa fa-plus-circle"></i>
						</button>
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
                                    array_filter($attribute->getAttributes(), function ($x) {
                                        return !empty($x);
                                    }),
                                );
								$types=\App\Models\Settings::getEnumValues('attributes', 'attr_type');
                                ?>
                                {{ Form::open(['url' => '/attributes', 'method' => 'GET', 'id' => 'search-attribute-form', 'autocomplete' => 'off']) }}
                                <div class="form-group">
                                    <div class="row mb-2">
                                        <div class="col-md-12 mt-2 text-right">
                                            <?= \App\Models\Settings::gridToolHtml([ 'manage_url' => '/attributes']) ?>
                                        </div>
                                    </div>
                                    <div class="row collapse <?= $searchFieldsCount ? 'show' : '' ?>"
                                        id="search-filter-form">
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                {{ Form::label('attr_id', 'ID', ['for' => 'attr_id']) }}
                                                {{ Form::text('attr_id', $attribute->attr_id, ['class' => 'form-control']) }}
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                {{ Form::label('attr_value', $attribute::attributeLabel('attr_value'), ['for' => 'attr_value']) }}
                                                {{ Form::text('attr_value', $attribute->attr_value, ['class' => 'form-control']) }}
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group">
                                                {{ Form::label('attr_type', $attribute::attributeLabel('attr_type'), ['for' => 'attr_type']) }}
                                                {{ Form::select('attr_type', [null => '-- Select --'] + $types, $attribute->attr_type, ['class' => 'form-control', 'data-placeholder' => ' Select ' . $attribute::attributeLabel('attr_type')]) }}
                                            </div>
                                        </div>
										<div class="col-md-12">
											<div class="form-group">
												<a href="{{ url('/attributes') }}" class="btn btn-dark">Clear Filter</a>
												<button type="submit" class="btn btn-md btn-dark">Go</button>
											</div>
										</div>
                                    </div>
                                </div>
                                {{ Form::close() }}
                            </div>
                            <div class="container">
                                <div id="table_data">
                                    @include('attribute_grid')
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Modal -->
                    <div class="modal  fade" id="Modal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel"
                        aria-hidden="true">
                        <div class="  modal-dialog modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="ModalLabel">ADD Product Options</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body  bg-light">
                                    <div class="container">
                                        {{ Form::open(['url' => '/attributes', 'method' => 'post', 'id' => 'new-attribute-form', 'autocomplete' => 'off']) }}
                                        <div class="row">
                                            <div class="col-md-10 offset-1">
                                                @csrf
                                                <div class="form-group">
                                                    {{ Form::label('attr_type', $attribute::attributeLabel('attr_type'), ['for' => 'attr_type','class' => 'required']) }}
                                                    {{ Form::select('attr_type', [null=>'Select '.$attribute::attributeLabel('attr_type')]+$types, $attribute->attr_type, ['class' => 'form-control']) }}
                                                </div>
                                            </div>
                                            <div class="col-md-10 offset-1">
                                                <div class="form-group">
                                                    {{ Form::label('attr_value', $attribute::attributeLabel('attr_value'), ['for' => 'attr_value','class' => 'required']) }}
                                                    {{ Form::text('attr_value', $attribute->attr_value, ['class' => 'form-control']) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <button type="button" class="btn btn-danger btn-floating " data-toggle="modal"
                                                data-target="#Modal">
                                                <i class="fa fa-times "></i>
                                            </button>
                                            <button type="submit" id="submit-button" class="btn btn-md btn-dark">ADD
                                                Options</button>
                                        </div>
                                        {{ Form::close() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
			document.getElementById("downloadexcel").addEventListener('click', function() {
			var table2excel = new Table2Excel();
			table2excel.export(document.querySelectorAll("#attributedata"));
		})
            $('#submit-button').click(function(e) {
                e.preventDefault();
                $.ajax({
                    type: "POST",
                    url: "/attributes",
                    data: $('#new-attribute-form').serialize(),
                    cache: false,
                    success: function(response) {
                        handleResponses(response, 'new-attribute-form');
                    },
                    error: function(data) {
                        handleResponses(data, 'new-attribute-form');
                    }
                });
            });
        </script>
    </section>
@endsection
