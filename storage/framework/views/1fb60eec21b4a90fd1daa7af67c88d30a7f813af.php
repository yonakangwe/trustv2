
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
          <!-- Left navbar links -->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
              <a href="<?php echo e(route('landing')); ?>" class="nav-link"> Home</a>
            </li>
          </ul>
          <!-- Right navbar links -->
          <ul class="navbar-nav ml-auto">
            <!-- left navbar content displayed here. You can add your content -->
              <!-- Authentication Links -->
            <?php if(auth()->guard()->guest()): ?>
                <!-- <li><a class="nav-link" href="<?php echo e(route('login')); ?>">login</a></li>
                <li><a class="nav-link" href="<?php echo e(route('register')); ?>">register</a></li> -->
            <?php else: ?>

            <li class="nav-item dropdown">
              <a class="nav-link" data-toggle="dropdown" href="#">
                <img src="<?php echo e(asset('admin-lte/dist/img/user.png')); ?>"   style="height: 30px; width: 30px;" alt="Image" class="img-size-50 mr-3 img-circle">
                 <?php echo e(auth()->user()->name); ?>

                <span class="fas fa-caret-down"></span>
              </a>
              <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <a href="#" class="dropdown-item">
                  <!-- Message Start -->
                  <div class="media">
                    <div class="media-body">
                      <h3 class="dropdown-item-title">
                         Credentials
                        <span class="float-right text-sm text-green"><i class="fas fa-star"></i></span>
                      </h3>
                      <p class="text-sm text-muted"><i class="fas fa-key green"></i> Change my password</p>
                    </div>
                  </div>
                  <!-- Message End -->
                </a>
                <div class="dropdown-divider"></div>
                <a href="<?php echo e(route('logout')); ?>" class="dropdown-item" role="button"  onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                  <!-- Message Start -->
                  <div class="media">
                    <div class="media-body">
                      <h3 class="dropdown-item-title">
                         Logout
                        <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                       </h3>

                        <p class="text-sm text-muted"><i class="fas fa-power-off red"></i>Logout</p>

                        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                        <?php echo csrf_field(); ?>
                       </form>

                    </div>
                  </div>
                  <!-- Message End -->
                </a>
            </li>
            <?php endif; ?>

            <?php if(auth()->check() && auth()->user()->hasRole('Admin')): ?>
            <!-- <li class="nav-item">
              <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button"><i
                 class="fas fa-th-large"></i></a>
            </li> -->
            <?php endif; ?>
          </ul>
        </nav>
        <!-- /.navbar -->
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/layouts/partials/_rita/_navbar.blade.php ENDPATH**/ ?>