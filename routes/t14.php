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
        'prefix' => 'rita/trust/t1.4-applications',
    ],
    function () {
        Route::get('/', 'T14Applications\ApplicationController@index')->name('t14application.application.index');
        Route::get('/get-data', 'T14Applications\ApplicationController@getData')->name('t14application.application.data');
    }
);



/*******All Trustees*******/
Route::group(
    [
        'middleware' => ['auth', 'role:Applicant'],
        'prefix' => 'rita/trust/t1.4-applications/all-trustees',
    ],
    function () {
        Route::get('/step-one', 'T14Applications\Step1Controller@index')->name('t14application.step1.index');
        Route::post('/step-one/update/{id}', 'T14Applications\Step1Controller@update')->name('t14application.step1.update');
        Route::post('/step-one/edit', 'T14Applications\Step1Controller@edit')->name('t14application.step1.edit');
        Route::post('/step-one/show', 'T14Applications\Step1Controller@show')->name('t14application.step1.show');
        Route::post('/step-one/continue', 'T14Applications\Step1Controller@continueStep2')->name('t14application.step1.continue');
        Route::get('/step-one/get-data/{id}', 'T14Applications\Step1Controller@getData')->name('t14application.step1.data');

        Route::post('/step-one/trustee/create', 'T14Applications\Step1Controller@trusteeCreate')->name('t14application.step1.trustee_create');
        Route::post('/step-one/trustee/store', 'T14Applications\Step1Controller@trusteeStore')->name('t14application.step1.trustee_store');
        Route::post('/step-one/trustee/update/{id}', 'T14Applications\Step1Controller@trusteeUpdate')->name('t14application.step1.trustee_update');
        Route::post('/step-one/trustee/edit', 'T14Applications\Step1Controller@trusteeEdit')->name('t14application.step1.trustee_edit');
        Route::post('/step-one/trustee/show', 'T14Applications\Step1Controller@trusteeShow')->name('t14application.step1.trustee_show');
        Route::post('/step-one/trustee/destroy', 'T14Applications\Step1Controller@trusteeDelete')->name('t14application.step1.trustee_delete');
    }
);

/*******Attachments*******/
Route::group(
    [
        'middleware' => ['auth', 'role:Applicant'],
        'prefix' => 'rita/trust/t4.1-applications/attachments',
    ],
    function () {
        Route::get('/step-two', 'T14Applications\Step2Controller@edit')->name('t14application.step2.edit');
        Route::post('/step-two/{trustIncorporationID}', 'T14Applications\Step2Controller@update')->name('t14application.step2.update');
        Route::get('/step-two/formt14/{id}', 'T14Applications\Step2Controller@getFormT14')->name('t14application.step2.get_form_t14');
    }
);

/*********Payment********/
Route::group(
    [
        'middleware' => ['auth', 'role:Applicant'],
        'prefix' => 'rita/trust/t1.4-applications/payments',
    ],
    function () {
        Route::get('/step-three', 'T14Applications\Step3Controller@index')->name('t14application.step3.index');
        Route::post('/step-three/control-number', 'T14Applications\Step3Controller@requestControlNumber')->name('t14application.step3.request_control_number');
    }
);



/*******Declaration*******/
Route::group(
    [
        'middleware' => ['auth', 'role:Applicant'],
        'prefix' => 'rita/trust/t1.4-applications/declaration',
    ],
    function () {
        Route::get('/step-four', 'T14Applications\Step4Controller@edit')->name('t14application.step4.edit');
        Route::post('/step-four', 'T14Applications\Step4Controller@update')->name('t14application.step4.update');
    }
);
