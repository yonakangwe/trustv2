<?php
$uniqueID = sha1(time() . uniqid());
?>


<?php $__env->startSection('breadcrumb'); ?>
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark"> </h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#"> </a></li>
        </ol>
    </div><!-- /.col -->
</div><!-- /.row -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card card-default">
            <!-- card-header -->
            <div class="card-header">
                <h4 class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Dashboard And Reports</h4>
            </div>

            <div class="card-body">
                <nav>
                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                        <a class="nav-item nav-link active text-dark" id="nav-view-trust-registration-summary-tab<?php echo e($uniqueID); ?>" data-toggle="tab" href="#nav-view-trust-registration-summary<?php echo e($uniqueID); ?>" role="tab" aria-controls="nav-view-trust-registration-summary<?php echo e($uniqueID); ?>" aria-selected="true"><span class="tab-title"><i class="fas fa list"></i><b>Download Report</b> </span></a>
                        <a class="nav-item nav-link text-dark" id="nav-view-trust-application-tab<?php echo e($uniqueID); ?>" data-toggle="tab" href="#nav-view-trust-application<?php echo e($uniqueID); ?>" role="tab" aria-controls="nav-view-trust-application<?php echo e($uniqueID); ?>" aria-selected="true"><span class="tab-title"><i class="fas fa list"></i><b>Application Report</b> </span></a>
                        <a class="nav-item nav-link text-dark" id="nav-view-trust-payment-summary-tab<?php echo e($uniqueID); ?>" data-toggle="tab" href="#nav-view-trust-payment-summary<?php echo e($uniqueID); ?>" role="tab" aria-controls="nav-view-trust-payment-summary<?php echo e($uniqueID); ?>" aria-selected="true"><span class="tab-title"><i class="fas fa list"></i><b>Payments Report</b> </span></a>
                    </div>
                </nav>

                <div class="tab-content" id="nav-tabContent">

                    <div class="tab-pane fade show active" id="nav-view-trust-registration-summary<?php echo e($uniqueID); ?>" role="tabpanel" aria-labelledby="nav-view-trust-registration-summary-tab<?php echo e($uniqueID); ?>">
                        <div id="viewSystemReportSummaryTab<?php echo e($uniqueID); ?>"></div>
                    </div>
                    <div class="tab-pane fade" id="nav-view-trust-payment-summary<?php echo e($uniqueID); ?>" role="tabpanel" aria-labelledby="nav-view-trust-payment-summary-tab<?php echo e($uniqueID); ?>">
                        <div id="viewPaymentReportSummaryTab<?php echo e($uniqueID); ?>"></div>
                    </div>
                    <div class="tab-pane fade" id="nav-view-trust-application<?php echo e($uniqueID); ?>" role="tabpanel" aria-labelledby="nav-view-trust-application-tab<?php echo e($uniqueID); ?>">
                        <div id="viewTrustApplicationSummaryTab<?php echo e($uniqueID); ?>"></div>
                    </div>

                </div>

            </div>
        </div>
    </div>
    <!-- col -->
</div>
<!-- row -->

<?php $__env->startSection('js'); ?>

<script>
    (function() {
        $('#viewSystemReportSummaryTab<?php echo e($uniqueID); ?>').html('<div class="loader"></div>');
        let request = $.get("<?php echo e(route('admin.report.trust_registration_view')); ?>");

        request.done(function(e) {
            $('#viewSystemReportSummaryTab<?php echo e($uniqueID); ?>').html(e);
        })

        request.fail(function(jqXHR, exception) {
            var msg = '';
            if (jqXHR.status === 0) {
                msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
            } else if (jqXHR.status == 401) {
                msg = '<span style="color:red;"><b>Unauthorized.[401]</b></span>';
            } else if (jqXHR.status == 403) {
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
                msg = '<span style="color:red;"><b>Uncaught Error.\n' + jqXHR.responseText + '</b></span>';
            }
            $('#viewSystemReportSummaryTab<?php echo e($uniqueID); ?>').html(msg);

        }); //fail

        request.always(function(jqXHR) {
            //always do something on fail or success
        });

    })();

    $('#nav-tab a[href="#nav-view-trust-registration-summary<?php echo e($uniqueID); ?>').on('click', function(e) {
        e.preventDefault();
        $('#viewSystemReportSummaryTab<?php echo e($uniqueID); ?>').html('<div class="loader"></div>');
        let request = $.get("<?php echo e(route('admin.report.trust_registration_view')); ?>");

        request.done(function(e) {
            $('#viewSystemReportSummaryTab<?php echo e($uniqueID); ?>').html(e);
        })

        request.fail(function(jqXHR, exception) {
            var msg = '';
            if (jqXHR.status === 0) {
                msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
            } else if (jqXHR.status == 401) {
                msg = '<span style="color:red;"><b>Unauthorized.[401]</b></span>';
            } else if (jqXHR.status == 403) {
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
                msg = '<span style="color:red;"><b>Uncaught Error.\n' + jqXHR.responseText + '</b></span>';
            }
            $('#viewSystemReportSummaryTab<?php echo e($uniqueID); ?>').html(msg);

        }); //fail

        request.always(function(jqXHR) {
            //always do something on fail or success
        });

    });


    $('#nav-tab a[href="#nav-view-trust-payment-summary<?php echo e($uniqueID); ?>').on('click', function(e) {
        e.preventDefault();
        $('#viewPaymentReportSummaryTab<?php echo e($uniqueID); ?>').html('<div class="loader"></div>');
        let request = $.get("<?php echo e(route('admin.report.trust_payment_view')); ?>");

        request.done(function(e) {
            $('#viewPaymentReportSummaryTab<?php echo e($uniqueID); ?>').html(e);
        })

        request.fail(function(jqXHR, exception) {
            var msg = '';
            if (jqXHR.status === 0) {
                msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
            } else if (jqXHR.status == 401) {
                msg = '<span style="color:red;"><b>Unauthorized.[401]</b></span>';
            } else if (jqXHR.status == 403) {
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
                msg = '<span style="color:red;"><b>Uncaught Error.\n' + jqXHR.responseText + '</b></span>';
            }
            $('#viewPaymentReportSummaryTab<?php echo e($uniqueID); ?>').html(msg);

        }); //fail

        request.always(function(jqXHR) {
            //always do something on fail or success
        });

    });


    $('#nav-tab a[href="#nav-view-trust-application<?php echo e($uniqueID); ?>').on('click', function(e) {
        e.preventDefault();
        $('#viewTrustApplicationSummaryTab<?php echo e($uniqueID); ?>').html('<div class="loader"></div>');
        let request = $.get("<?php echo e(route('admin.report.trust_application_view')); ?>");

        request.done(function(e) {
            $('#viewTrustApplicationSummaryTab<?php echo e($uniqueID); ?>').html(e);
        })

        request.fail(function(jqXHR, exception) {
            var msg = '';
            if (jqXHR.status === 0) {
                msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
            } else if (jqXHR.status == 401) {
                msg = '<span style="color:red;"><b>Unauthorized.[401]</b></span>';
            } else if (jqXHR.status == 403) {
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
                msg = '<span style="color:red;"><b>Uncaught Error.\n' + jqXHR.responseText + '</b></span>';
            }
            $('#viewTrustApplicationSummaryTab<?php echo e($uniqueID); ?>').html(msg);

        }); //fail

        request.always(function(jqXHR) {
            //always do something on fail or success
        });

    });
</script>
<?php $__env->stopSection(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/kangwe/github/trustv2/resources/views/admin/reports/index.blade.php ENDPATH**/ ?>