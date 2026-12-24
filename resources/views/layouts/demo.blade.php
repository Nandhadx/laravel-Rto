@php
if ($sale->sale_balance_amount == 0) {
    echo '<h4 class="alert alert-success text-center">Full payments paid.</h4>';
}
@endphp
<?php
if($sale->sale_balance_amount > 0) {
?>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            {{ Form::label('balance_amount', $sale::attributeLabel('sale_balance_amount'), ['for' => 'balance_amount']) }}
            <div class="form-control bg-gray">{{ $sale->sale_balance_amount }}
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {{ Form::label('paidnow', $sale::attributeLabel('llr_paidnow'), ['for' => 'paidnow']) }}
            {{ Form::number('paidnow', $sale->paidnow, ['class' => 'form-control', 'placeholder' => $sale::attributeLabel('llr_paidnow')]) }}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {{ Form::label('sale_billed_on', $sale::attributeLabel('llr_sale_billed_on'), ['for' => 'paidat']) }}
            {{ Form::date('sale_billed_on', $sale->sale_billed_on, ['class' => 'form-control', 'placeholder' => $sale::attributeLabel('llr_sale_billed_on')]) }}
        </div>
    </div>
</div>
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


{{-- <div class="col-md-4">
									  <div class="form-group">
										  {{ Form::label('paidnow', $sale::attributeLabel('llr_paidnow'), ['for' => 'paidnow']) }}
										  {{ Form::number('paidnow', $sale->paidnow, ['class' => 'form-control', 'placeholder' => $sale::attributeLabel('llr_paidnow')]) }}
									  </div>
								  </div>
								  <div class="col-md-4">
									  <div class="form-group">
										  {{ Form::label('sale_billed_on', $sale::attributeLabel('llr_sale_billed_on'), ['for' => 'paidat']) }}
										  {{ Form::date('sale_billed_on', $sale->sale_billed_on, ['class' => 'form-control', 'placeholder' => $sale::attributeLabel('llr_sale_billed_on')]) }}
									  </div>
								  </div> --}}
<table class="table">
    <thead>
        <th scope="col">Customer Name :</th>
        <th scope="col">Customer Mobile No:</th>
        <th scope="col">Billed Date:</th>
        <th scope="col">Customer Address:</th>
    </thead>
    <tbody>
        <tr>
            <td>{{ $sale->sale_customer_name }}</td>
            <td>{{ $sale->sale_customer_mobile }}</td>
            <td>{{ $Settings::dispalyDate($sale->sale_billed_on) }}</td>
            <td>{{  $sale->sale_customer_address }}</td>
        </tr>
    </tbody>
</table>


<div class="d-flex justify-content-around">
    <div class="">
        <h3 class="">Customer Name : {{ $sale->sale_customer_name }}</h3>
        <h3 class="">Customer Mobile No : {{ $sale->sale_customer_mobile }}</h3>
        <h3 class="">Billed Date :{{ $Settings::dispalyDate($sale->sale_billed_on) }}</h3>
        <h3 class="">Customer Address : {{ $sale->sale_customer_address }}</h3>
    </div>
    <div class="">

    </div>
</div>


if (!$sale) {
	abort(404, "#$id record was not found");
}
