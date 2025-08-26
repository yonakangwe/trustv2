<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| T1,1 Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*******Consent Property Application*******/
Route::group([
   'middleware' => ['auth'],
   'prefix' => 'rita/trust/consent-property-applications',
 ],
 function () {
     Route::get('/', 'ConsentPropertyApplications\ApplicationController@index')->name('consent_property_application.application.index');
     Route::get('/get-data', 'ConsentPropertyApplications\ApplicationController@getData')->name('consent_property_application.application.data');

});


/*******Consent Property Application Details*******/
Route::group([
   'middleware' => ['auth'],
   'prefix' => 'rita/trust/consent-property-applications/acquire-property',
 ],
 function () {
     Route::get('/step-one', 'ConsentPropertyApplications\Step1Controller@edit')->name('consent_property_application.step1.edit');
     Route::post('/step-one/{ConsentPropertyApplicationID}', 'ConsentPropertyApplications\Step1Controller@update')->name('consent_property_application.step1.update');
});


/*********Payment********/
Route::group(
[ 'middleware' => ['auth','role:Applicant'],
  'prefix' => 'rita/trust/consent-property-applications/payments',
],
 function () {
    Route::get('/step-three', 'ConsentPropertyApplications\Step2Controller@index')->name('consent_property_application.step3.index');
    Route::post('/step-three/control-number', 'ConsentPropertyApplications\Step2Controller@requestControlNumber')->name('consent_property_application.step3.request_control_number');
});



/*******Declaration*******/
Route::group([
  'middleware' => ['auth'],
  'prefix' => 'rita/trust/consent-property-applications/declaration',
],
 function () {
    Route::get('/step-three', 'ConsentPropertyApplications\Step3Controller@edit')->name('consent_property_application.step3.edit');
    Route::post('/step-three', 'ConsentPropertyApplications\Step3Controller@update')->name('consent_property_application.step3.update');
});
