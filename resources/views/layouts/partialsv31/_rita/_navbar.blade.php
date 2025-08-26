<nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
  <div class="container">
    <a href="#" class="navbar-brand">
      <img src="{{ asset('admin-lte/dist/img/tz.jpg') }}" alt="AdminLTE Logo" style="opacity: .8;max-height:65px;max-width:65px">
    </a>

    <div class="collapse navbar-collapse order-3" id="navbarCollapse">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <a href="{{ route('search.step_one.create') }}" class="nav-link {{active('search.step_one.create')}}">Home</a>
        </li>
        <li class="nav-item">
          <a href="{{ route('search.search_application.index') }}" class="nav-link {{active('search.search_application.index')}}">Search Report</a>
        </li>

      </ul>
    </div>

    <!-- Right navbar links -->
    <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
      <li class="nav-item">
        <a  href="#">
           <img src="{{ asset('admin-lte/dist/img/rita.png') }}" alt="AdminLTE Logo" style="opacity: .8;max-height:65px;max-width:65px">
        </a>
      </li>
    </ul>
  </div>
</nav>
