<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="#" class="brand-link">
    <img src="<?php echo e(asset('admin-lte/dist/img/rita.png')); ?>" alt="RITA" class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">RITA</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="<?php echo e(asset('admin-lte/dist/img/user.png')); ?>" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block"><?php echo e(auth()->user()->name); ?></a>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
      <!-- Add icons to the links using the .nav-icon class
            with font-awesome or any other icon font library -->
         <?php if(auth()->check() && auth()->user()->hasAnyRole('Admin|Manager|Director|Officer')): ?>
          <li class="nav-item">
            <a href="<?php echo e(route('admin.dashboard.index')); ?>" class="nav-link <?php echo e(active('admin.dashboard.index')); ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>
         <?php endif; ?>

          <?php if(auth()->check() && auth()->user()->hasRole('Admin')): ?>
          <!-- User Management -->
          <li class="nav-item has-treeview <?php echo e(active(['rita/trust/roles*', 'rita/trust/permissions*','rita/trust/users*'])?'menu-open':''); ?>">

            <a href="#" class="nav-link <?php echo e(active(['rita/trust/roles*', 'rita/trust/permissions*','rita/trust/users*'])); ?>">
              <i class="nav-icon fas fa-users orange"></i>
              <p>
              Users Settings
                <i class="right fa fa-angle-left"></i>
              </p>
            </a>

            <ul class="nav nav-treeview">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_user')): ?>
              <li class="nav-item">
                <a href="<?php echo e(route('admin.user.index')); ?>" class="nav-link  <?php echo e(active('rita/trust/users*')); ?>">
                  <i class="far fa-circle nav-icon green"></i>
                  <p>Users</p>
                </a>
              </li>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_role')): ?>
              <li class="nav-item">
                <a href="<?php echo e(route('admin.role.index')); ?>" class="nav-link <?php echo e(active('rita/trust/roles*')); ?>">
                <i class="far fa-circle nav-icon green"></i>
                  <p>Roles</p>
                </a>
              </li>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_permission')): ?>
              <li class="nav-item">
                <a href="<?php echo e(route('admin.permission.index')); ?>" class="nav-link  <?php echo e(active('rita/trust/permissions*')); ?>">
                <i class="far fa-circle nav-icon green"></i>
                  <p>Permissions</p>
                </a>
              </li>
              <?php endif; ?>

            </ul>
            </li>
          <?php endif; ?>

        <?php if(auth()->check() && auth()->user()->hasRole('Admin')): ?>
            <!-- Location Settings -->
          <li class="nav-item has-treeview <?php echo e(active(['rita/trust/countries*','rita/trust/wards*','rita/trust/regions*','rita/trust/districts*'])?'menu-open':''); ?>">

            <a href="#" class="nav-link <?php echo e(active(['rita/trust/countries*','rita/trust/wards*','rita/trust/regions*','rita/trust/districts*'])); ?>">
              <i class="nav-icon fas fa-globe red"></i>
              <p>
              Geographical Setup
                <i class="right fa fa-angle-left"></i>
              </p>
            </a>

        <ul class="nav nav-treeview">
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_country')): ?>
          <li class="nav-item">
            <a href="<?php echo e(route('admin.country.index')); ?>" class="nav-link  <?php echo e(active('rita/trust/countries*')); ?>">
              <i class="far fa-circle nav-icon green"></i>
              <p>Countries</p>
            </a>
          </li>
          <?php endif; ?>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_region')): ?>
          <li class="nav-item">
            <a href="<?php echo e(route('admin.region.index')); ?>" class="nav-link  <?php echo e(active('rita/trust/regions*')); ?>">
              <i class="far fa-circle nav-icon green"></i>
              <p>Regions</p>
            </a>
          </li>
          <?php endif; ?>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_district')): ?>
          <li class="nav-item">
            <a href="<?php echo e(route('admin.district.index')); ?>" class="nav-link <?php echo e(active('rita/trust/districts*')); ?>">
            <i class="far fa-circle nav-icon green"></i>
              <p>Districts</p>
            </a>
          </li>
          <?php endif; ?>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_ward')): ?>
          <li class="nav-item">
            <a href="<?php echo e(route('admin.ward.index')); ?>" class="nav-link  <?php echo e(active('rita/trust/wards*')); ?>">
            <i class="far fa-circle nav-icon green"></i>
              <p>Wards </p>
            </a>
          </li>
          <?php endif; ?>
        </ul>
      </li>
     <?php endif; ?>

     <?php if(auth()->check() && auth()->user()->hasAnyRole('Admin|Manager|Director|Officer')): ?>
     <!-- User Management -->
     <li class="nav-item has-treeview <?php echo e(active(['admin.trust_incorporation.index'])?'menu-open':''); ?>">

       <a href="#" class="nav-link <?php echo e(active(['admin.trust_incorporation.index'])); ?>">

         <i class="nav-icon fas fa-balance-scale yellow"></i>
         <p>
          Trust Incorporations
           <i class="right fa fa-angle-left"></i>
         </p>
       </a>

       <ul class="nav nav-treeview">

         <li class="nav-item">
           <a href="<?php echo e(route('admin.trust_incorporation.index')); ?>" class="nav-link  <?php echo e(active(['admin.trust_incorporation.index'])); ?>">
             <i class="far fa-circle nav-icon green"></i>
             <p>Registered Trusts</p>
           </a>
         </li>

       </ul>
       </li>
     <?php endif; ?>

     <?php if(auth()->check() && auth()->user()->hasRole('Applicant')): ?>
     <!-- User Management -->
     <li class="nav-item has-treeview <?php echo e(active([

       't11application.application.index','t11application.step1.edit','t11application.step2.index','t11application.step3.index',
       't12application.application.index','t12application.step1.edit','t12application.step2.edit','t12application.step3.edit','t12application.step4.edit',
       't13application.application.index','t13application.step1.edit','t13application.step2.edit',
       't16application.application.index','t16application.step1.edit','t16application.step2.edit','t16application.step3.edit','t16application.step4.edit',
       't17application.application.index','t17application.step1.edit','t17application.step2.edit','t17application.step3.edit','t17application.step4.edit',
       'consent_land_application.application.index','consent_land_application.step1.edit','consent_land_application.step2.edit','consent_land_application.step3.edit',
       'consent_property_application.application.index','consent_property_application.step1.edit','consent_property_application.step2.edit','consent_property_application.step3.edit',
       't15application.application.index','t15application.step1.edit',
       't14application.application.index','t14notification_death.application.index',
       'cert_application.application.index'

       ])?'menu-open':''); ?>">

       <a href="#" class="nav-link <?php echo e(active([

         't11application.application.index','t11application.step1.edit','t11application.step2.index','t11application.step3.index',
         't12application.application.index','t12application.step1.edit','t12application.step2.edit','t12application.step3.edit','t12application.step4.edit',
         't13application.application.index','t13application.step1.edit','t13application.step2.edit',
         't16application.application.index','t16application.step1.edit','t16application.step2.edit','t16application.step3.edit','t16application.step4.edit',
         't17application.application.index','t17application.step1.edit','t17application.step2.edit','t17application.step3.edit','t17application.step4.edit',
         'consent_land_application.application.index','consent_land_application.step1.edit','consent_land_application.step2.edit','consent_land_application.step3.edit',
         'consent_property_application.application.index','consent_property_application.step1.edit','consent_property_application.step2.edit','consent_property_application.step3.edit',
         't15application.application.index','t15application.step1.edit',
         't14application.application.index', 't14notification_death.application.index',
         'cert_application.application.index'

         ])); ?>">

         <i class="nav-icon fas fa-clone blue"></i>
         <p>
          Trust Applications
           <i class="right fa fa-angle-left"></i>
         </p>
       </a>

       <ul class="nav nav-treeview">
         <li class="nav-item">
           <a href="<?php echo e(route('t11application.application.index')); ?>" class="nav-link  <?php echo e(active(['t11application.application.index','t11application.step1.edit','t11application.step2.index'])); ?>">
             <i class="far fa-circle nav-icon green"></i>
             <p>Incorporation</p>
           </a>
         </li>

          <li class="nav-item">
            <a href="<?php echo e(route('t12application.application.index')); ?>" class="nav-link  <?php echo e(active(['t12application.application.index','t12application.step1.edit','t12application.step2.edit','t12application.step3.edit','t12application.step4.edit'])); ?>">
              <i class="far fa-circle nav-icon green"></i>
              <p>Change of name.(TI.2)</p>
            </a>
          </li>

         <li class="nav-item">
           <a href="<?php echo e(route('t13application.application.index')); ?>" class="nav-link  <?php echo e(active(['t13application.application.index','t13application.step1.edit','t13application.step2.edit'])); ?>">
             <i class="far fa-circle nav-icon green"></i>
             <p>Notif. Change of name(TI.3)</p>
           </a>
         </li>

         <li class="nav-item">
          <a href="<?php echo e(route('t14notification_death.application.index')); ?>" class="nav-link  <?php echo e(active(['t14notification_death.application.index'])); ?>">
            <i class="far fa-circle nav-icon green"></i>
            <p> Notification of Death(TI.4)</p>
          </a>
        </li>

          <li class="nav-item">
            <a href="<?php echo e(route('t14application.application.index')); ?>" class="nav-link  <?php echo e(active(['t14application.application.index'])); ?>">
              <i class="far fa-circle nav-icon green"></i>
              <p> Notif.. Change Trustees(TI.4)</p>
            </a>
          </li>

         <li class="nav-item">
           <a href="<?php echo e(route('t15application.application.index')); ?>" class="nav-link  <?php echo e(active(['t15application.application.index','t15application.step1.edit'])); ?>">
             <i class="far fa-circle nav-icon green"></i>
             <p>Return Of Trustees(TI.5)</p>
           </a>
         </li>



          <li class="nav-item">
            <a href="<?php echo e(route('t16application.application.index')); ?>" class="nav-link  <?php echo e(active(['t16application.application.index','t16application.step1.edit','t16application.step2.edit','t16application.step3.edit','t16application.step4.edit'])); ?>">
              <i class="far fa-circle nav-icon green"></i>
              <p>Change Postal Address(TI.6)</p>
            </a>
          </li>


           <li class="nav-item">
             <a href="<?php echo e(route('t17application.application.index')); ?>" class="nav-link  <?php echo e(active(['t17application.application.index','t17application.step1.edit','t17application.step2.edit','t17application.step3.edit','t17application.step4.edit'])); ?>">
               <i class="far fa-circle nav-icon green"></i>
               <p>Notif..Change Of Trust(TI.7)</p>
             </a>
           </li>

           <li class="nav-item">
             <a href="<?php echo e(route('consent_land_application.application.index')); ?>" class="nav-link  <?php echo e(active(['consent_land_application.application.index','consent_land_application.step1.edit','consent_land_application.step2.edit'])); ?>">
               <i class="far fa-circle nav-icon green"></i>
               <p>Consent Acquire Land</p>
             </a>
           </li>

           <!-- <li class="nav-item">
             <a href="<?php echo e(route('consent_property_application.application.index')); ?>" class="nav-link  <?php echo e(active(['consent_property_application.application.index','consent_property_application.step1.edit','consent_property_application.step2.edit'])); ?>">
               <i class="far fa-circle nav-icon green"></i>
               <p>Consent Acquire Property</p>
             </a>
           </li> -->



            <!--
           <li class="nav-item">
             <a href="<?php echo e(route('cert_application.application.index')); ?>" class="nav-link  <?php echo e(active('cert_application.application.index')); ?>">
               <i class="far fa-circle nav-icon green"></i>
               <p>Obtain Certified Copy</p>
             </a>
           </li> -->

       </ul>
       </li>
     <?php endif; ?>


    <?php if(auth()->check() && auth()->user()->hasAnyRole('Admin|Manager|Director|Officer')): ?>
     <!-- User Management -->
     <li class="nav-item has-treeview <?php echo e(active(['admin.t11_application_progress.index','admin.t12_application_progress.index','admin.t14_application_progress.index','admin.t16_application_progress.index','admin.t13_application_progress.index','admin.t15_application_progress.index','admin.t17_application_progress.index','admin.t14_notification_death_progress.index'])?'menu-open':''); ?>">

       <a href="#" class="nav-link <?php echo e(active(['admin.t11_application_progress.index','admin.t12_application_progress.index','admin.t14_application_progress.index','admin.t16_application_progress.index','admin.t13_application_progress.index','admin.t15_application_progress.index','admin.t17_application_progress.index','admin.t14_notification_death_progress.index'])); ?>">

         <i class="nav-icon fas fa-clone blue"></i>
         <p>
          Online Applications
           <i class="right fa fa-angle-left"></i>
         </p>
       </a>

       <ul class="nav nav-treeview">
         <li class="nav-item">
           <a href="<?php echo e(route('admin.t11_application_progress.index')); ?>" class="nav-link  <?php echo e(active(['admin.t11_application_progress.index'])); ?>">
             <i class="far fa-circle nav-icon green"></i>
             <p>TI.1 Applications</p>
           </a>
         </li>

          <li class="nav-item">
            <a href="<?php echo e(route('admin.t12_application_progress.index')); ?>" class="nav-link  <?php echo e(active(['admin.t12_application_progress.index'])); ?>">
              <i class="far fa-circle nav-icon green"></i>
              <p>TI.2 Applications</p>
            </a>
          </li>

         <li class="nav-item">
           <a href="<?php echo e(route('admin.t13_application_progress.index')); ?>" class="nav-link  <?php echo e(active(['admin.t13_application_progress.index'])); ?>">
             <i class="far fa-circle nav-icon green"></i>
             <p>TI.3 Applications</p>
           </a>
         </li>

          <li class="nav-item">
            <a href="<?php echo e(route('admin.t14_application_progress.index')); ?>" class="nav-link  <?php echo e(active('admin.t14_application_progress.index')); ?>">
              <i class="far fa-circle nav-icon green"></i>
              <p>TI.4 Applications</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?php echo e(route('admin.t14_notification_death_progress.index')); ?>" class="nav-link  <?php echo e(active('admin.t14_notification_death_progress.index')); ?>">
              <i class="far fa-circle nav-icon green"></i>
              <p>TI.4 Notif. Death</p>
            </a>
          </li>

         <li class="nav-item">
           <a href="<?php echo e(route('admin.t15_application_progress.index')); ?>" class="nav-link  <?php echo e(active(['admin.t15_application_progress.index'])); ?>">
             <i class="far fa-circle nav-icon green"></i>
             <p>TI.5 Applications</p>
           </a>
         </li>

          <li class="nav-item">
            <a href="<?php echo e(route('admin.t16_application_progress.index')); ?>" class="nav-link  <?php echo e(active(['admin.t16_application_progress.index'])); ?>">
              <i class="far fa-circle nav-icon green"></i>
              <p>TI.6 Applications</p>
            </a>
          </li>


           <li class="nav-item">
             <a href="<?php echo e(route('admin.t17_application_progress.index')); ?>" class="nav-link  <?php echo e(active(['admin.t17_application_progress.index'])); ?>">
               <i class="far fa-circle nav-icon green"></i>
               <p>TI.7 Applications</p>
             </a>
           </li>

       </ul>
       </li>
     <?php endif; ?>

     <?php if(auth()->check() && auth()->user()->hasAnyRole('Admin|Manager|Director|Officer')): ?>
     <!-- Other Services Management -->
     <li class="nav-item has-treeview <?php echo e(active(['admin.search_application_progress.index','admin.consent_land_application_progress.index'])); ?>">

       <a href="#" class="nav-link <?php echo e(active(['admin.search_application_progress.index','admin.consent_land_application_progress.index'])); ?>">

         <i class="nav-icon fas fa-balance-scale brown"></i>
         <p>
          Other Services
           <i class="right fa fa-angle-left"></i>
         </p>
       </a>

       <ul class="nav nav-treeview">

         <li class="nav-item">
           <a href="<?php echo e(route('admin.search_application_progress.index')); ?>" class="nav-link <?php echo e(active('admin.search_application_progress.index')); ?>">
             <i class="far fa-circle nav-icon green"></i>
             <p>Search</p>
           </a>
         </li>
         <li class="nav-item">
           <a href="<?php echo e(route('admin.consent_land_application_progress.index')); ?>" class="nav-link  <?php echo e(active('admin.consent_land_application_progress.index')); ?>">
             <i class="far fa-circle nav-icon green"></i>
             <p>Acquire Land</p>
           </a>
         </li>

     </ul>
     </li>
   <?php endif; ?>


     <?php if(auth()->check() && auth()->user()->hasAnyRole('Admin|Manager|Director|Officer')): ?>
     <!-- User Management -->
     <!-- <li class="nav-item has-treeview <?php echo e(active(['admin.report.index'])?'menu-open':''); ?>">

       <a href="#" class="nav-link <?php echo e(active(['admin.report.index'])); ?>">

         <i class="nav-icon fas fa-clone gray"></i>
         <p>
          Reports
           <i class="right fa fa-angle-left"></i>
         </p>
       </a>

       <ul class="nav nav-treeview">

         <li class="nav-item">
           <a href="<?php echo e(route('admin.report.index')); ?>" class="nav-link  <?php echo e(active(['admin.report.index'])); ?>">
             <i class="far fa-circle nav-icon green"></i>
             <p>Trust Reports</p>
           </a>
         </li>

       </ul>
       </li> -->
   <?php endif; ?>

     <!-- <?php if(auth()->check() && auth()->user()->hasAnyRole('Admin|Manager|Director|Officer')): ?>
     <li class="nav-item has-treeview <?php echo e(active([''])?'menu-open':''); ?>">

       <a href="#" class="nav-link <?php echo e(active([''])); ?>">
         <i class="nav-icon fab fa-bitcoin pink"></i>
         <p>
          Income Management
           <i class="right fa fa-angle-left"></i>
         </p>
       </a>
       <ul class="nav nav-treeview">

           <li class="nav-item">
             <a href="#" class="nav-link  <?php echo e(active([''])); ?>">
               <i class="far fa-circle nav-icon green"></i>
               <p>Trust Income</p>
             </a>
           </li>

        </ul>
       </li>
     <?php endif; ?> -->

     <?php if(auth()->check() && auth()->user()->hasAnyRole('Admin|Manager|Director|Officer')): ?>

     <li class="nav-item has-treeview <?php echo e(active(['admin.certificate.index'])?'menu-open':''); ?>">

         <a href="#" class="nav-link <?php echo e(active(['admin.certificate.index'])); ?>">

           <i class="nav-icon fab fa-bitcoin pink"></i>
           <p>
            Certificates
             <i class="right fa fa-angle-left"></i>
           </p>
         </a>

         <ul class="nav nav-treeview">

           <li class="nav-item">
             <a href="<?php echo e(route('admin.certificate.index')); ?>" class="nav-link  <?php echo e(active(['admin.certificate.index'])); ?>">
               <i class="far fa-circle nav-icon green"></i>
               <p>Trust Certificates</p>
             </a>
           </li>
           <li class="nav-item">
             <a href="<?php echo e(route('admin.report.index')); ?>" class="nav-link  <?php echo e(active(['admin.report.index'])); ?>">
               <i class="far fa-circle nav-icon green"></i>
               <p>Trust Reports</p>
             </a>
           </li>

         </ul>
      </li>


      <li class="nav-item has-treeview <?php echo e(active(['admin.report.index'])?'menu-open':''); ?>">

          <a href="#" class="nav-link <?php echo e(active(['admin.report.index'])); ?>">

            <i class="nav-icon fas fa-registered red pink"></i>
            <p>
             Reports
              <i class="right fa fa-angle-left"></i>
            </p>
          </a>

          <ul class="nav nav-treeview">

            <li class="nav-item">
              <a href="<?php echo e(route('admin.report.index')); ?>" class="nav-link  <?php echo e(active(['admin.report.index'])); ?>">
                <i class="far fa-circle nav-icon green"></i>
                <p>Trust Reports</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="<?php echo e(route('admin.trust_returns_import.create')); ?>" class="nav-link  <?php echo e(active(['admin.trust_returns_import.create'])); ?>">
                <i class="nav-icon fas fa-registered red pink"></i>
                <p>Import Trust Returns</p>
              </a>
           </li>

          </ul>
       </li>
     <?php endif; ?>

       <li class="nav-item">
        <a href="<?php echo e(route('show_reset_password_form')); ?>" class="nav-link <?php echo e(active(['show_reset_password_form'])); ?>">
          <i class="fas fa-key green t nav-icon"></i>
          <p>Change Password</p>
        </a>
      </li>

     <li class="nav-item">
       <a href="<?php echo e(route('logout')); ?>" class='nav-link'  onclick="event.preventDefault(); document.getElementById('logout-form-left-navbar').submit();">
         <i class="fas fa-power-off t nav-icon"></i>
         <p>Logout</p>
       </a>
       <form id="logout-form-left-navbar" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
       <?php echo csrf_field(); ?>
      </form>
     </li>

      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/layouts/partials/_rita/_leftsidebar.blade.php ENDPATH**/ ?>