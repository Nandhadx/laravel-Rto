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
        <a href="/saleslist" class="btn btn-md btn-success m-3">Back </a>
        <div class="container-fluid">
            <div class="row">
                <div class="offset-md-1 col-md-10">

                    <div class="card" style="">
                        <div class="card-header bg-dark text-right">

                            <h3 class="card-title">Sales Cart</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="cart table">
                                    <thead class="text-center bg-dark">
                                        <tr>
                                            <th scope="col">Sno:</th>
                                            <th scope="col">{{ $cart::attributeLabel('cart_prod_id') }}</th>
                                            <th scope="col">{{ $cart::attributeLabel('cart_prod_code') }}</th>
                                            <th scope="col">{{ $cart::attributeLabel('cart_amount') }}</th>
                                            <th scope="col">{{ $cart::attributeLabel('cart_quantity') }}</th>
                                            <th scope="col">{{ $cart::attributeLabel('cart_total') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-bordered">
                                        @php
                                            $Settings = new \App\Models\Settings();
                                            $data = $cart->filterQuery('cart_sale_id');
                                            $i = 1;
                                        @endphp
                                        @foreach ($data as $row)
                                            <tr>
                                                <td>{{ $i }}</td>
                                                <td>{{ $Settings::dispalyproductname($row->cart_prod_id, 'prod_name') }}
                                                </td>
                                                <td>{{ $Settings::dispalyproductname($row->cart_prod_id, 'prod_code') }}
                                                </td>
                                                <td>{{ $row->cart_amount }}&nbsp;&#8377;</td>
                                                <td>{{ $row->cart_quantity }}&nbsp;</td>
                                                <td>{{ $row->cart_amount * $row->cart_quantity }}&nbsp;&#8377;</td>
                                            </tr>
                                            <?php $i++; ?>
                                        @endforeach
                                        @if (!count($data))
                                            <tr>
                                                <td class="text-center" colspan="5"> No records Found</td>
                                            </tr>
                                        @endif
                                        <tr class="bg-dark">
                                            <td colspan="4"></td>
                                            <td colspan="1" class="text-center">Grand Total</td>
                                            <td colspan="1"><b>{{ $sale->sale_total_amount }}&nbsp;&#8377;</b></td>
                                        </tr>
                                    </tbody>
                                    <td></td>
                                    <tfoot>
                                    </tfoot>
                                </table>
                                <div colspan="10">{{ $data->appends($_GET)->links() }}</div>
                            </div>
                            <div class="bg-success p-1">
                                <div class=" bg-light p-1">
                                    <table class="table">
                                        <thead>
                                            <th scope="col">Customer Name :</th>
                                            <th scope="col">Customer Mobile No:</th>
                                            <th scope="col">Billed Date:</th>
                                            <th scope="col">Fitted Date:</th>
                                            <th scope="col">Customer Address:</th>
                                            <th scope="col">Paid Amount:</th>

                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>{{ $sale->sale_customer_name }}</td>
                                                <td>{{ $sale->sale_customer_mobile }}</td>
                                                <td>{{ $Settings::dispalyDate($sale->sale_billed_on) }}</td>
                                                <td>{{ $Settings::dispalyDate($sale->sale_fitting_on) }}</td>
                                                <td>{{ $sale->sale_customer_address }}</td>
                                                <td>{{ $sale->sale_paid_amount }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="row mb-2 ">

                            </div>
                            @php
                                if ($sale->sale_balance_amount == 0) {
                                    echo '<h4 class="alert alert-success text-center">Full payments paid.</h4>';
                                }
                            @endphp
                            <?php
								if($sale->sale_balance_amount > 0) {
								?>
                            {{ Form::open(['url' => '/salesview', 'method' => 'post', 'id' => 'update-sales-form', 'autocomplete' => 'off']) }}

                            <div class="d-flex justify-content-around bg-dark mb-3">
                                <div class="p-1 bd-highlight">Payable Amount<span>
                                        <h3>{{ $sale->sale_total_amount }}&nbsp;&#8377; </h3>
                                </div>
                            </div>
                            <div class="row p-5">
                                <div class=" col-sm-5">
                                    {{ Form::label('sale_paid_amount', $sale::attributeLabel('sale_paid_amount'), ['for' => 'sale_paid_amount']) }}
                                    {{ Form::text('sale_paid_amount', '', ['class' => 'form-control']) }}
                                </div>
                                <div class="col-sm-5">
                                    {{ Form::label('paidnow', $sale::attributeLabel('paidnow'), ['for' => 'paidnow']) }}
                                    {{ Form::date('paidnow', $sale->paidnow, ['class' => 'form-control']) }}
                                </div>
                                <div class="col-sm-2">
                                    {{ Form::label('paidnow', $sale::attributeLabel('paidnow'), ['for' => 'paidnow', 'style' => 'visibility:hidden']) }}
                                    <button class=" btn btn-md btn-block btn-success" id="submit-button-sales">Bill</button>
                                </div>
                            </div>
                            {{-- {{ Form::hidden('cart_token', $cart->cart_token, ['class' => 'form-control']) }} --}}
                            {{ Form::close() }}
                            <?php
								}
								?>

                            <?php
                            if ($sale->sale_paid_history) {
                                $history = explode('|', $sale->sale_paid_history);
                                echo '<div class="row"><div class="col-md-12"><table class="table  table-bordered"><thead class="text-center "><tr><th>Paid At</th><th>Paid Amount</th><th>Balance</th></tr></thead>';
                                foreach ($history as $key => $entry) {
                                    $history_json = json_decode($entry);
                                    echo '<tbody><tr><td>' . $history_json->at . '</td><td>' . $history_json->paidnow . '</td><td>' . $history_json->balance . '</td></tr></tbody>';
                                }
                                echo '</table></div></div>';
                            }
                            ?>

                        </div>
                    </div>
                </div>
            </div>
            {{-- <p>{{$sale->sale_id}}</p> --}}
        </div>
        <script>
            // $('#submit-button-cart').click(function(e) {
            // 	console.log('cart click');
            //     e.preventDefault();
            //     $.ajax({
            //         type: "POST",
            //         url: "/cart",
            //         data: $('#new-cart-form').serialize(),
            //         cache: false,
            //         success: function(response) {
            //             handleResponses(response, 'new-cart-form');
            //         },
            //         error: function(data) {
            //             handleResponses(data, 'new-cart-form');
            //         }
            //     });
            // });
            $('.qty').change(function(e) {
                e.preventDefault();
                $(".code").val('').trigger('change');
            });

            $('#submit-button-sales').click(function(e) {
                console.log('sales click');
                e.preventDefault();
                $.ajax({
                    type: "POST",
                    url: "/salesview/<?= $sale->sale_id ?>",
                    data: $('#update-sales-form').serialize(),
                    cache: false,
                    success: function(response) {
                        handleResponses(response, 'update-sales-form');
                    },
                    error: function(data) {
                        handleResponses(data, 'update-sales-form');
                    }
                });
            });

            $('select.code').select2({
                width: '100%',
                ajax: {
                    url: '/check-stock',
                    dataType: 'json',
                    allowClear: true,
                    data: function(params) {
                        return {
                            q: params.term,
                            code: $('.code').val(),
                            qty: $('.qty').val(),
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

            // $('select.type').select2({
            //     width: '100%',
            //     ajax: {
            //         url: '/get-attributes',
            //         dataType: 'json',
            //         allowClear: true,
            //         data: function(params) {
            //             return {
            //                 q: params.term,
            //                 type: 'type'
            //             };
            //         },
            //         processResults: function(data) {
            //             console.log(data);
            //             return {
            //                 results: data
            //             };
            //         },
            //         cache: true
            //     }
            // });

            // $('select.color').select2({
            //     width: '100%',
            //     ajax: {
            //         url: '/get-attributes',
            //         dataType: 'json',
            //         allowClear: true,
            //         data: function(params) {
            //             return {
            //                 q: params.term,
            //                 type: 'color'
            //             };
            //         },
            //         processResults: function(data) {
            //             console.log(data);
            //             return {
            //                 results: data
            //             };
            //         },
            //         cache: true
            //     }
            // });

            // $('select.size').select2({
            //     width: '100%',
            //     ajax: {
            //         url: '/get-attributes',
            //         dataType: 'json',
            //         allowClear: true,
            //         data: function(params) {
            //             return {
            //                 q: params.term,
            //                 type: 'size'
            //             };
            //         },
            //         processResults: function(data) {
            //             console.log(data);
            //             return {
            //                 results: data
            //             };
            //         },
            //         cache: true
            //     }
            // });
            // $('select.model').select2({
            //     width: '100%',
            //     ajax: {
            //         url: '/get-attributes',
            //         dataType: 'json',
            //         allowClear: true,
            //         data: function(params) {
            //             return {
            //                 q: params.term,
            //                 type: 'model'
            //             };
            //         },
            //         processResults: function(data) {
            //             console.log(data);
            //             return {
            //                 results: data
            //             };
            //         },
            //         cache: true
            //     }
            // });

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
