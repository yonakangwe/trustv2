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
   'middleware' =>['auth','role:Applicant'],
   'prefix' => 'rita/trust/t1.2-applications',
 ],
 function () {
     Route::get('/', 'T12Applications\ApplicationController@index')->name('t12application.application.index');
     Route::get('/get-data', 'T12Applications\ApplicationController@getData')->name('t12application.application.data');

});


/*******Trust Incorporation Details*******/
Route::group([
   'middleware' =>['auth','role:Applicant'],
   'prefix' => 'rita/trust/t1.2-applications/new-proposed_title',
 ],
 function () {
     Route::get('/step-one', 'T12Applications\Step1Controller@edit')->name('t12application.step1.edit');
     Route::post('/step-one/{t12ApplicationID}', 'T12Applications\Step1Controller@update')->name('t12application.step1.update');
});



/********Attachments*******/
Route::group([
   'prefix' => 'rita/trust/t1.2-applications/attachments',
 ],
 function () {
     Route::get('/step-two', 'T12Applications\Step2Controller@edit')->name('t12application.step2.edit');
     Route::post('/step-two/{t12ApplicationID}', 'T12Applications\Step2Controller@update')->name('t12application.step2.update');
     Route::get('/step-two/formt12/{id}', 'T12Applications\Step2Controller@getFormT12')->name('t12application.step2.get_form_t12');
});



/*********Payment********/
Route::group([
  'middleware' =>['auth','role:Applicant'],
  'prefix' => 'rita/trust/t1.2-applications/payments',
],
function () {
   Route::get('/step-three', 'T12Applications\Step3Controller@index')->name('t12application.step3.index');
   Route::post('/step-three/control-number', 'T12Applications\Step3Controller@requestControlNumber')->name('t12application.step3.request_control_number');
});


/*******Declaration*******/
Route::group([
  'middleware' =>['auth','role:Applicant'],
  'prefix' => 'rita/trust/t1.2-applications/declaration',
],
 function () {
    Route::get('/step-four', 'T12Applications\Step4Controller@edit')->name('t12application.step4.edit');
    Route::post('/step-four', 'T12Applications\Step4Controller@update')->name('t12application.step4.update');
});
