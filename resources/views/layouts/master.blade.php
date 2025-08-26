<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
    <!-- CSRF Token -->

  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'RITA') }} | {{date("Y")}}</title>
  <!-- Application Css -->
  <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
 <link rel="stylesheet" href="{{ asset('css/template.css') }}">
 <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="{{ asset('css/google_font.css') }}">
  @yield("css")
</head>
<!-- Template Layout -->
<body class="hold-transition sidebar-mini layout-footer-fixed {{ isset($collapse) ? 'sidebar-collapse':'' }} text-small">
<!-- <body class="hold-transition sidebar-mini layout-boxed">-->
<!-- <body class="hold-transition sidebar-mini sidebar-collapse">-->
<!-- <body class="hold-transition sidebar-collapse layout-top-nav"> -->
<!-- <body class="hold-transition layout-top-nav"> -->
<!-- <body class="hold-transition sidebar-mini layout-navbar-fixed"> -->
<!-- <body class="hold-transition sidebar-mini"> -->
<div class="wrapper">
     @include("layouts/partials/_rita/_navbar")
     @include("layouts/partials/_rita/_leftsidebar")
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
            @yield('breadcrumb')
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
          <!-- content to be displayed here -->
           @yield("content")
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
     @include('layouts/partials/_rita/_rightsidebar')
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <footer class="main-footer">
     @include('layouts/partials/_rita/_footer')
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- App js -->
<script type="text/javascript">

</script>

<script src="{{ asset('js/app.js') }}"></script>
<!-- jQuery & PAGE PLUGINS -->
<script src="{{ asset('admin-lte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<!-- toastr -->
<script src="{{ asset('admin-lte/plugins/toastr/toastr.min.js') }}"></script>

<script type="text/javascript">
    @if(Session::has('success'))
    toastr.success('{{Session::get('success')}}');
    @endif
    @if(Session::has('error'))
    toastr.error('{{Session::get('error')}}');
    @endif
    @if(Session::has('info'))
    toastr.info('{{Session::get('info')}}');
    @endif
    @if(Session::has('warning'))
    toastr.warning('{{Session::get('warning')}}');
    @endif
</script>

<script type="text/javascript">
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
</script>
@yield('js')
@stack("script")
</body>
</html>
