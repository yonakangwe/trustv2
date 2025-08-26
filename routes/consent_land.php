<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Consent Land Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*******Consent Land Application*******/
Route::group(
  [
    'middleware' => ['auth', 'role:Applicant'],
    'prefix' => 'rita/trust/consent-land-applications',
  ],
  function () {
    Route::get('/', 'ConsentLandApplications\ApplicationController@index')->name('consent_land_application.application.index');
    Route::get('/get-data', 'ConsentLandApplications\ApplicationController@getData')->name('consent_land_application.application.data');
  }
);




/*******New Consent Land Application Details*******/
Route::group(
  [
    'middleware' => ['auth', 'role:Applicant'],
    'prefix' => 'rita/trust/consent-land-applications/acquire-land',
  ],
  function () {
    Route::get('/create', 'ConsentLandApplications\Step1Controller@create')->name('consent_land_application.create');
  }
);

/*******Edit Consent Land Application  Location Details*******/
Route::group(
  [
    'middleware' => ['auth'],
    'prefix' => 'rita/trust/consent-land-applications/location-details',
  ],
  function () {
    Route::get('/step-one/edit/{applicationID}', 'ConsentLandApplications\Step1Controller@edit')->name('consent_land_application.step1.edit');
    Route::post('/step-one/{ConsentLandApplicationID}', 'ConsentLandApplications\Step1Controller@update')->name('consent_land_application.step1.update');
  }
);

/*******Edit Consent Land Application Land Details*******/
Route::group(
  [
    'middleware' => ['auth', 'role:Applicant'],
    'prefix' => 'rita/trust/consent-land-applications/land-details',
  ],
  function () {
    Route::get('/step-two/index/{applicationID}', 'ConsentLandApplications\Step2Controller@index')->name('consent_land_application.step2.index');
    Route::post('/step-two/create', 'ConsentLandApplications\Step2Controller@create')->name('consent_land_application.step2.create');
    Route::post('/step-two/edit', 'ConsentLandApplications\Step2Controller@edit')->name('consent_land_application.step2.edit');
    Route::post('/step-two/update/{id}', 'ConsentLandApplications\Step2Controller@update')->name('consent_land_application.step2.update');
    Route::post('/step-two/store', 'ConsentLandApplications\Step2Controller@store')->name('consent_land_application.step2.store');
    Route::post('/step-two/delete', 'ConsentLandApplications\Step2Controller@delete')->name('consent_land_application.step2.delete');
    Route::get('/step-two/continue/{applicationID}', 'ConsentLandApplications\Step2Controller@continueStep3')->name('consent_land_application.step2.continue');
    Route::get('/step-two/get-data/{applicationID}', 'ConsentLandApplications\Step2Controller@getData')->name('consent_land_application.step2.data');
  }
);


/*********Payment********/
Route::group(
  [
    'middleware' => ['auth', 'role:Applicant'],
    'prefix' => 'rita/trust/consent-land-applications/payments',
  ],
  function () {
    Route::get('/step-three/{applicationID}', 'ConsentLandApplications\Step3Controller@index')->name('consent_land_application.step3.index');
    Route::post('/step-three/control-number', 'ConsentLandApplications\Step3Controller@requestControlNumber')->name('consent_land_application.step3.request_control_number');
  }
);



/*******Declaration*******/
Route::group(
  [
    'middleware' => ['auth', 'role:Applicant'],
    'prefix' => 'rita/trust/consent-land-applications/declaration',
  ],
  function () {
    Route::get('/step-four/{applicationID}', 'ConsentLandApplications\Step4Controller@edit')->name('consent_land_application.step4.edit');
    Route::post('/step-four/submit', 'ConsentLandApplications\Step4Controller@update')->name('consent_land_application.step4.update');
  }
);
