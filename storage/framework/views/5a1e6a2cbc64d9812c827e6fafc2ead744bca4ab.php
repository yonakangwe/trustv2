
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Login</title>

  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo e(asset('admin-lte/plugins/fontawesome-free/css/all.min.css')); ?>">
  <link rel="icon" type="image/x-icon" href="<?php echo e(asset('images/favicon.ico')); ?>">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="<?php echo e(asset('admin-lte/plugins/icheck-bootstrap/icheck-bootstrap.min.css')); ?>">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
  <!-- toastr -->
  <script src="<?php echo e(asset('admin-lte/plugins/toastr/toastr.min.js')); ?>"></script>
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <!-- <link href="<?php echo e(asset('images/login_rita_bg.fc3e7d92e3f49ddac8c7.png')); ?>" rel="stylesheet"> -->
    <style>
     hr { display: block; height: 1px;
        border: 0; border-top: 3px solid #315c72;
        margin: 1em 0; padding: 0; }

    </style>

</head>
<body class="hold-transition">

    <?php echo $__env->yieldContent('content'); ?>

<!-- jQuery -->
<script src="<?php echo e(asset('admin-lte/plugins/jquery/jquery.min.js')); ?>"></script>
<!-- Bootstrap 4 -->
<script src="<?php echo e(asset('admin-lte/plugins/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<!-- AdminLTE App -->
<script src="<?php echo e(asset('admin-lte/dist/js/adminlte.min.js')); ?>"></script>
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

<?php echo $__env->yieldPushContent("script"); ?>
<?php echo $__env->yieldContent("js"); ?>

</body>
</html>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/layouts/app.blade.php ENDPATH**/ ?>