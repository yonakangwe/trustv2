<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
    <!-- CSRF Token -->

  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title><?php echo e(config('app.name', 'RITA')); ?> | <?php echo e(date("Y")); ?></title>
  <!-- Application Css -->
  <link rel="icon" type="image/x-icon" href="<?php echo e(asset('images/favicon.ico')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/custom.css')); ?>">
 <link rel="stylesheet" href="<?php echo e(asset('css/template.css')); ?>">
 <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="<?php echo e(asset('css/google_font.css')); ?>">
  <?php echo $__env->yieldContent("css"); ?>
</head>
<!-- Template Layout -->
<body class="hold-transition sidebar-mini layout-footer-fixed <?php echo e(isset($collapse) ? 'sidebar-collapse':''); ?> text-small">
<!-- <body class="hold-transition sidebar-mini layout-boxed">-->
<!-- <body class="hold-transition sidebar-mini sidebar-collapse">-->
<!-- <body class="hold-transition sidebar-collapse layout-top-nav"> -->
<!-- <body class="hold-transition layout-top-nav"> -->
<!-- <body class="hold-transition sidebar-mini layout-navbar-fixed"> -->
<!-- <body class="hold-transition sidebar-mini"> -->
<div class="wrapper">
     <?php echo $__env->make("layouts/partials/_rita/_navbar", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
     <?php echo $__env->make("layouts/partials/_rita/_leftsidebar", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
            <?php echo $__env->yieldContent('breadcrumb'); ?>
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
          <!-- content to be displayed here -->
           <?php echo $__env->yieldContent("content"); ?>
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
     <?php echo $__env->make('layouts/partials/_rita/_rightsidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <footer class="main-footer">
     <?php echo $__env->make('layouts/partials/_rita/_footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- App js -->
<script type="text/javascript">

</script>

<script src="<?php echo e(asset('js/app.js')); ?>"></script>
<!-- jQuery & PAGE PLUGINS -->
<script src="<?php echo e(asset('admin-lte/plugins/jquery/jquery.min.js')); ?>"></script>
<script src="<?php echo e(asset('admin-lte/plugins/jquery-validation/jquery.validate.min.js')); ?>"></script>
<script src="<?php echo e(asset('admin-lte/plugins/jquery-validation/additional-methods.min.js')); ?>"></script>
<!-- toastr -->
<script src="<?php echo e(asset('admin-lte/plugins/toastr/toastr.min.js')); ?>"></script>

<script type="text/javascript">
    <?php if(Session::has('success')): ?>
    toastr.success('<?php echo e(Session::get('success')); ?>');
    <?php endif; ?>
    <?php if(Session::has('error')): ?>
    toastr.error('<?php echo e(Session::get('error')); ?>');
    <?php endif; ?>
    <?php if(Session::has('info')): ?>
    toastr.info('<?php echo e(Session::get('info')); ?>');
    <?php endif; ?>
    <?php if(Session::has('warning')): ?>
    toastr.warning('<?php echo e(Session::get('warning')); ?>');
    <?php endif; ?>
</script>

<script type="text/javascript">
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
</script>
<?php echo $__env->yieldContent('js'); ?>
<?php echo $__env->yieldPushContent("script"); ?>
</body>
</html>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/layouts/master.blade.php ENDPATH**/ ?>