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
/*
|--------------------------------------------------------------------------
| Trust Report Management Routes
|--------------------------------------------------------------------------
*/



/*
|--------------------------------------------------------------------------
| Data Management Routes
|--------------------------------------------------------------------------
*/

Route::group([
     'middleware' => ['auth'],
     'prefix' => 'rita/trust/certificate-logs/back-office',
], function () {
     Route::get('/', 'Admin\CertificateLogsController@index')
          ->name('admin.certificate_log.index');

     Route::get('/create', 'Admin\CertificateLogsController@create')
          ->name('admin.certificate_log.create');

     Route::get('/show/{certificateLog}', 'Admin\CertificateLogsController@show')
          ->name('admin.certificate_log.show');

     Route::get('/{certificateLog}/edit', 'Admin\CertificateLogsController@edit')
          ->name('admin.certificate_log.edit');

     Route::post('/', 'Admin\CertificateLogsController@store')
          ->name('admin.certificate_log.store');

     Route::put('certificate_log/{certificateLog}', 'Admin\CertificateLogsController@update')
          ->name('admin.certificate_log.update');

     Route::delete('/certificate_log/{certificateLog}', 'Admin\CertificateLogsController@destroy')
          ->name('admin.certificate_log.destroy');
});

Route::group([
     'middleware' => ['auth'],
     'prefix' => 'rita/trust/search-category/back-office',
], function () {
     Route::get('/', 'Admin\SearchCategoriesController@index')
          ->name('admin.search_category.index');

     Route::get('/create', 'Admin\SearchCategoriesController@create')
          ->name('admin.search_category.create');

     Route::get('/show/{searchCategory}', 'Admin\SearchCategoriesController@show')
          ->name('admin.search_category.show');

     Route::get('/{searchCategory}/edit', 'Admin\SearchCategoriesController@edit')
          ->name('admin.search_category.edit');

     Route::post('/', 'Admin\SearchCategoriesController@store')
          ->name('admin.search_category.store');

     Route::put('search_category/{searchCategory}', 'Admin\SearchCategoriesController@update')
          ->name('admin.search_category.update');

     Route::delete('/search_category/{searchCategory}', 'Admin\SearchCategoriesController@destroy')
          ->name('admin.search_category.destroy');
});

/*
|--------------------------------------------------------------------------
| User Management Routes
|--------------------------------------------------------------------------
*/
Route::group(
     [
          'middleware' => ['auth', 'role:Admin'],
          'prefix' => 'rita/trust/users',
     ],
     function () {

          Route::get('/', 'Admin\UsersController@index')
               ->name('admin.user.index');

          Route::get('/administration-user', 'Admin\UsersController@administrationUserView')
               ->name('admin.user.administration_user_view');

          Route::get('/applicant-user', 'Admin\UsersController@applicantUserView')
               ->name('admin.user.applicant_user_view');

          Route::get('/deleted-user', 'Admin\UsersController@deletedUsers')
               ->name('admin.user.deleted_user_view');

          Route::get('/create', 'Admin\UsersController@create')
               ->name('admin.user.create');

          Route::get('/show/{user}', 'Admin\UsersController@show')
               ->name('admin.user.show')
               ->where('id', '[0-9]+');

          Route::get('/{user}/edit', 'Admin\UsersController@edit')
               ->name('admin.user.edit');

          Route::get('/{user}/edit_role', 'Admin\UsersController@edit_role')
               ->name('admin.user.edit_role');

          Route::post('/', 'Admin\UsersController@store')
               ->name('admin.user.store');

          Route::post('/user_update/user', 'Admin\UsersController@update')
               ->name('admin.user.update');

          Route::post('/user_roles/role', 'Admin\UsersController@update_role')
               ->name('admin.user.update_role');

          Route::post('/user/{user}', 'Admin\UsersController@destroy')
               ->name('admin.user.destroy');


          Route::post('/user/activate-deleted/{id}', 'Admin\UsersController@activateUser')
               ->name('admin.user.activate_user')
               ->where('id', '[0-9]+');

          Route::get('/administration-user-data', 'Admin\UsersController@getAdministrationUserData')
               ->name('admin.user.administration_user_data');

          Route::get('/applicant-user-data', 'Admin\UsersController@getApplicantUserData')
               ->name('admin.user.applicant_user_data');

          Route::get('/deleted-user-data', 'Admin\UsersController@getDeletedUserData')
               ->name('admin.user.deleted_user_data');
     }
);

Route::group(
     [
          'middleware' => ['auth', 'role:Admin'],
          'prefix' => 'rita/trust/roles',
     ],
     function () {

          Route::get('/', 'Admin\RolesController@index')
               ->name('admin.role.index');

          Route::get('/create', 'Admin\RolesController@create')
               ->name('admin.role.create');

          Route::get('/show/{role}', 'Admin\RolesController@show')
               ->name('admin.role.show');

          Route::get('/{role}/edit', 'Admin\RolesController@edit')
               ->name('admin.role.edit');

          Route::post('/', 'Admin\RolesController@store')
               ->name('admin.role.store');

          Route::put('role/{role}', 'Admin\RolesController@update')
               ->name('admin.role.update');

          Route::post('/role/{role}', 'Admin\RolesController@destroy')
               ->name('admin.role.destroy');

          Route::get('/roles', 'Admin\RolesController@getData')
               ->name('admin.role.data');
     }
);

Route::group(
     [
          'middleware' => ['auth', 'role:Admin'],
          'prefix' => 'rita/trust/permissions',
     ],
     function () {

          Route::get('/', 'Admin\PermissionsController@index')
               ->name('admin.permission.index');

          Route::get('/create', 'Admin\PermissionsController@create')
               ->name('admin.permission.create');

          Route::get('/show/{permission}', 'Admin\PermissionsController@show')
               ->name('admin.permission.show');

          Route::get('/{permission}/edit', 'Admin\PermissionsController@edit')
               ->name('admin.permission.edit');

          Route::post('/', 'Admin\PermissionsController@store')
               ->name('admin.permission.store');

          Route::put('permission/{permission}', 'Admin\PermissionsController@update')
               ->name('admin.permission.update');

          Route::post('/permission/{permission}', 'Admin\PermissionsController@destroy')
               ->name('admin.permission.destroy');

          Route::get('/permissions', 'Admin\PermissionsController@getData')
               ->name('admin.permission.data');
     }
);

/*
|--------------------------------------------------------------------------
| Geographical Management Routes
|--------------------------------------------------------------------------
*/
Route::group(
     [
          'middleware' => ['auth', 'role:Admin|Applicant'],
          'prefix' => 'rita/trust/countries',
     ],
     function () {

          Route::get('/', 'Location\CountriesController@index')
               ->name('admin.country.index');

          Route::get('/create', 'Location\CountriesController@create')
               ->name('admin.country.create');

          Route::get('/show/{country}', 'Location\CountriesController@show')
               ->name('admin.country.show')
               ->where('id', '[0-9]+');

          Route::get('/{country}/edit', 'Location\CountriesController@edit')
               ->name('admin.country.edit')
               ->where('id', '[0-9]+');

          Route::post('/', 'Location\CountriesController@store')
               ->name('admin.country.store');

          Route::put('country/{country}', 'Location\CountriesController@update')
               ->name('admin.country.update')
               ->where('id', '[0-9]+');

          Route::post('/country/{country}', 'Location\CountriesController@destroy')
               ->name('admin.country.destroy')
               ->where('id', '[0-9]+');

          Route::get('/countries', 'Location\CountriesController@getData')
               ->name('admin.country.data');
     }
);

Route::group(
     [
          'middleware' => ['auth', 'role:Admin|Applicant'],
          'prefix' => 'rita/trust/regions',
     ],
     function () {

          Route::get('/', 'Location\RegionsController@index')
               ->name('admin.region.index');

          Route::get('/create', 'Location\RegionsController@create')
               ->name('admin.region.create');

          Route::get('/show/{region}', 'Location\RegionsController@show')
               ->name('admin.region.show')
               ->where('id', '[0-9]+');

          Route::get('/{region}/edit', 'Location\RegionsController@edit')
               ->name('admin.region.edit')
               ->where('id', '[0-9]+');

          Route::post('/', 'Location\RegionsController@store')
               ->name('admin.region.store');

          Route::put('region/{region}', 'Location\RegionsController@update')
               ->name('admin.region.update')
               ->where('id', '[0-9]+');

          Route::post('/region/{region}', 'Location\RegionsController@destroy')
               ->name('admin.region.destroy')
               ->where('id', '[0-9]+');

          Route::get('/regions', 'Location\RegionsController@getData')
               ->name('admin.region.data');
     }
);

Route::group(
     [
          'middleware' => ['auth', 'role:Admin|Applicant'],
          'prefix' => 'rita/trust/districts',
     ],
     function () {

          Route::get('/', 'Location\DistrictsController@index')
               ->name('admin.district.index');

          Route::get('/create', 'Location\DistrictsController@create')
               ->name('admin.district.create');

          Route::get('/show/{district}', 'Location\DistrictsController@show')
               ->name('admin.district.show')
               ->where('id', '[0-9]+');

          Route::get('/{district}/edit', 'Location\DistrictsController@edit')
               ->name('admin.district.edit')
               ->where('id', '[0-9]+');

          Route::post('/', 'Location\DistrictsController@store')
               ->name('admin.district.store');

          Route::post('/pp-partial', 'Location\DistrictsController@getDistrictsView')
               ->name('admin.district.partial.index');

          Route::put('district/{district}', 'Location\DistrictsController@update')
               ->name('admin.district.update')
               ->where('id', '[0-9]+');

          Route::post('/district/{district}', 'Location\DistrictsController@destroy')
               ->name('admin.district.destroy')
               ->where('id', '[0-9]+');

          Route::get('/districts', 'Location\DistrictsController@getData')
               ->name('admin.district.data');
     }
);


Route::group(
     [
          'middleware' => ['auth', 'role:Admin|Applicant'],
          'prefix' => 'rita/trust/wards',
     ],
     function () {

          Route::get('/', 'Location\WardsController@index')
               ->name('admin.ward.index');

          Route::get('/create', 'Location\WardsController@create')
               ->name('admin.ward.create');

          Route::get('/show/{ward}', 'Location\WardsController@show')
               ->name('admin.ward.show')
               ->where('id', '[0-9]+');

          Route::get('/{ward}/edit', 'Location\WardsController@edit')
               ->name('admin.ward.edit')
               ->where('id', '[0-9]+');

          Route::post('/partial', 'Location\WardsController@getWardsView')
               ->name('admin.ward.partial.index');

          Route::post('/', 'Location\WardsController@store')
               ->name('admin.ward.store');

          Route::put('ward/{ward}', 'Location\WardsController@update')
               ->name('admin.ward.update')
               ->where('id', '[0-9]+');

          Route::post('/ward/{ward}', 'Location\WardsController@destroy')
               ->name('admin.ward.destroy')
               ->where('id', '[0-9]+');

          Route::get('/wards', 'Location\WardsController@getData')
               ->name('admin.ward.data');
     }
);


##################################-Trust Incorporations-######################################
Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/trust-incorporations/back-office',
     ],
     function () {

          Route::get('/', 'Admin\TrustIncorporationsController@index')
               ->name('admin.trust_incorporation.index');

          Route::get('/get-data', 'Admin\TrustIncorporationsController@getData')
               ->name('admin.trust_incorporation.data');

          Route::get('/show/{id}', 'Admin\TrustIncorporationsController@show')
               ->name('admin.trust_incorporation.show');

          Route::post('/show/trust-info', 'Admin\TrustIncorporationsController@getTrustDetails')
               ->name('admin.trust_incorporation.info');

          Route::post('/show/trustees-info', 'Admin\TrustIncorporationsController@getTrusteesDetails')
               ->name('admin.trust_incorporation.trustees_info');

          Route::post('/show/address-info', 'Admin\TrustIncorporationsController@getAddressDetails')
               ->name('admin.trust_incorporation.address_info');

          Route::post('/show/titles-info', 'Admin\TrustIncorporationsController@getTitlesDetails')
               ->name('admin.trust_incorporation.titles_info');


          Route::post('/show/t11-info', 'Admin\TrustIncorporationsController@getT11Details')
               ->name('admin.trust_incorporation.t11_info');
          Route::post('/show/t11-data', 'Admin\TrustIncorporationsController@getT11DataDetails')
               ->name('admin.trust_incorporation.t11_data');

          Route::post('/show/t12-info', 'Admin\TrustIncorporationsController@getT12Details')
               ->name('admin.trust_incorporation.t12_info');
          Route::post('/show/t12-data', 'Admin\TrustIncorporationsController@getT12DataDetails')
               ->name('admin.trust_incorporation.t12_data');


          Route::post('/show/t3-info', 'Admin\TrustIncorporationsController@getT13Details')
               ->name('admin.trust_incorporation.t13_info');

          Route::post('/show/t14-info', 'Admin\TrustIncorporationsController@getT14Details')
               ->name('admin.trust_incorporation.t14_info');
          Route::post('/show/t14-data', 'Admin\TrustIncorporationsController@getT14DataDetails')
               ->name('admin.trust_incorporation.t14_data');


          Route::post('/show/t15-info', 'Admin\TrustIncorporationsController@getT15Details')
               ->name('admin.trust_incorporation.t15_info');
          Route::post('/show/t15-data', 'Admin\TrustIncorporationsController@getT15DataDetails')
               ->name('admin.trust_incorporation.t15_data');


          Route::post('/show/t16-info', 'Admin\TrustIncorporationsController@getT16Details')
               ->name('admin.trust_incorporation.t16_info');
          Route::post('/show/t16-data', 'Admin\TrustIncorporationsController@getT16DataDetails')
               ->name('admin.trust_incorporation.t16_data');


          Route::post('/show/t17-info', 'Admin\TrustIncorporationsController@getT17Details')
               ->name('admin.trust_incorporation.t17_info');
          Route::post('/show/t17-data', 'Admin\TrustIncorporationsController@getT17DataDetails')
               ->name('admin.trust_incorporation.t17_data');

          Route::post('/show/consent-land-info', 'Admin\TrustIncorporationsController@getConsentLandDetails')
               ->name('admin.trust_incorporation.consent_land_info');
          Route::post('/show/consent-land-data', 'Admin\TrustIncorporationsController@getConsentLandDataDetails')
               ->name('admin.trust_incorporation.consent_land_data');
     }
);


##################################-T11-######################################
Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.1-applications-progress/back-office',
     ],
     function () {

          Route::get('/', 'Admin\T11Applications\T11ApplicationProgressController@index')
               ->name('admin.t11_application_progress.index');

          Route::get('/pending-applications', 'Admin\T11Applications\T11ApplicationProgressController@getPendingApplicationView')
               ->name('admin.t11_application_progress.pending.index');

          Route::get('/pending-application-data', 'Admin\T11Applications\T11ApplicationProgressController@getPendingApplicationData')
               ->name('admin.t11_application_progress.pending.data');

          Route::get('/onprogress-applications', 'Admin\T11Applications\T11ApplicationProgressController@getOnProgressApplicationView')
               ->name('admin.t11_application_progress.onprogress.index');

          Route::get('/onprogress-application-data', 'Admin\T11Applications\T11ApplicationProgressController@getOnProgressApplicationData')
               ->name('admin.t11_application_progress.onprogress.data');

          Route::get('/completed-applications', 'Admin\T11Applications\T11ApplicationProgressController@getCompletedApplicationView')
               ->name('admin.t11_application_progress.completed.index');

          Route::get('/completed-application-data', 'Admin\T11Applications\T11ApplicationProgressController@getCompletedApplicationData')
               ->name('admin.t11_application_progress.completed.data');
     }
);


Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.1-applications-details/back-office',
     ],
     function () {

          Route::post('/', 'Admin\T11Applications\T11ApplicationDetailsController@index')
               ->name('admin.t11_application_detail.index');

          Route::post('/incorporations', 'Admin\T11Applications\T11ApplicationDetailsController@getIncorporationDetailsView')
               ->name('admin.t11_application_detail.incorporation.index');

          Route::post('/attachments', 'Admin\T11Applications\T11ApplicationDetailsController@getAttachmentsView')
               ->name('admin.t11_application_detail.attachment.index');

          Route::get('/attachment-data/{trustIncorporationID}', 'Admin\T11Applications\T11ApplicationDetailsController@getAttachmentsData')
               ->name('admin.t11_application_detail.attachment.data');

          Route::post('/trustees', 'Admin\T11Applications\T11ApplicationDetailsController@getTrusteesView')
               ->name('admin.t11_application_detail.trustee.index');

          Route::get('/trustee-application-data/{trustIncorporationID}', 'Admin\T11Applications\T11ApplicationDetailsController@getTrusteesData')
               ->name('admin.t11_application_detail.trustee.data');

          Route::get('/active-trustee-application-data/{trustIncorporationID}', 'Admin\T11Applications\T11ApplicationDetailsController@getActiveTrusteesData')
               ->name('admin.t11_application_detail_active.trustee.data');
     }
);

Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.1-applications-actions/back-office',
     ],
     function () {

          Route::post('/', 'Admin\T11Applications\T11ApplicationActionsController@approve')
               ->name('admin.t11_application_action.approve');

          Route::post('/send-view', 'Admin\T11Applications\T11ApplicationActionsController@getSendView')
               ->name('admin.t11_application_action.send_view');

          Route::post('/send', 'Admin\T11Applications\T11ApplicationActionsController@send')
               ->name('admin.t11_application_action.send');

          Route::post('/view-users', 'Admin\T11Applications\T11ApplicationActionsController@getUserView')
               ->name('admin.t11_application_action.view_user');
     }
);




Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.1-applications-returns/back-office',
     ],
     function () {


          Route::post('/get-trust-returns-view', 'Admin\T11Applications\T11ApplicationReturnsController@getTrustReturnsView')
               ->name('admin.t11_application_return.get_returns_view');

          Route::post('/send', 'Admin\T11Applications\T11ApplicationReturnsController@updateReturns')
               ->name('admin.t11_application_return.update');
     }
);



###################################### -T12- ######################################
Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.2-applications-progress/back-office',
     ],
     function () {

          Route::get('/', 'Admin\T12Applications\T12ApplicationProgressController@index')
               ->name('admin.t12_application_progress.index');

          Route::get('/pending-applications', 'Admin\T12Applications\T12ApplicationProgressController@getPendingApplicationView')
               ->name('admin.t12_application_progress.pending.index');

          Route::get('/pending-application-data', 'Admin\T12Applications\T12ApplicationProgressController@getPendingApplicationData')
               ->name('admin.t12_application_progress.pending.data');

          Route::get('/onprogress-applications', 'Admin\T12Applications\T12ApplicationProgressController@getOnProgressApplicationView')
               ->name('admin.t12_application_progress.onprogress.index');

          Route::get('/onprogress-application-data', 'Admin\T12Applications\T12ApplicationProgressController@getOnProgressApplicationData')
               ->name('admin.t12_application_progress.onprogress.data');

          Route::get('/completed-applications', 'Admin\T12Applications\T12ApplicationProgressController@getCompletedApplicationView')
               ->name('admin.t12_application_progress.completed.index');

          Route::get('/completed-application-data', 'Admin\T12Applications\T12ApplicationProgressController@getCompletedApplicationData')
               ->name('admin.t12_application_progress.completed.data');
     }
);


Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.2-applications-details/back-office',
     ],
     function () {

          Route::post('/', 'Admin\T12Applications\T12ApplicationDetailsController@index')
               ->name('admin.t12_application_detail.index');

          Route::post('/incorporations', 'Admin\T12Applications\T12ApplicationDetailsController@getApplicationDetailsView')
               ->name('admin.t12_application_detail.application.index');
     }
);

Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.2-applications-actions/back-office',
     ],
     function () {

          Route::post('/', 'Admin\T12Applications\T12ApplicationActionsController@approve')
               ->name('admin.t12_application_action.approve');

          Route::post('/send-view', 'Admin\T12Applications\T12ApplicationActionsController@getSendView')
               ->name('admin.t12_application_action.send_view');

          Route::post('/send', 'Admin\T12Applications\T12ApplicationActionsController@send')
               ->name('admin.t12_application_action.send');
     }
);

###################################### -T17- ######################################
Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.7-applications-progress/back-office',
     ],
     function () {

          Route::get('/', 'Admin\T17Applications\T17ApplicationProgressController@index')
               ->name('admin.t17_application_progress.index');

          Route::get('/pending-applications', 'Admin\T17Applications\T17ApplicationProgressController@getPendingApplicationView')
               ->name('admin.t17_application_progress.pending.index');

          Route::get('/pending-application-data', 'Admin\T17Applications\T17ApplicationProgressController@getPendingApplicationData')
               ->name('admin.t17_application_progress.pending.data');

          Route::get('/onprogress-applications', 'Admin\T17Applications\T17ApplicationProgressController@getOnProgressApplicationView')
               ->name('admin.t17_application_progress.onprogress.index');

          Route::get('/onprogress-application-data', 'Admin\T17Applications\T17ApplicationProgressController@getOnProgressApplicationData')
               ->name('admin.t17_application_progress.onprogress.data');

          Route::get('/completed-applications', 'Admin\T17Applications\T17ApplicationProgressController@getCompletedApplicationView')
               ->name('admin.t17_application_progress.completed.index');

          Route::get('/completed-application-data', 'Admin\T17Applications\T17ApplicationProgressController@getCompletedApplicationData')
               ->name('admin.t17_application_progress.completed.data');


          Route::get('/response-letter/{id}', 'Admin\T17Applications\T17ApplicationActionsController@generateResponseLetter')
               ->name('admin.t17_application_progress.response_letter');
     }
);


Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.7-applications-details/back-office',
     ],
     function () {

          Route::post('/', 'Admin\T17Applications\T17ApplicationDetailsController@index')
               ->name('admin.t17_application_detail.index');

          Route::post('/incorporations', 'Admin\T17Applications\T17ApplicationDetailsController@getApplicationDetailsView')
               ->name('admin.t17_application_detail.application.index');
     }
);

Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.7-applications-actions/back-office',
     ],
     function () {

          Route::post('/', 'Admin\T17Applications\T17ApplicationActionsController@approve')
               ->name('admin.t17_application_action.approve');

          Route::post('/send-view', 'Admin\T17Applications\T17ApplicationActionsController@getSendView')
               ->name('admin.t17_application_action.send_view');

          Route::post('/send', 'Admin\T17Applications\T17ApplicationActionsController@send')
               ->name('admin.t17_application_action.send');
     }
);



###################################### -T16- ######################################
Route::group(
     [

          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.6-applications-progress/back-office',
     ],
     function () {

          Route::get('/', 'Admin\T16Applications\T16ApplicationProgressController@index')
               ->name('admin.t16_application_progress.index');

          Route::get('/pending-applications', 'Admin\T16Applications\T16ApplicationProgressController@getPendingApplicationView')
               ->name('admin.t16_application_progress.pending.index');

          Route::get('/pending-application-data', 'Admin\T16Applications\T16ApplicationProgressController@getPendingApplicationData')
               ->name('admin.t16_application_progress.pending.data');

          Route::get('/onprogress-applications', 'Admin\T16Applications\T16ApplicationProgressController@getOnProgressApplicationView')
               ->name('admin.t16_application_progress.onprogress.index');

          Route::get('/onprogress-application-data', 'Admin\T16Applications\T16ApplicationProgressController@getOnProgressApplicationData')
               ->name('admin.t16_application_progress.onprogress.data');

          Route::get('/completed-applications', 'Admin\T16Applications\T16ApplicationProgressController@getCompletedApplicationView')
               ->name('admin.t16_application_progress.completed.index');

          Route::get('/completed-application-data', 'Admin\T16Applications\T16ApplicationProgressController@getCompletedApplicationData')
               ->name('admin.t16_application_progress.completed.data');
     }
);


Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.6-applications-details/back-office',
     ],
     function () {

          Route::post('/', 'Admin\T16Applications\T16ApplicationDetailsController@index')
               ->name('admin.t16_application_detail.index');

          Route::post('/incorporations', 'Admin\T16Applications\T16ApplicationDetailsController@getApplicationDetailsView')
               ->name('admin.t16_application_detail.application.index');
     }
);

Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.6-applications-actions/back-office',
     ],
     function () {

          Route::post('/', 'Admin\T16Applications\T16ApplicationActionsController@approve')
               ->name('admin.t16_application_action.approve');

          Route::post('/send-view', 'Admin\T16Applications\T16ApplicationActionsController@getSendView')
               ->name('admin.t16_application_action.send_view');

          Route::post('/send', 'Admin\T16Applications\T16ApplicationActionsController@send')
               ->name('admin.t16_application_action.send');
     }
);



###################################### -T13- ######################################
Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.3-applications-progress/back-office',
     ],
     function () {

          Route::get('/', 'Admin\T13Applications\T13ApplicationProgressController@index')
               ->name('admin.t13_application_progress.index');

          Route::get('/pending-applications', 'Admin\T13Applications\T13ApplicationProgressController@getPendingApplicationView')
               ->name('admin.t13_application_progress.pending.index');

          Route::get('/pending-application-data', 'Admin\T13Applications\T13ApplicationProgressController@getPendingApplicationData')
               ->name('admin.t13_application_progress.pending.data');
     }
);


Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.3-applications-details/back-office',
     ],
     function () {

          Route::post('/', 'Admin\T13Applications\T13ApplicationDetailsController@index')
               ->name('admin.t13_application_detail.index');

          Route::post('/incorporations', 'Admin\T13Applications\T13ApplicationDetailsController@getApplicationDetailsView')
               ->name('admin.t13_application_detail.application.index');
     }
);



###################################### -T15- ######################################
Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.5-applications-progress/back-office',
     ],
     function () {

          Route::get('/', 'Admin\T15Applications\T15ApplicationProgressController@index')
               ->name('admin.t15_application_progress.index');

          Route::get('/all-applications', 'Admin\T15Applications\T15ApplicationProgressController@getAllApplicationView')
               ->name('admin.t15_application_progress.all.index');

          Route::get('/pending-applications', 'Admin\T15Applications\T15ApplicationProgressController@getPendingApplicationView')
               ->name('admin.t15_application_progress.pending.index');

          Route::get('/completed-applications', 'Admin\T15Applications\T15ApplicationProgressController@getCompletedApplicationView')
               ->name('admin.t15_application_progress.completed.index');

          Route::get('/all-application-data', 'Admin\T15Applications\T15ApplicationProgressController@getAllApplicationData')
               ->name('admin.t15_application_progress.all.data');

          Route::get('/pending-application-data', 'Admin\T15Applications\T15ApplicationProgressController@getPendingApplicationData')
               ->name('admin.t15_application_progress.pending.data');

          Route::get('/completed-application-data', 'Admin\T15Applications\T15ApplicationProgressController@getCompletedApplicationData')
               ->name('admin.t15_application_progress.completed.data');
     }
);


Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.5-applications-details/back-office',
     ],
     function () {

          Route::post('/', 'Admin\T15Applications\T15ApplicationDetailsController@index')
               ->name('admin.t15_application_detail.index');

          Route::post('/incorporations', 'Admin\T15Applications\T15ApplicationDetailsController@getApplicationDetailsView')
               ->name('admin.t15_application_detail.application.index');
     }
);

##################################### -T14- ######################################
Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.4-applications-progress/back-office',
     ],
     function () {

          Route::get('/', 'Admin\T14Applications\T14ApplicationProgressController@index')
               ->name('admin.t14_application_progress.index');

          Route::get('/pending-applications', 'Admin\T14Applications\T14ApplicationProgressController@getPendingApplicationView')
               ->name('admin.t14_application_progress.pending.index');

          Route::get('/pending-application-data', 'Admin\T14Applications\T14ApplicationProgressController@getPendingApplicationData')
               ->name('admin.t14_application_progress.pending.data');

          Route::get('/onprogress-applications', 'Admin\T14Applications\T14ApplicationProgressController@getOnProgressApplicationView')
               ->name('admin.t14_application_progress.onprogress.index');

          Route::get('/onprogress-application-data', 'Admin\T14Applications\T14ApplicationProgressController@getOnProgressApplicationData')
               ->name('admin.t14_application_progress.onprogress.data');

          Route::get('/completed-applications', 'Admin\T14Applications\T14ApplicationProgressController@getCompletedApplicationView')
               ->name('admin.t14_application_progress.completed.index');

          Route::get('/completed-application-data', 'Admin\T14Applications\T14ApplicationProgressController@getCompletedApplicationData')
               ->name('admin.t14_application_progress.completed.data');
     }
);


Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t1.4-applications-details/back-office',
     ],
     function () {

          Route::post('/', 'Admin\T14Applications\T14ApplicationDetailsController@index')
               ->name('admin.t14_application_detail.index');

          Route::post('/incorporations', 'Admin\T14Applications\T14ApplicationDetailsController@getApplicationDetailsView')
               ->name('admin.t14_application_detail.application.index');
     }
);

Route::group(
     [
          'prefix' => 'rita/trust/t1.4-applications-actions/back-office',
     ],
     function () {

          Route::post('/', 'Admin\T14Applications\T14ApplicationActionsController@approve')
               ->name('admin.t14_application_action.approve');

          Route::post('/send-view', 'Admin\T14Applications\T14ApplicationActionsController@getSendView')
               ->name('admin.t14_application_action.send_view');

          Route::post('/send', 'Admin\T14Applications\T14ApplicationActionsController@send')
               ->name('admin.t14_application_action.send');
     }
);


##################################### -Consent Land Applications- ######################################
Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/consent-land-applications-progress/back-office',
     ],
     function () {

          Route::get('/', 'Admin\ConsentLandApplications\ConsentLandApplicationProgressController@index')
               ->name('admin.consent_land_application_progress.index');

          Route::get('/pending-applications', 'Admin\ConsentLandApplications\ConsentLandApplicationProgressController@getPendingApplicationView')
               ->name('admin.consent_land_application_progress.pending.index');

          Route::get('/pending-application-data', 'Admin\ConsentLandApplications\ConsentLandApplicationProgressController@getPendingApplicationData')
               ->name('admin.consent_land_application_progress.pending.data');

          Route::get('/onprogress-applications', 'Admin\ConsentLandApplications\ConsentLandApplicationProgressController@getOnProgressApplicationView')
               ->name('admin.consent_land_application_progress.onprogress.index');

          Route::get('/onprogress-application-data', 'Admin\ConsentLandApplications\ConsentLandApplicationProgressController@getOnProgressApplicationData')
               ->name('admin.consent_land_application_progress.onprogress.data');

          Route::get('/completed-applications', 'Admin\ConsentLandApplications\ConsentLandApplicationProgressController@getCompletedApplicationView')
               ->name('admin.consent_land_application_progress.completed.index');

          Route::get('/completed-application-data', 'Admin\ConsentLandApplications\ConsentLandApplicationProgressController@getCompletedApplicationData')
               ->name('admin.consent_land_application_progress.completed.data');
     }
);


Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/consent-land-applications-details/back-office',
     ],
     function () {

          Route::post('/', 'Admin\ConsentLandApplications\ConsentLandApplicationDetailsController@index')
               ->name('admin.consent_land_application_detail.index');

          Route::post('/incorporations', 'Admin\ConsentLandApplications\ConsentLandApplicationDetailsController@getApplicationDetailsView')
               ->name('admin.consent_land_application_detail.application.index');
     }
);

Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/consent-land-applications-actions/back-office',
     ],
     function () {

          Route::post('/', 'Admin\ConsentLandApplications\ConsentLandApplicationActionsController@approve')
               ->name('admin.consent_land_application_action.approve');

          Route::post('/send-view', 'Admin\ConsentLandApplications\ConsentLandApplicationActionsController@getSendView')
               ->name('admin.consent_land_application_action.send_view');

          Route::post('/send', 'Admin\ConsentLandApplications\ConsentLandApplicationActionsController@send')
               ->name('admin.consent_land_application_action.send');

          Route::post('/view-users', 'Admin\ConsentLandApplications\ConsentLandApplicationActionsController@getUserView')
               ->name('admin.consent_land_application_action.view_user');
     }
);





##################################### -TI4 Notification of Death- ######################################
Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t14-notification-death-progress/back-office',
     ],
     function () {

          Route::get('/', 'Admin\T14NotificationDeath\T14NotificationDeathProgressController@index')
               ->name('admin.t14_notification_death_progress.index');

          Route::get('/pending-applications', 'Admin\T14NotificationDeath\T14NotificationDeathProgressController@getPendingApplicationView')
               ->name('admin.t14_notification_death_progress.pending.index');

          Route::get('/pending-application-data', 'Admin\T14NotificationDeath\T14NotificationDeathProgressController@getPendingApplicationData')
               ->name('admin.t14_notification_death_progress.pending.data');

          Route::get('/onprogress-applications', 'Admin\T14NotificationDeath\T14NotificationDeathProgressController@getOnProgressApplicationView')
               ->name('admin.t14_notification_death_progress.onprogress.index');

          Route::get('/onprogress-application-data', 'Admin\T14NotificationDeath\T14NotificationDeathProgressController@getOnProgressApplicationData')
               ->name('admin.t14_notification_death_progress.onprogress.data');

          Route::get('/completed-applications', 'Admin\T14NotificationDeath\T14NotificationDeathProgressController@getCompletedApplicationView')
               ->name('admin.t14_notification_death_progress.completed.index');

          Route::get('/completed-application-data', 'Admin\T14NotificationDeath\T14NotificationDeathProgressController@getCompletedApplicationData')
               ->name('admin.t14_notification_death_progress.completed.data');
     }
);


Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t14-notification-death-details/back-office',
     ],
     function () {

          Route::post('/', 'Admin\T14NotificationDeath\T14NotificationDeathDetailsController@index')
               ->name('admin.t14_notification_death_detail.index');

          Route::post('/incorporations', 'Admin\T14NotificationDeath\T14NotificationDeathDetailsController@getApplicationDetailsView')
               ->name('admin.t14_notification_death_detail.application.index');
     }
);

Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/t14-notification-death-actions/back-office',
     ],
     function () {

          Route::post('/', 'Admin\T14NotificationDeath\T14NotificationDeathActionsController@approve')
               ->name('admin.t14_notification_death_action.approve');

          Route::post('/send-view', 'Admin\T14NotificationDeath\T14NotificationDeathActionsController@getSendView')
               ->name('admin.t14_notification_death_action.send_view');

          Route::post('/send', 'Admin\T14NotificationDeath\T14NotificationDeathActionsController@send')
               ->name('admin.t14_notification_death_action.send');

          Route::post('/view-users', 'Admin\T14NotificationDeath\T14NotificationDeathActionsController@getUserView')
               ->name('admin.t14_notification_death_action.view_user');
     }
);







##################################### -search trustee records- ######################################
Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/search-applications-progress/back-office',
     ],
     function () {

          Route::get('/', 'Admin\SearchApplications\SearchApplicationProgressController@index')
               ->name('admin.search_application_progress.index');

          Route::get('/pending-applications', 'Admin\SearchApplications\SearchApplicationProgressController@getPendingApplicationView')
               ->name('admin.search_application_progress.pending.index');

          Route::get('/pending-application-data', 'Admin\SearchApplications\SearchApplicationProgressController@getPendingApplicationData')
               ->name('admin.search_application_progress.pending.data');

          Route::get('/onprogress-applications', 'Admin\SearchApplications\SearchApplicationProgressController@getOnProgressApplicationView')
               ->name('admin.search_application_progress.onprogress.index');

          Route::get('/onprogress-application-data', 'Admin\SearchApplications\SearchApplicationProgressController@getOnProgressApplicationData')
               ->name('admin.search_application_progress.onprogress.data');

          Route::get('/completed-applications', 'Admin\SearchApplications\SearchApplicationProgressController@getCompletedApplicationView')
               ->name('admin.search_application_progress.completed.index');

          Route::get('/completed-application-data', 'Admin\SearchApplications\SearchApplicationProgressController@getCompletedApplicationData')
               ->name('admin.search_application_progress.completed.data');
     }
);


Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/search-applications-details/back-office',
     ],
     function () {

          Route::post('/', 'Admin\SearchApplications\SearchApplicationDetailsController@index')
               ->name('admin.search_application_detail.index');

          Route::post('/incorporations', 'Admin\SearchApplications\SearchApplicationDetailsController@getApplicationDetailsView')
               ->name('admin.search_application_detail.search.index');
     }
);

Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/search-applications-actions/back-office',
     ],
     function () {

          Route::post('/', 'Admin\SearchApplications\SearchApplicationActionsController@approve')
               ->name('admin.search_application_action.approve');

          Route::post('/send-view', 'Admin\SearchApplications\SearchApplicationActionsController@getSendView')
               ->name('admin.search_application_action.send_view');

          Route::post('/report-feedback-view', 'Admin\SearchApplications\SearchApplicationActionsController@getSearchReportFeedbackView')
               ->name('admin.search_application_action.feedback_view');

          Route::post('/send', 'Admin\SearchApplications\SearchApplicationActionsController@send')
               ->name('admin.search_application_action.send');

          Route::post('/generate-search-report', 'Admin\SearchApplications\SearchApplicationActionsController@generateSearchReport')
               ->name('admin.search_application_action.generate_search_report');
     }
);

/*
 |--------------------------------------------------------------------------
 | Certificate Management Routes
 |--------------------------------------------------------------------------
 */
Route::group(
     [
          'middleware' => ['auth'],
          'prefix' => 'rita/trust/trust-certificates',
     ],
     function () {

          Route::get('/', 'Admin\TrustCertificatesController@index')
               ->name('admin.certificate.index');

          Route::get('/get-search-view', 'Admin\TrustCertificatesController@getCertificateSearchView')
               ->name('admin.certificate.search_view');

          Route::get('/get-all-certificates', 'Admin\TrustCertificatesController@getAllCertificateView')
               ->name('admin.certificate.all_search_certificate');

          Route::get('/get-data', 'Admin\TrustCertificatesController@getData')
               ->name('admin.certificate.get_data');

          Route::post('/get-view', 'Admin\TrustCertificatesController@getCertificateView')
               ->name('admin.certificate_view.index');

          Route::post('/print-certificate', 'Admin\TrustCertificatesController@printCertificate')
               ->name('admin.certificate_view.print');
     }
);


/*
 |--------------------------------------------------------------------------
 | Reports Routes
 |--------------------------------------------------------------------------
 */
Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/trust-reports',
     ],
     function () { 

          Route::get('/', 'Admin\ReportsController@index')
               ->name('admin.report.index');

          Route::post('/report', 'Admin\ReportsController@getTrustRegistrationReport')
               ->name('admin.report.trust_registration_download');

          Route::get('/registration', 'Admin\ReportsController@getTrustRegistrationFormView')
               ->name('admin.report.trust_registration_view');

          Route::get('/payments', 'Admin\ReportsController@getTrustPaymentsFormView')
               ->name('admin.report.trust_payment_view');

          Route::post('/payments-report', 'Admin\ReportsController@getTrustApplicationPaymentReport')
               ->name('admin.report.trust_payment_report');

        Route::get('/application/applied', 'Admin\ReportsController@getTrustApplicationFormView')
               ->name('admin.report.trust_application_view');
         
          Route::post('/application/applied/report', 'Admin\ReportsController@getTrustApplicationDownload')
               ->name('admin.report.trust_application_download');



     }
);

/*
 |--------------------------------------------------------------------------
 | Response Letter Routes
 |--------------------------------------------------------------------------
 */

Route::group(
     [
          'middleware' => ['auth'],
          'prefix' => 'rita/trust/response-letters',
     ],
     function () {

          Route::post('/', 'Admin\ResponseLetterController@requestResponseLetter')
               ->name('admin.response_letter.request_response_letter');
     }
);


/*
 |--------------------------------------------------------------------------
 | Comment Routes
 |--------------------------------------------------------------------------
 */

Route::group(
     [
          'middleware' => ['auth', 'role:Manager|Officer|Director'],
          'prefix' => 'rita/trust/comments',
     ],
     function () {

          Route::post('/', 'Admin\CommentsController@comment')
               ->name('admin.application.comment');
     }
);
