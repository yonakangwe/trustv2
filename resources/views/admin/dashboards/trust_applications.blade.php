<br>

<!-- Info boxes -->
@hasanyrole('Admin|Manager|Director|Officer')
<div class="row">

    <!-- ── T1.6 Applications ───────────────────────────── -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>T1.6 Applications</h3>
                <p>
                    <span class="info-box-number info-box-number-t16-applications">
                        <small></small>
                    </span>
                </p>
            </div>
            <div class="icon"><i class="ion ion-bag"></i></div>
            <a href="#" class="small-box-footer">
                <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- ── T1.3 Applications ───────────────────────────── -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>T1.3 Applications</h3>
                <p>
                    <span class="info-box-number info-box-t13-applications">
                        <small></small>
                    </span>
                </p>
            </div>
            <div class="icon"><i class="ion ion-bag"></i></div>
            <a href="#" class="small-box-footer">
                <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- ── T1.2 Applications ───────────────────────────── -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>T1.2 Applications</h3>
                <p>
                    <span class="info-box-number info-box-number-t12-applications">
                        <small></small>
                    </span>
                </p>
            </div>
            <div class="icon"><i class="ion ion-bag"></i></div>
            <a href="#" class="small-box-footer">
                <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- ── Trust Applications ──────────────────────────── -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>Trust Applications</h3>
                <p>
                    <span class="info-box-number info-box-number-trust-applications">
                        <small></small>
                    </span>
                </p>
            </div>
            <div class="icon"><i class="ion ion-bag"></i></div>
            <a href="#" class="small-box-footer">
                <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- ── Search Applications ─────────────────────────── -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>Search Applications</h3>
                <p>
                    <span class="info-box-number info-box-number-search">
                        <small></small>
                    </span>
                </p>
            </div>
            <div class="icon"><i class="ion ion-bag"></i></div>
            <a href="#" class="small-box-footer">
                <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- ── Consent to Acquire Property ─────────────────── -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>Consent</h3>
                <p>
                    <span class="info-box-number info-box-number-consent-property">
                        <small></small>
                    </span>
                </p>
            </div>
            <div class="icon"><i class="fas fa-envelope"></i></div>
            <a href="#" class="small-box-footer">
                <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- ── Obtain Certified Copy ───────────────────────── -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>Obtain Certified Copy</h3>
                <p>
                    <span class="info-box-number info-box-number-certification">
                        <small></small>
                    </span>
                </p>
            </div>
            <div class="icon"><i class="fas fa-envelope"></i></div>
            <a href="#" class="small-box-footer">
                <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

</div><!-- /.row -->
@endhasanyrole


<!-- Charting library -->
<script src="{{ asset('js/echarts.min.js') }}"></script>
<!-- Chartisan -->
<script src="{{ asset('js/chartisan_echarts.js') }}"></script>
<script>

$(document).ready(function(){

(function(){
      $('.info-box-number-trust-applications').html("<div class='loader-sm'>Loading...</div>");
       let request = $.get("{{ route('admin.trust_application_dashboard.get_trust_application') }}");

       request.done(function (e) {
            $('.info-box-number-trust-applications').html(e);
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
             $('.info-box-number-trust-applications').html(msg);

     });//fail

     request.always(function(jqXHR){
         //always do something on fail or success
     });

})();

(function(){
        $('.info-box-number-t12-applications').html("<div class='loader-sm'>Loading...</div>");
        let request = $.get("{{ route('admin.trust_application_dashboard.get_t12_application') }}");

         request.done(function (e) {
              $('.info-box-number-t12-applications').html(e);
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
               $('.info-box-number-t12-applications').html(msg);

       });//fail

       request.always(function(jqXHR){
           //always do something on fail or success
       });

})();

(function(){
        $('.info-box-t13-applications').html("<div class='loader-sm'>Loading...</div>");
        let request = $.get("{{ route('admin.trust_application_dashboard.get_t13_application') }}");

         request.done(function (e) {
              $('.info-box-t13-applications').html(e);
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
               $('.info-box-t13-applications').html(msg);

       });//fail

       request.always(function(jqXHR){
           //always do something on fail or success
       });
})();

(function(){
       $('.info-box-number-t16-applications').html("<div class='loader-sm'>Loading...</div>");
       let request = $.get("{{ route('admin.trust_application_dashboard.get_t16_application') }}");

        request.done(function (e) {
             $('.info-box-number-t16-applications').html(e);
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
              $('.info-box-number-t16-applications').html(msg);

      });//fail

      request.always(function(jqXHR){
          //always do something on fail or success
      });
})();

(function(){
       $('.info-box-number-t15-applications').html("<div class='loader-sm'>Loading...</div>");
       let request = $.get("{{ route('admin.trust_application_dashboard.get_t15_application') }}");

        request.done(function (e) {
             $('.info-box-number-t15-applications').html(e);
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
              $('.info-box-number-t15-applications').html(msg);

      });//fail

      request.always(function(jqXHR){
          //always do something on fail or success
      });
})();



(function(){
       $('.info-box-number-search').html("<div class='loader-sm'>Loading...</div>");
       let request = $.get("{{ route('admin.trust_application_dashboard.search_application') }}");

        request.done(function (e) {
             $('.info-box-number-search').html(e);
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
              $('.info-box-number-search').html(msg);

      });//fail

      request.always(function(jqXHR){
          //always do something on fail or success
      });
})();



(function(){
       $('.info-box-number-consent-property').html("<div class='loader-sm'>Loading...</div>");
       let request = $.get("{{ route('admin.trust_application_dashboard.consent_property') }}");

        request.done(function (e) {
             $('.info-box-number-consent-property').html(e);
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
              $('.info-box-number-consent-property').html(msg);

      });//fail

      request.always(function(jqXHR){
          //always do something on fail or success
      });
})();




(function(){
       $('.info-box-number-certification').html("<div class='loader-sm'>Loading...</div>");
       let request = $.get("{{ route('admin.trust_application_dashboard.certification') }}");

        request.done(function (e) {
             $('.info-box-number-certification').html(e);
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
              $('.info-box-number-certification').html(msg);

      });//fail

      request.always(function(jqXHR){
          //always do something on fail or success
      });
})();


});
</script>
