<?php
$uniqueID = sha1(time().uniqid());
?>

<div class="btn-group btn-group-xs pull-right" role="group">
        <a href="#" class="btn btn-info btn-sm"
                    data-target="#viewTrustSearchDetailsModal{{$id.'-'.$uniqueID}}"
                    data-toggle="modal"
                    data-whatever="@mdo"
                    onclick="view_incorporation_details_modal{{$id.'_'.$uniqueID}}()"
                    title="View Application Details">
            <span class="fa fa-list" aria-hidden="true"> </span>
        </a>


        <a href="#" class="btn btn-primary btn-sm"
                    data-target="#feedbackTrustSearchDetailsModal{{$id.'-'.$uniqueID}}"
                    data-toggle="modal"
                    data-whatever="@mdo"
                    onclick="feedback_search_application_details_modal{{$id.'_'.$uniqueID}}()"
                    title="Write Report">
             <span class="fa fa-edit" aria-hidden="true"></span>
        </a>

        <a href="#" class="btn btn-primary btn-sm"
                    data-target="#sendTrustSearchDetailsModal{{$id.'-'.$uniqueID}}"
                    data-toggle="modal"
                    data-whatever="@mdo"
                    onclick="send_incorporation_application_details_modal{{$id.'_'.$uniqueID}}()"
                    title="Send To">
             <span class="fa fa-paper-plane" aria-hidden="true"></span>
        </a>


  <!-- @hasanyrole('Admin|Manager|Director')
        <a href="#" class="btn btn-success btn-sm"
                    onclick="approve_incorporation_details_modal{{$id.'_'.$uniqueID}}()"
                    title="Approve Application">
            <span class="fas fa-check" aria-hidden="true"> </span>
        </a>
   @endhasanyrole -->
    </div>


<script>

    function view_incorporation_details_modal{{$id.'_'.$uniqueID}}() {
         $('#viewTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}').html("<div class='loader'>Loading...</div>");
         let request = $.post("{{ route('admin.search_application_detail.index')}}",{
                                                                   'id':'{{$id}}'
                                                                   ,'_token':'{{csrf_token()}}'
                                                                 });
            request.done(function (e) {
              $('#viewTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}').html(e);
          });
          request.fail(function(jqXHR, exception){
                    var msg = '';
                    if (jqXHR.status === 0) {
                        msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
                    }else if (jqXHR.status == 401) {
                        msg = '<span style="color:red;"><b>Unauthorized.[401]</b></span>';
                    }else if (jqXHR.status == 403) {
                        msg = '<span style="color:red;"><b>This action is unauthorized.[403(Forbidden)]</b></span>';
                    } else if (jqXHR.status == 404) {
                        msg = '<span style="color:red;"><b>Requested page not found.[404]</b></span>';
                    } else if (jqXHR.status == 500) {
                        msg = '<span style="color:red;"><b>Internal Server Error [500].</b></span>';
                    } else if (exception === 'parsererror') {
                        msg = '<span style="color:red;"><b>Requested JSON parse failed.</b></span>';
                    } else if (exception === 'timeout') {
                        msg = '<span style="color:red;"><b>Time out error.</b></span>';
                    } else if (exception === 'abort') {
                        msg = '<span style="color:red;"><b>Ajax request aborted.</b></span>';
                    } else {
                        msg = '<span style="color:red;"><b>Uncaught Error.\n' + jqXHR.responseText+'</b></span>';
                    }
                    $('#viewTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}').html(msg);
                  });//fail

                    request.always(function(jqXHR){
                      //always do something on fail or success
                  });
    }

  
    // function approve_incorporation_details_modal{{$id.'_'.$uniqueID}}() {
    //
    //      let request = $.post("{{ route('admin.search_application_action.approve')}}",{
    //                                                                'id':'{{$id}}'
    //                                                                ,'_token':'{{csrf_token()}}'
    //                                                              });
    //         request.done(function (e) {
    //           if(!e.error){
    //                toastr.success(e.messages[0]);
    //                window.location = "{{ route('admin.search_application_progress.index') }}";
    //
    //           }else{
    //               for(var i = 0; i < (e.messages).length; i++){
    //                 toastr.error(e.messages[i]);
    //               }
    //           }
    //       });
    //       request.fail(function(jqXHR, exception){
    //                 var msg = '';
    //                 if (jqXHR.status === 0) {
    //                     msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
    //                 }else if (jqXHR.status == 401) {
    //                     msg = '<span style="color:red;"><b>Unauthorized.[401]</b></span>';
    //                 }else if (jqXHR.status == 403) {
    //                     msg = '<span style="color:red;"><b>This action is unauthorized.[403(Forbidden)]</b></span>';
    //                 } else if (jqXHR.status == 404) {
    //                     msg = '<span style="color:red;"><b>Requested page not found.[404]</b></span>';
    //                 } else if (jqXHR.status == 500) {
    //                     msg = '<span style="color:red;"><b>Internal Server Error [500].</b></span>';
    //                 } else if (exception === 'parsererror') {
    //                     msg = '<span style="color:red;"><b>Requested JSON parse failed.</b></span>';
    //                 } else if (exception === 'timeout') {
    //                     msg = '<span style="color:red;"><b>Time out error.</b></span>';
    //                 } else if (exception === 'abort') {
    //                     msg = '<span style="color:red;"><b>Ajax request aborted.</b></span>';
    //                 } else {
    //                     msg = '<span style="color:red;"><b>Uncaught Error.\n' + jqXHR.responseText+'</b></span>';
    //                 }
    //                   toastr.error(msg);
    //               });//fail
    //
    //                 request.always(function(jqXHR){
    //                   //always do something on fail or success
    //               });
    // }


    function send_incorporation_application_details_modal{{$id.'_'.$uniqueID}}() {
         $('#sendTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}').html("<div class='loader'>Loading...</div>");

            let request =  $.post("{{ route('admin.search_application_action.send_view')}}",{
                                                                      'id':'{{$id}}'
                                                                      ,'_token':'{{csrf_token()}}'
                                                                    });
            request.done(function (e) {
              $('#sendTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}').html(e);
          });
          request.fail(function(jqXHR, exception){
                    var msg = '';
                    if (jqXHR.status === 0) {
                        msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
                    }else if (jqXHR.status == 401) {
                        msg = '<span style="color:red;"><b>Unauthorized.[401]</b></span>';
                    }else if (jqXHR.status == 403) {
                        msg = '<span style="color:red;"><b>This action is unauthorized.[403(Forbidden)]</b></span>';
                    } else if (jqXHR.status == 404) {
                        msg = '<span style="color:red;"><b>Requested page not found.[404]</b></span>';
                    } else if (jqXHR.status == 500) {
                        msg = '<span style="color:red;"><b>Internal Server Error [500].</b></span>';
                    } else if (exception === 'parsererror') {
                        msg = '<span style="color:red;"><b>Requested JSON parse failed.</b></span>';
                    } else if (exception === 'timeout') {
                        msg = '<span style="color:red;"><b>Time out error.</b></span>';
                    } else if (exception === 'abort') {
                        msg = '<span style="color:red;"><b>Ajax request aborted.</b></span>';
                    } else {
                        msg = '<span style="color:red;"><b>Uncaught Error.\n' + jqXHR.responseText+'</b></span>';
                    }
                    $('#sendTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}').html(msg);
                  });//fail

                    request.always(function(jqXHR){
                      //always do something on fail or success
                  });
    }

    function feedback_search_application_details_modal{{$id.'_'.$uniqueID}}() {
         $('#feedbackTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}').html("<div class='loader'>Loading...</div>");

            let request =  $.post("{{ route('admin.search_application_action.feedback_view')}}",{
                                                                      'id':'{{$id}}'
                                                                      ,'_token':'{{csrf_token()}}'
                                                                    });
            request.done(function (e) {
              $('#feedbackTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}').html(e);
          });
          request.fail(function(jqXHR, exception){
                    var msg = '';
                    if (jqXHR.status === 0) {
                        msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
                    }else if (jqXHR.status == 401) {
                        msg = '<span style="color:red;"><b>Unauthorized.[401]</b></span>';
                    }else if (jqXHR.status == 403) {
                        msg = '<span style="color:red;"><b>This action is unauthorized.[403(Forbidden)]</b></span>';
                    } else if (jqXHR.status == 404) {
                        msg = '<span style="color:red;"><b>Requested page not found.[404]</b></span>';
                    } else if (jqXHR.status == 500) {
                        msg = '<span style="color:red;"><b>Internal Server Error [500].</b></span>';
                    } else if (exception === 'parsererror') {
                        msg = '<span style="color:red;"><b>Requested JSON parse failed.</b></span>';
                    } else if (exception === 'timeout') {
                        msg = '<span style="color:red;"><b>Time out error.</b></span>';
                    } else if (exception === 'abort') {
                        msg = '<span style="color:red;"><b>Ajax request aborted.</b></span>';
                    } else {
                        msg = '<span style="color:red;"><b>Uncaught Error.\n' + jqXHR.responseText+'</b></span>';
                    }
                    $('#feedbackTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}').html(msg);
                  });//fail

                    request.always(function(jqXHR){
                      //always do something on fail or success
                  });
    }



    function delete_search_details_modal{{$id.'_'.$uniqueID}}() {
         $('#deleteTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}').html("<div class='loader'>Loading...</div>");
         $('#delete-btn-{{$id.'-'.$uniqueID}}').hide();
            let request  = $.post("#",{_token:"{{csrf_token()}}"});
            request.done(function (e) {
                if(!e.error){
                        for(var i = 0; i < (e.messages).length; i++){
                          $('#deleteTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}').html("<medium><i class='fa fa-check-circle text-success'></i>"+e.messages[i]+"</medium>");
                            toastr.success(e.messages[i]);
                            return;
                                }
                          }else{
                              for(var i = 0; i < (e.messages).length; i++){
                                $('#deleteTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}').html("<medium><i class='fa fa-info-circle text-danger'></i>"+e.messages[i]+"</medium>");
                                toastr.error(e.messages[i]);
                              return ;
                            }
                      }
              });
             request.fail(function(jqXHR, exception){
                    var msg = '';
                    if (jqXHR.status === 0) {
                        msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
                    }else if (jqXHR.status == 401) {
                        msg = '<span style="color:red;"><b>Unauthorized.[401]</b></span>';
                    }else if (jqXHR.status == 403) {
                        msg = '<span style="color:red;"><b>This action is unauthorized.[403(Forbidden)]</b></span>';
                    } else if (jqXHR.status == 404) {
                        msg = '<span style="color:red;"><b>Requested page not found.[404]</b></span>';
                    } else if (jqXHR.status == 500) {
                        msg = '<span style="color:red;"><b>Internal Server Error [500].</b></span>';
                    } else if (exception === 'parsererror') {
                        msg = '<span style="color:red;"><b>Requested JSON parse failed.</b></span>';
                    } else if (exception === 'timeout') {
                        msg = '<span style="color:red;"><b>Time out error.</b></span>';
                    } else if (exception === 'abort') {
                        msg = '<span style="color:red;"><b>Ajax request aborted.</b></span>';
                    } else {
                        msg = '<span style="color:red;"><b>Uncaught Error.\n' + jqXHR.responseText+'</b></span>';
                    }
                    $('#deleteTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}').html(msg);
                  });//fail

                    request.always(function(jqXHR){
                      //always do something on fail or success
                  });
         }
    function view_search_details_index{{$id.'_'.$uniqueID}}(){
      _datatable.draw();
    }

</script>

<div class="modal fade" id="viewTrustSearchDetailsModal{{$id.'-'.$uniqueID}}" tabindex="-1" role="dialog" aria-labelledby="viewModelForPermissionDetails{{$id.'-'.$uniqueID}}Label">
<div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title" id="viewTrustSearchDetailsModalTitle{{$id.'-'.$uniqueID}}Label">Details of {{ $name }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <div id="viewTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}"></div>
    </div>
    <div class="modal-footer justify-content-between">
         <strong>Copyright &copy; {{ date('Y')}} - {{ date('Y') + 1 }} <a href="#">RITA Information System</a>.</strong> All rights reserved.
    </div>
    </div>
    <!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- /.modal -->


<div class="modal fade"  id="deleteTrustSearchDetailsModal{{$id.'-'.$uniqueID}}">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title" id="deleteTrustSearchDetailsModalTitle{{$id.'-'.$uniqueID}}">Are you sure you want delete?</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close" data-dismiss="modal" onclick="view_search_details_index{{$id.'_'.$uniqueID}}()">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              {{ $name }}&nbsp;
              <div id="deleteTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}"></div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" id="close-btn-{{$id.'-'.$uniqueID}}" data-dismiss="modal" onclick="view_search_details_index{{$id.'_'.$uniqueID}}()">Close</button>
              <button type="button" class="btn btn-danger" id="delete-btn-{{$id.'-'.$uniqueID}}" onclick="delete_search_details_modal{{$id.'_'.$uniqueID}}()">Delete</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
<!-- /.modal -->



<div class="modal fade" id="feedbackTrustSearchDetailsModal{{$id.'-'.$uniqueID}}" tabindex="-1" role="dialog" aria-labelledby="feedbackTrustSearchDetailsModal{{$id.'-'.$uniqueID}}Label">
<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title" id="feedbackTrustSearchDetailsModalTitle{{$id.'-'.$uniqueID}}Label">Search of Trustees Feedback</h4>
        <span style="text-align:left;" id="viewLoadingStatus{{$id}}"></span>
        <button type="button" id="update_search_close_modal_btn" class="close" data-dismiss="modal" aria-label="Close" data-dismiss="modal" onclick="view_search_details_index{{$id.'_'.$uniqueID}}()">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <div id="feedbackTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}"></div>
    </div>
    <div class="modal-footer justify-content-between">
         <strong>Copyright &copy; {{ date('Y')}} - {{ date('Y') + 1 }} <a href="#">RITA Information System</a>.</strong> All rights reserved.
    </div>
    </div>
    <!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- /.modal -->


<div class="modal fade" id="sendTrustSearchDetailsModal{{$id.'-'.$uniqueID}}" tabindex="-1" role="dialog" aria-labelledby="sendTrustSearchDetailsModal{{$id.'-'.$uniqueID}}Label">
<div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title" id="sendTrustSearchDetailsModalTitle{{$id.'-'.$uniqueID}}Label">Actions</h4>
        <span style="text-align:left;" id="viewLoadingStatus{{$id}}"></span>
        <button type="button" id="update_search_close_modal_btn" class="close" data-dismiss="modal" aria-label="Close" data-dismiss="modal" onclick="view_search_details_index{{$id.'_'.$uniqueID}}()">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <div id="sendTrustSearchDetailsModalBody{{$id.'-'.$uniqueID}}"></div>
    </div>
    <div class="modal-footer justify-content-between">
         <strong>Copyright &copy; {{ date('Y')}} - {{ date('Y') + 1 }} <a href="#">RITA Information System</a>.</strong> All rights reserved.
    </div>
    </div>
    <!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- /.modal -->
