   @extends('layouts.panel')
   @section('content')
       <div class="content-header">
           @php
               $Settings = new \App\Models\Settings();
           @endphp
           <div class="container-fluid">
               <div class="row mb-2">
                   <div class="col-sm-6">
                   </div>
                   <div class="col-sm-6">
                       <ol class="breadcrumb float-sm-right">
                           <li class="breadcrumb-item"><a href="/llr">Manage LLR </a></li>
                           <li class="breadcrumb-item active">{{ $title }}</li>
                       </ol>
                   </div>
               </div>
           </div>
       </div>
       <section class="content">
           <div class="container">
               <div class="row">
                   <div class="col-md-8 offset-md-2">
                       <div class="card card-dark">
                           <div class="card-header">
                               <h3 class="card-title">Edit LLR
                                   <div class=" bg-success m-2  p-1 px-2 py-2 d-inline"style="border-radius:20px;">
                                       {{ $llr::attributeLabel('llr_remainder_flag') }}:
                                       {{ \App\Models\Settings::remainderData($llr->llr_remainder_flag) }}
                                   </div>
                               </h3>
                           </div>
                           <div class="card-body">
                               {{ Form::open(['url' => '/upload-llr-file', 'method' => 'POST', 'id' => 'new-llr-form', 'autocomplete' => 'off', 'enctype' => 'multipart/form-data']) }}
                               <div class="row">
                                   <div class="col-md-6">
                                       <div class="form-group">
                                           {{ Form::label('number', $llr::attributeLabel('llr_number'), ['for' => 'number', 'class' => 'required']) }}
                                           {{ Form::text('number', $llr->llr_number, ['class' => 'form-control', 'placeholder' => 'Application / Number']) }}
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <div class="row">
                                           <div class="col-md-6">
                                               <div class="form-group">
                                                   {{ Form::label('from_date', $llr::attributeLabel('llr_from_date'), ['for' => 'from_date', 'class' => '']) }}
                                                   {{ Form::date('from_date', $llr->llr_from_date, ['class' => 'form-control', 'placeholder' => 'From Date']) }}
                                               </div>
                                           </div>
                                           <div class="col-md-6">
                                               <div class="form-group">
                                                   {{ Form::label('end_date', $llr::attributeLabel('llr_end_date'), ['for' => 'end_date', 'class' => '']) }}
                                                   {{ Form::date('end_date', $llr->llr_end_date, ['class' => 'form-control', 'placeholder' => 'end Date']) }}
                                               </div>
                                           </div>
                                       </div>
                                   </div>
                               </div>
                               <div class="row">
                                   <div class="col-md-6">
                                       <div class="form-group">
                                           {{ Form::label('vehicle', $llr::attributeLabel('llr_vehicle'), ['for' => 'vehicle']) }}
                                           <div class="select2-primary">
                                               {{ Form::select('vehicle[]', \App\Models\Settings::vehicleData(), $llr->llr_vehicle, ['class' => 'form-control select2', 'data-placeholder' => ' Select ' . $llr::attributeLabel('llr_vehicle'), 'multiple' => 'multiple', 'id' => 'vehicle']) }}
                                           </div>
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <div class="form-group">
                                           {{ Form::label('badge', $llr::attributeLabel('llr_badge'), ['for' => 'badge']) }}
                                           <div class="select2-primary">
                                               <div class="form-control bg-gray">{{ $llr->llr_badge }}</div>
                                           </div>
                                       </div>
                                   </div>
                               </div>

                               <div class="row">
                                   <div class="col-md-6">
                                       <div class="form-group">
                                           {{ Form::label('fullname', $llr::attributeLabel('llr_fullname'), ['for' => 'fullname', 'class' => 'required']) }}
                                           {{ Form::text('fullname', $llr->llr_fullname, ['class' => 'form-control', 'placeholder' => 'Name']) }}
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <div class="form-group">
                                           {{ Form::label('reference', $llr::attributeLabel('llr_reference'), ['for' => 'reference']) }}
                                           {{ Form::text('reference', $llr->llr_reference, ['class' => 'form-control', 'placeholder' => $llr::attributeLabel('llr_reference')]) }}
                                       </div>
                                   </div>
                               </div>
                               <div class="row">
                                   <div class="col-md-6">
                                       <div class="form-group">
                                           {{ Form::label('email', $llr::attributeLabel('llr_email'), ['for' => 'email']) }}
                                           {{ Form::text('email', $llr->llr_email, ['class' => 'form-control', 'placeholder' => 'Email']) }}
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <div class="form-group">
                                           {{ Form::label('mobile', $llr::attributeLabel('llr_mobile'), ['for' => 'mobile', 'class' => 'required']) }}
                                           {{ Form::number('mobile', $llr->llr_mobile, ['class' => 'form-control', 'placeholder' => 'Mobile']) }}
                                       </div>
                                   </div>
                               </div>

                               <div class="row">
                                   <div class="col-md-6">
                                       <div class="form-group">
                                           {{ Form::label('payable_amount', $llr::attributeLabel('llr_payable_amount'), ['for' => 'payable_amount']) }}
                                           {{ Form::number('llr_payable_amount', $llr->llr_payable_amount, ['class' => 'form-control', 'placeholder' => 'llr_payable_amount']) }}
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <div class="form-group">
                                           {{ Form::label('paid_amount', $llr::attributeLabel('llr_paid_amount'), ['for' => 'paid_amount']) }}
                                           <div class="form-control bg-gray">{{ $llr->llr_paid_amount }}</div>
                                       </div>
                                   </div>
                               </div>
                               @php
                                   if ($llr->llr_balance_amount == 0) {
                                       echo '<h4 class="alert alert-success text-center">Full payments paid.</h4>';
                                   }
                               @endphp
                               <?php
										if($llr->llr_balance_amount >= 0 && $llr->llr_paid_amount < $llr->llr_payable_amount) {
										?>
                               <div class="row">
                                   <div class="col-md-4">
                                       <div class="form-group">
                                           {{ Form::label('balance_amount', $llr::attributeLabel('llr_balance_amount'), ['for' => 'balance_amount']) }}
                                           <div class="form-control bg-gray">{{ $llr->llr_balance_amount }}
                                           </div>
                                       </div>
                                   </div>
                                   <div class="col-md-4">
                                       <div class="form-group">
                                           {{ Form::label('paidnow', $llr::attributeLabel('llr_paidnow'), ['for' => 'paidnow']) }}
                                           {{ Form::number('paidnow', $llr->paidnow, ['class' => 'form-control', 'placeholder' => $llr::attributeLabel('llr_paidnow')]) }}
                                       </div>
                                   </div>
                                   <div class="col-md-4">
                                       <div class="form-group">
                                           {{ Form::label('paidat', $llr::attributeLabel('llr_paidat'), ['for' => 'paidat']) }}
                                           {{ Form::date('paidat', $llr->paidat, ['class' => 'form-control', 'placeholder' => $llr::attributeLabel('llr_paidat')]) }}
                                       </div>
                                   </div>
                               </div>
                               <?php
										}
										?>
                               <?php
                               if ($llr->llr_paid_history) {
                                   $history = explode('|', $llr->llr_paid_history);
                                   echo '<div class="row"><div class="col-md-12"><table class="table  table-bordered"><thead class="text-center "><tr><th>Paid At</th><th>Paid Amount</th><th>Balance</th></tr></thead>';
                                   foreach ($history as $key => $entry) {
                                       $history_json = json_decode($entry);
                                       echo '<tbody><tr><td>' . $Settings::dispalyDate($history_json->at) . '</td><td>' . $history_json->paidnow . '</td><td>' . $history_json->balance . '</td></tr></tbody>';
                                   }
                                   echo '</table></div></div>';
                               }
                               ?>
                               <?php
                               //    if($llr->llr_balance_amount >= 0 && $llr->llr_paid_amount < $llr->llr_payable_amount){
                               ?>
                               <div class="row">
                                   <div class="col-md-12">
                                       <div class="form-group">
                                           {{ Form::label('llr_file_name', $llr::attributeLabel('llr_file_name'), ['for' => 'llr_file_name', 'class' => 'col-12']) }}
                                           {{ Form::file('llr_file_name', null, ['class' => 'form-control', 'id' => 'llr_file_name', 'accept' => 'image/png,image/gif,image/jpeg']) }}
                                       </div>
                                       <div class="form-group hide file-up-group">
                                           <div class="progress">
                                               <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
                                                   role="progressbar" aria-valuenow="0" aria-valuemin="0"
                                                   aria-valuemax="100" style="width: 0%"></div>
                                           </div>
                                       </div>
                                       <div class="form-group">
                                           <span class="file-up-state text-green">
                                               @if (isset($llr->llr_file_name))
                                                       <div class="form-group">
                                                           <?php echo '<a href="' . url('/' . $Settings::LLR_IMG) . '/' . $llr->llr_file_name . '" target="_blank" class="css-class btn btn-dark" >View Attachments</a>'; ?>
                                                           {{-- // echo '<img src="' . url('/' . $Settings::LLR_IMG) . '/' . $llr->llr_file_name . '" class="css-class img-fluid" >'; --}}
                                                       </div>
                                                   @endif
                                           </span>
                                       </div>
                                   </div>
                               </div>
                               <?php
                               //    }
                               ?>
                               <div class="card-footer">
                                   {{ Form::button('Update', ['class' => 'btn btn-dark', 'id' => 'submit-button']) }}
                                   <?php
if($llr->llr_balance_amount >= 0 && $llr->llr_paid_amount < $llr->llr_payable_amount){
?>
                                   <?php
								}
								?>
                                   <a href="{{ url('/llr') }}" class="btn btn-danger">Back</a>
                               </div>
                               {{ Form::close() }}
                           </div>
                       </div>
                   </div>
               </div>
           </div>
           </div>
       </section>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js"></script>
       <script>
           $(document).ready(function() {
               $('.select2').select2();

               //   $('#new-llr-form').submit(function(e) {
               // 	  $('#submit-button').trigger('click');
               // 	  return false;
               //   });

               $('#llr_file_name').change(function(e) {
                   e.preventDefault();
                   $('#new-llr-form').submit();
               });

               $('#new-llr-form').ajaxForm({
                   beforeSend: function() {
                       var percentage = '0';
                       $('.file-up-group').removeClass('hide')
                       $('.file-up-state').html('')
                   },
                   uploadProgress: function(event, position, total, percentComplete) {
                       var percentage = percentComplete;
                       $('.progress .progress-bar').css("width", percentage + '%', function() {
                           return $(this).attr("aria-valuenow", percentage) + "%";
                       })
                   },
                   complete: function(xhr) {
                       $('.file-up-group').addClass('hide')
                       console.log(xhr.responseJSON);
                       if (xhr.responseJSON && xhr.responseJSON.llr_file_name) {
                           console.log(xhr.responseJSON.llr_file_name);
                           let previewHtml =
                               '<div class="form-group"><img class="css-class img-fluid" src="fileUrl" name="alt text" type="image"></div>';
                           if (xhr.responseJSON.fileUrl) {
                               previewHtml = previewHtml.replace('fileUrl', xhr.responseJSON.fileUrl);
                               $('.file-up-state').html(previewHtml +
                                   ' <input type="hidden" name="attached_file_name" value="' + xhr
                                   .responseJSON.llr_file_name + '">');
                           } else {
                               $('.file-up-state').html(
                                   '<?= $llr::attributeLabel('llr_file_name') ?> ' +
                                   ' attached' +
                                   ' <input type="hidden" name="attached_file_name" value="' + xhr
                                   .responseJSON.llr_file_name + '">');
                           }
                       }
                   }
               });

               $('#submit-button').click(function(e) {
                   e.preventDefault();
                   $.ajax({
                       type: "POST",
                       url: "/edit-llr/<?= $llr->llr_id ?>",
                       data: $('#new-llr-form').serialize(),
                       cache: false,
                       success: function(response) {
                           handleResponses(response, 'new-llr-form');
                       },
                       error: function(data) {
                           handleResponses(data, 'new-llr-form');
                       }
                   });
                   return false;
               });
           });
       </script>
   @endsection
