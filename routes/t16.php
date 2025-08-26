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
Route::group(
[  'middleware' => ['auth','role:Applicant'],
   'prefix' => 'rita/trust/t1.6-applications',
 ],
 function () {
     Route::get('/', 'T16Applications\ApplicationController@index')->name('t16application.application.index');
     Route::get('/get-data', 'T16Applications\ApplicationController@getData')->name('t16application.application.data');

});
/*******Trust Incorporation Details*******/
Route::group(
[  'middleware' => ['auth','role:Applicant'],
   'prefix' => 'rita/trust/t1.6-applications/new-postal-address',
 ],
 function () {
     Route::get('/step-one', 'T16Applications\Step1Controller@edit')->name('t16application.step1.edit');
     Route::post('/step-one/{t16ApplicationID}', 'T16Applications\Step1Controller@update')->name('t16application.step1.update');
});

/********Attachments*******/
Route::group(
[ 'middleware' => ['auth','role:Applicant'],
   'prefix' => 'rita/trust/t1.6-applications/postal-address-attachments',
 ],
 function () {
     Route::get('/step-two', 'T16Applications\Step2Controller@edit')->name('t16application.step2.edit');
     Route::post('/step-two/{t16ApplicationID}', 'T16Applications\Step2Controller@update')->name('t16application.step2.update');
     Route::get('/step-two/formt16/{id}', 'T16Applications\Step2Controller@getFormT16')->name('t16application.step2.get_form_t16');
});

/*********Payment********/
Route::group(
[ 'middleware' => ['auth','role:Applicant'],
  'prefix' => 'rita/trust/t1.6-applications/payments',
],
 function () {
    Route::get('/step-three', 'T16Applications\Step3Controller@index')->name('t16application.step3.index');
    Route::post('/step-three/control-number', 'T16Applications\Step3Controller@requestControlNumber')->name('t16application.step3.request_control_number');
});


/*******Declaration*******/
Route::group(
[ 'middleware' => ['auth','role:Applicant'],
  'prefix' => 'rita/trust/t1.6-applications/declaration',
],
 function () {
    Route::get('/step-four/declaration', 'T16Applications\Step4Controller@edit')->name('t16application.step4.edit');
    Route::post('/step-four', 'T16Applications\Step4Controller@update')->name('t16application.step4.update');
});
