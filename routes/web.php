<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();

Route::redirect('/', '/login');

Auth::routes(['verify' => false]);

Route::get('register/captcha','Auth\RegisterController@refreshCaptcha')->name('register.captcha');

Route::group([ 'prefix' => 'rita/trust/landing'], function () {
     Route::get('/', 'LandingController@index')->name('landing');
});

Route::group([ 'prefix' => 'rita/trust/change-password'], function () {
     Route::get('/', 'Admin\UsersAccountController@showResetPasswordForm')->name('show_reset_password_form');
     Route::post('/reset', 'Admin\UsersAccountController@resetPassword')->name('reset_password');
});

Route::group(
   [   'middleware' => ['auth'],
       'prefix' => 'rita/nin',
   ], function () {

      Route::post('/startsession', 'Admin\NinController@StartSession')
            ->name('admin.nin.startsession');

      Route::post('/submitquestion', 'Admin\NinController@SubmitQuestion')
            ->name('admin.nin.submitquestion');
});



Route::group(
   [   'middleware' => ['auth'],
       'prefix' => 'rita/trust-dashboards',
   ], function () {

       Route::get('/dashboards', 'Admin\DashboardController@index')
            ->name('admin.dashboard.index');

      Route::get('/system', 'Admin\DashboardController@dashboardSystemView')
            ->name('admin.dashboard.system_view');

       Route::get('/get-inactive-users','Admin\DashboardController@getInactiveUsers')
           ->name('admin.dashboard.get_inactive_users');

       Route::get('/get-active-users','Admin\DashboardController@getActiveUsers')
           ->name('admin.dashboard.get_active_users');

       Route::get('/get-admin','Admin\DashboardController@getAdmin')
           ->name('admin.dashboard.get_admin');

       Route::get('/get-users','Admin\DashboardController@getUsers')
           ->name('admin.dashboard.get_users');
});


Route::group(
   [   'middleware' => ['auth'],
       'prefix' => 'rita/trust-application-dashboards',
   ], function () {

       Route::get('/', 'Admin\TrustApplicationDashboardsController@index')
            ->name('admin.trust_application_dashboard.index');

       Route::get('/get-trust-applications','Admin\TrustApplicationDashboardsController@getTrustApplications')
           ->name('admin.trust_application_dashboard.get_trust_application');

       Route::get('/get-t12-applications','Admin\TrustApplicationDashboardsController@getT12Applications')
           ->name('admin.trust_application_dashboard.get_t12_application');

       Route::get('/get-t13-applications','Admin\TrustApplicationDashboardsController@getT13Applications')
           ->name('admin.trust_application_dashboard.get_t13_application');

       Route::get('/get-t15-applications','Admin\TrustApplicationDashboardsController@getT15Applications')
           ->name('admin.trust_application_dashboard.get_t15_application');

       Route::get('/get-t16-applications','Admin\TrustApplicationDashboardsController@getT16Applications')
           ->name('admin.trust_application_dashboard.get_t16_application');

       Route::get('/get-search-applications','Admin\TrustApplicationDashboardsController@getSearchApplications')
           ->name('admin.trust_application_dashboard.search_application');

       Route::get('/get-consent-property','Admin\TrustApplicationDashboardsController@getConsentApplications')
           ->name('admin.trust_application_dashboard.consent_property');

       Route::get('/get-certification-applications','Admin\TrustApplicationDashboardsController@getCertificationApplications')
           ->name('admin.trust_application_dashboard.certification');
});


Route::group(
   [   'middleware' => ['auth'],
       'prefix' => 'rita/t11-application-dashboards',
   ], function () {

       Route::get('/', 'Admin\T11ApplicationsDashboardController@index')
            ->name('admin.t11_dashboard.index');

       Route::get('/get-chart-t11','Admin\T11ApplicationsDashboardController@getT11ApplicationsPerMonChart')
           ->name('admin.t11_dashboard.chart');

       Route::get('/get-chart-t12','Admin\T11ApplicationsDashboardController@getT12ApplicationsPerMonChart')
           ->name('admin.t12_dashboard.chart');

       Route::get('/get-chart-t13','Admin\T11ApplicationsDashboardController@getT13ApplicationsPerMonChart')
           ->name('admin.t13_dashboard.chart');

       Route::get('/get-chart-t14','Admin\T11ApplicationsDashboardController@getT14ApplicationsPerMonChart')
           ->name('admin.t14_dashboard.chart');

       Route::get('/get-chart-t16','Admin\T11ApplicationsDashboardController@getT16ApplicationsPerMonChart')
           ->name('admin.t16_dashboard.chart');

       Route::get('/get-chart-t17','Admin\T11ApplicationsDashboardController@getT17ApplicationsPerMonChart')
           ->name('admin.t17_dashboard.chart');


});

Route::group(
   [   'middleware' => ['auth'],
       'prefix' => 'rita/trust-report-dashboards',
   ], function () {

      Route::get('/', 'Admin\TrustReportDashboardController@index')
            ->name('admin.trust_report_dashboard.index');

      Route::post('/get-all-trust', 'Admin\TrustReportDashboardController@getAllTrustRegistration')
            ->name('admin.trust_report_dashboard.get_all_trust');
});


Route::group(
   [   'middleware' => ['auth'],
       'prefix' => 'rita/trust-reports',
   ], function () {

       Route::get('/reports', 'Admin\ReportsController@index')
            ->name('admin.report.index');

       Route::get('/get-data','Admin\ReportsController@getData')
           ->name('admin.report.data');
});



Route::group(
   [   'middleware' => ['auth'],
       'prefix' => 'rita/trust-returns-import',
   ], function () {

       Route::get('', 'Admin\ImportTrustReturnsController@create')
            ->name('admin.trust_returns_import.create');

       Route::post('/import','Admin\ImportTrustReturnsController@importReturns')
           ->name('admin.trust_returns_import.store');

           Route::get('/download','Admin\ImportTrustReturnsController@Download')
           ->name('admin.trust_returns_import.download');
});
