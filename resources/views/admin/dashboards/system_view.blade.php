<br>
<!-- Info boxes -->
@hasanyrole('Admin|Manager|Director|Officer')
<br>
 <div class="row">
     <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
           <div class="inner">
              <h3>All Users</h3>
              <p><span class="info-box-number info-box-number-users"><small></small></span></p>
           </div>
           <div class="icon">
              <i class="ion ion-bag"></i>
           </div>
           <a href="#" class="small-box-footer"><i class="fas fa-arrow-circle-right"></i></a>
        </div>
     </div>


     <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
           <div class="inner">
              <h3>Admin</h3>
              <p><span class="info-box-number info-box-number-admin"><small></small></span></p>
           </div>
           <div class="icon">
              <i class="ion ion-bag"></i>
           </div>
           <a href="#" class="small-box-footer"><i class="fas fa-arrow-circle-right"></i></a>
        </div>
     </div>

     <!-- fix for small devices only -->
     <div class="clearfix hidden-md-up"></div>

     <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
           <div class="inner">
              <h3>Active Users</h3>
              <p><span class="info-box-number info-box-number-active-users"><small></small></span></p>
           </div>
           <div class="icon">
              <i class="ion ion-bag"></i>
           </div>
           <a href="#" class="small-box-footer"><i class="fas fa-arrow-circle-right"></i></a>
        </div>
     </div>


     <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
           <div class="inner">
              <h3>InActive Users</h3>
              <p><span class="info-box-number info-box-number-inactive-users"><small></small></span></p>
           </div>
           <div class="icon">
              <i class="ion ion-bag"></i>
           </div>
           <a href="#" class="small-box-footer"><i class="fas fa-arrow-circle-right"></i></a>
        </div>
     </div>



  </div>
  <!-- /.row -->
@endhasanyrole


</div>
<!-- /.row -->

<!-- Charting library -->
<script src="{{ asset('js/echarts.min.js') }}"></script>
<!-- Chartisan -->
<script src="{{ asset('js/chartisan_echarts.js') }}"></script>
<script>

$(document).ready(function(){

(function(){
      $('.info-box-number-inactive-users').html("<div class='loader-sm'>Loading...</div>");
       let request = $.get("{{ route('admin.dashboard.get_inactive_users') }}");

       request.done(function (e) {
            $('.info-box-number-inactive-users').html(e);
       })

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
             $('.info-box-number-inactive-users').html(msg);

     });//fail

     request.always(function(jqXHR){
         //always do something on fail or success
     });

})();

(function(){
        $('.info-box-number-active-users').html("<div class='loader-sm'>Loading...</div>");
        let request = $.get("{{ route('admin.dashboard.get_active_users') }}");

         request.done(function (e) {
              $('.info-box-number-active-users').html(e);
         })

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
               $('.info-box-number-active-users').html(msg);

       });//fail

       request.always(function(jqXHR){
           //always do something on fail or success
       });

})();

(function(){
        $('.info-box-number-admin').html("<div class='loader-sm'>Loading...</div>");
        let request = $.get("{{ route('admin.dashboard.get_admin') }}");

         request.done(function (e) {
              $('.info-box-number-admin').html(e);
         })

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
               $('.info-box-number-admin').html(msg);

       });//fail

       request.always(function(jqXHR){
           //always do something on fail or success
       });
})();

(function(){
       $('.info-box-number-users').html("<div class='loader-sm'>Loading...</div>");
       let request = $.get("{{ route('admin.dashboard.get_users') }}");

        request.done(function (e) {
             $('.info-box-number-users').html(e);
        })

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
              $('.info-box-number-users').html(msg);

      });//fail

      request.always(function(jqXHR){
          //always do something on fail or success
      });
})();

});
</script>
