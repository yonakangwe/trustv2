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

/*******Trust Application*******/
Route::group([
   'middleware' => ['auth','role:Applicant'],
   'prefix' => 'rita/trust/t1.1-applications',
 ],
 function () {
     Route::get('/', 'T11Applications\ApplicationController@index')->name('t11application.application.index');
     Route::get('/get-data', 'T11Applications\ApplicationController@getData')->name('t11application.application.data');

});


/*******Trust Incorporation Details*******/
Route::group([
   'middleware' => ['auth','role:Applicant'],
   'prefix' => 'rita/trust/t1.1-applications/incorporation-details',
 ],
 function () {
     Route::get('/step-one', 'T11Applications\Step1Controller@edit')->name('t11application.step1.edit');
     Route::post('/step-one/{trustIncorporationID}', 'T11Applications\Step1Controller@update')->name('t11application.step1.update');
});


/*******Trustees*******/
Route::group([
  'middleware' => ['auth','role:Applicant'],
  'prefix' => 'rita/trust/t1.1-applications/trustees',
],
 function () {
     Route::get('/step-two', 'T11Applications\Step2Controller@index')->name('t11application.step2.index');
     Route::post('/step-two/create', 'T11Applications\Step2Controller@create')->name('t11application.step2.create');
     Route::post('/step-two/store', 'T11Applications\Step2Controller@store')->name('t11application.step2.store');
     Route::post('/step-two/update/{id}', 'T11Applications\Step2Controller@update')->name('t11application.step2.update');
     Route::post('/step-two/edit', 'T11Applications\Step2Controller@edit')->name('t11application.step2.edit');
     Route::post('/step-two/show', 'T11Applications\Step2Controller@show')->name('t11application.step2.show');
     Route::post('/step-two/delete', 'T11Applications\Step2Controller@delete')->name('t11application.step2.delete');
     Route::post('/step-two/continue', 'T11Applications\Step2Controller@continueStep3')->name('t11application.step2.continue');
     Route::get('/step-two/get-data/{id}', 'T11Applications\Step2Controller@getData')->name('t11application.step2.data');
});


/*******Attachments*******/
Route::group([
  'middleware' => ['auth','role:Applicant'],
  'prefix' => 'rita/trust/t1.1-applications/attachments',
],
 function () {
     Route::get('/step-three', 'T11Applications\Step3Controller@index')->name('t11application.step3.index');
     Route::post('/step-three/create', 'T11Applications\Step3Controller@create')->name('t11application.step3.create');
     Route::post('/step-three/store', 'T11Applications\Step3Controller@store')->name('t11application.step3.store');
     Route::post('/step-three/update/{id}', 'T11Applications\Step3Controller@update')->name('t11application.step3.update');
     Route::post('/step-three/edit', 'T11Applications\Step3Controller@edit')->name('t11application.step3.edit');
     Route::post('/step-three/show', 'T11Applications\Step3Controller@show')->name('t11application.step3.show');
     Route::post('/step-three/continue', 'T11Applications\Step3Controller@continueStep4')->name('t11application.step3.continue');
     Route::post('/step-three/delete', 'T11Applications\Step3Controller@destroy')->name('t11application.step3.delete');
     Route::get('/step-three/get-data/{id}', 'T11Applications\Step3Controller@getData')->name('t11application.step3.data');
});


/*******Attachments*******/
Route::group([
  'middleware' => ['auth','role:Applicant'],
  'prefix' => 'rita/trust/t1.1-applications/attachments',
],
 function () {
    Route::get('/step-four', 'T11Applications\Step4Controller@edit')->name('t11application.step4.edit');
    Route::post('/step-four/{trustIncorporationID}', 'T11Applications\Step4Controller@update')->name('t11application.step4.update');
    Route::get('/step-four/formt11/{id}', 'T11Applications\Step4Controller@getFormT11')->name('t11application.step4.get_form_t11');
    Route::get('/step-four/annexture/{id}', 'T11Applications\Step4Controller@getAnnexture')->name('t11application.step4.get_annexture');
});


/*******Declaration*******/
Route::group([
  'middleware' => ['auth','role:Applicant'],
  'prefix' => 'rita/trust/t1.1-applications/declaration',
],
 function () {
    Route::get('/step-five', 'T11Applications\Step5Controller@edit')->name('t11application.step5.edit');
    Route::post('/step-five', 'T11Applications\Step5Controller@update')->name('t11application.step5.update');
});


/*******Payment*******/
Route::group([
  'middleware' => ['auth','role:Applicant'],
  'prefix' => 'rita/trust/t1.1-applications/payments',
],
 function () {
    Route::get('/step-six', 'T11Applications\Step6Controller@index')->name('t11application.step6.index');
    Route::post('/step-six/request-control-number', 'T11Applications\Step6Controller@requestControlNumber')->name('t11application.step6.request_control_number');
});
