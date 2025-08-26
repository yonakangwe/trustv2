<?php

// Search
Breadcrumbs::for('search.step_one.create', function ($trail) {
    $trail->push('Step1', route('search.step_one.create'));
});
Breadcrumbs::for('search.step_two.create', function ($trail) {
    $trail->parent('search.step_one.create');
    $trail->push('Step2', route('search.step_two.create'));
});

// Home
Breadcrumbs::for('landing', function ($trail) {
    $trail->push('Home', route('landing'));
});
/*
|--------------------------------------------------------------------------
| Dashboard Breadcrumbs
|--------------------------------------------------------------------------
*/
Breadcrumbs::for('admin.dashboard.index', function ($trail) {
    $trail->parent('landing');
    $trail->push('Dashboard', route('admin.dashboard.index'));
});
Breadcrumbs::for('admin.report.index', function ($trail) {
    $trail->parent('landing');
    $trail->push('Report', route('admin.report.index'));
});
/*
|--------------------------------------------------------------------------
| User Management Breadcrumbs
|--------------------------------------------------------------------------
*/
Breadcrumbs::for('admin.user.index', function ($trail) {
    $trail->parent('landing');
    $trail->push('Users', route('admin.user.index'));
});
Breadcrumbs::for('admin.user.create', function ($trail) {
    $trail->parent('admin.user.index');
    $trail->push('Add New User', route('admin.user.create'));
});
Breadcrumbs::for('admin.user.show', function ($trail,$user) {
    $trail->parent('admin.user.index');
    $trail->push("Show / ".ucfirst($user->name), route('admin.user.show',$user->id));
});
Breadcrumbs::for('admin.user.edit', function ($trail,$user) {
    $trail->parent('admin.user.index');
    $trail->push(ucfirst($user->name)." / Edit", route('admin.user.edit',$user->id));
});
Breadcrumbs::for('admin.user.edit_role', function ($trail,$user) {
    $roles = $user->getRoleNames();
    $trail->parent('admin.user.index');
    foreach($roles as $role){
        $trail->push($role, route('admin.user.edit_role',$user->id));
    }
        $trail->push("Edit", route('admin.user.edit_role',$user->id));
});

//Roles
Breadcrumbs::for('admin.role.index', function ($trail) {
    $trail->parent('landing');
    $trail->push('Roles', route('admin.role.index'));
});
Breadcrumbs::for('admin.role.create', function ($trail) {
    $trail->parent('admin.role.index');
    $trail->push('Add New Role', route('admin.role.create'));
});
Breadcrumbs::for('admin.role.show', function ($trail,$role) {
    $trail->parent('admin.role.index');
    $trail->push('Show / '.$role->name, route('admin.role.create',$role->id));
});
Breadcrumbs::for('admin.role.edit', function ($trail,$role) {
    $trail->parent('admin.role.index');
    $trail->push($role->name.' / Edit', route('admin.role.edit',$role->id));
});

//Permissions
Breadcrumbs::for('admin.permission.index', function ($trail) {
    $trail->parent('landing');
    $trail->push('Permissions', route('admin.permission.index'));
});
Breadcrumbs::for('admin.permission.create', function ($trail) {
    $trail->parent('admin.permission.index');
    $trail->push('Add New Permission', route('admin.permission.create'));
});
Breadcrumbs::for('admin.permission.show', function ($trail,$permission) {
    $trail->parent('admin.permission.index');
    $trail->push('Show / '.$permission->name, route('admin.permission.show',$permission->id));
});
Breadcrumbs::for('admin.permission.edit', function ($trail,$permission) {
    $trail->parent('admin.permission.index');
    $trail->push($permission->name.' / Edit', route('admin.permission.edit',$permission->id));
});

/*
|--------------------------------------------------------------------------
| Geographical Managements Breadcrumbs
|--------------------------------------------------------------------------
*/

//Countries
Breadcrumbs::for('admin.country.index', function ($trail) {
    $trail->parent('landing');
    $trail->push('All Countries', route('admin.country.index'));
});
//Regions
Breadcrumbs::for('admin.region.index', function ($trail) {
    $trail->parent('landing');
    $trail->push('All Regions', route('admin.region.index'));
});
//Districts
Breadcrumbs::for('admin.district.index', function ($trail) {
    $trail->parent('landing');
    $trail->push('All Districts', route('admin.district.index'));
});
//Wards
Breadcrumbs::for('admin.ward.index', function ($trail) {
    $trail->parent('landing');
    $trail->push('All Wards', route('admin.ward.index'));
});
//Villages
Breadcrumbs::for('admin.village.index', function ($trail) {
    $trail->parent('landing');
    $trail->push('All Villages', route('admin.village.index'));
});

/*
|--------------------------------------------------------------------------
| Trust Incorporations Managements Breadcrumbs
|--------------------------------------------------------------------------
*/
//Trust Incorporations
 Breadcrumbs::for('admin.trust_incorporation.index', function ($trail) {
     $trail->parent('landing');
     $trail->push('All Trust Incorporations', route('admin.trust_incorporation.index'));
 });

 /*
 |--------------------------------------------------------------------------
 | Trust1.1 Applications Managements Breadcrumbs
 |--------------------------------------------------------------------------
 */

//T1.1 Applications
Breadcrumbs::for('t11application.step1.edit', function ($trail) {
    $trail->parent('landing');
    $trail->push('Incorporation Details', route('t11application.step1.edit'));
});

Breadcrumbs::for('t11application.step2.index', function ($trail) {
    $trail->parent('landing');
    $trail->push('Trustees Particulars', route('t11application.step2.index'));
});

Breadcrumbs::for('t11application.step3.index', function ($trail) {
    $trail->parent('landing');
    $trail->push('Attachments', route('t11application.step3.index'));
});

Breadcrumbs::for('t11application.step4.edit', function ($trail) {
    $trail->parent('landing');
    $trail->push('Form T1.1 & Annexture', route('t11application.step4.edit'));
});

Breadcrumbs::for('t11application.step5.edit', function ($trail) {
    $trail->parent('landing');
    $trail->push('Declarations', route('t11application.step5.edit'));
});


Breadcrumbs::for('t11application.step6.index', function ($trail) {
    $trail->parent('landing');
    $trail->push('Payment', route('t11application.step6.index'));
});

/*
|--------------------------------------------------------------------------
| Trust1.2 Applications Managements Breadcrumbs
|--------------------------------------------------------------------------
*/

//T1.2 Applications
Breadcrumbs::for('t12application.step1.edit', function ($trail) {
    $trail->parent('landing');
    $trail->push('New Proposed title', route('t12application.step1.edit'));
});
Breadcrumbs::for('t12application.step2.edit', function ($trail) {
    $trail->parent('landing');
    $trail->push('Attachments', route('t12application.step2.edit'));
});
Breadcrumbs::for('t12application.step3.edit', function ($trail) {
    $trail->parent('landing');
    $trail->push('Payment', route('t12application.step3.edit'));
});
Breadcrumbs::for('t12application.step4.edit', function ($trail) {
    $trail->parent('landing');
    $trail->push('Declaration', route('t12application.step4.edit'));
});
