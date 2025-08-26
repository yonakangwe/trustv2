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
 [ 'middleware' => ['auth','role:Applicant'],
   'prefix' => 'rita/trust/t1.7-applications',
 ],
 function () {
     Route::get('/', 'T17Applications\ApplicationController@index')->name('t17application.application.index');
     Route::get('/get-data', 'T17Applications\ApplicationController@getData')->name('t17application.application.data');
});


/*******Trust Incorporation Details*******/
Route::group(
 [ 'middleware' => ['auth','role:Applicant'],
   'prefix' => 'rita/trust/t1.7-applications/change-trust',
 ],
 function () {
     Route::get('/step-one', 'T17Applications\Step1Controller@edit')->name('t17application.step1.edit');
     Route::post('/step-one/{t17ApplicationID}', 'T17Applications\Step1Controller@update')->name('t17application.step1.update');
});



/********Attachments*******/
Route::group(
 [ 'middleware' => ['auth','role:Applicant'],
   'prefix' => 'rita/trust/t1.7-applications/attachments',
 ],
 function () {
     Route::get('/step-two', 'T17Applications\Step2Controller@edit')->name('t17application.step2.edit');
     Route::post('/step-two/{t17ApplicationID}', 'T17Applications\Step2Controller@update')->name('t17application.step2.update');
     Route::get('/step-two/formt12/{id}', 'T17Applications\Step2Controller@getFormT17')->name('t17application.step2.get_form_t17');
});



/*********Payment********/
Route::group(
 [ 'middleware' => ['auth','role:Applicant'],
  'prefix' => 'rita/trust/t1.7-applications/payments',
],
 function () {
    Route::get('/step-three', 'T17Applications\Step3Controller@index')->name('t17application.step3.index');
    Route::post('/step-three/control-number', 'T17Applications\Step3Controller@requestControlNumber')->name('t17application.step3.request_control_number');
});



/*******Declaration*******/
Route::group(
[ 'middleware' => ['auth','role:Applicant'],
  'prefix' => 'rita/trust/t1.7-applications/declaration',
],
 function () {
    Route::get('/step-four', 'T17Applications\Step4Controller@edit')->name('t17application.step4.edit');
    Route::post('/step-four', 'T17Applications\Step4Controller@update')->name('t17application.step4.update');
});
