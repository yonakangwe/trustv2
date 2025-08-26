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
  [
    'middleware' => ['auth', 'role:Applicant'],
    'prefix' => 'rita/trust/t1.3-applications',
  ],
  function () {
    Route::get('/', 'T13Applications\ApplicationController@index')->name('t13application.application.index');
    Route::get('/get-data', 'T13Applications\ApplicationController@getData')->name('t13application.application.data');
  }
);


/********Attachments*******/
Route::group(
  [
    'middleware' => ['auth', 'role:Applicant'],
    'prefix' => 'rita/trust/t1.3-applications/attachments',
  ],
  function () {
    Route::get('/step-one', 'T13Applications\Step1Controller@edit')->name('t13application.step1.edit');
    Route::post('/step-one/{t13ApplicationID}', 'T13Applications\Step1Controller@update')->name('t13application.step1.update');
    Route::get('/step-one/formt12/{id}', 'T13Applications\Step1Controller@getFormT13')->name('t13application.step1.get_form_t13');
  }
);

/*********Payment********/
Route::group(
  [
    'middleware' => ['auth', 'role:Applicant'],
    'prefix' => 'rita/trust/t1.3-applications/payments',
  ],
  function () {
    Route::get('/step-two', 'T13Applications\Step2Controller@index')->name('t13application.step2.index');
    Route::post('/step-two/control-number', 'T13Applications\Step2Controller@requestControlNumber')->name('t13application.step2.request_control_number');
  }
);


/*******Declaration*******/
Route::group(
  [
    'middleware' => ['auth', 'role:Applicant'],
    'prefix' => 'rita/trust/t1.3-applications/declaration',
  ],
  function () {
    Route::get('/step-three/declaration', 'T13Applications\Step3Controller@edit')->name('t13application.step3.edit');
    Route::post('/step-three', 'T13Applications\Step3Controller@update')->name('t13application.step3.update');
  }
);
