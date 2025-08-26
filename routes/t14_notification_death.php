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

/*******Index*******/
Route::group(
    [
        'middleware' => ['auth', 'role:Applicant|Officer'],
        'prefix' => 'rita/trust/t4.1-notification-death',
    ],
    function () {
        Route::get('/', 'T14NotificationDeath\T14NotificationDeathController@index')->name('t14notification_death.application.index');
        Route::get('/create', 'T14NotificationDeath\T14NotificationDeathController@store')->name('t14notification_death.application.store');
        Route::get('/get-data', 'T14NotificationDeath\T14NotificationDeathController@getData')->name('t14notification_death.application.data');
    }
);

/*******NotificationDetails*******/
Route::group(
    [
        'middleware' => ['auth', 'role:Applicant'],
        'prefix' => 'rita/trust/t4.1-notification-death',
    ],
    function () {
        Route::get('/step-one/{applicationID}', 'T14NotificationDeath\Step1Controller@edit')->name('t14notification_death.step1.edit');
        Route::post('/step-one/{t14NotificationDeathID}', 'T14NotificationDeath\Step1Controller@update')->name('t14notification_death.step1.update');
    }
);

/*********Payment********/
Route::group(
    [
        'middleware' => ['auth', 'role:Applicant'],
        'prefix' => 'rita/trust/t4.1-notification-death',
    ],
    function () {
        Route::get('/step-two/{applicationID}', 'T14NotificationDeath\Step2Controller@index')->name('t14notification_death.step2.index');
        Route::post('/step-two/control-number', 'T14NotificationDeath\Step2Controller@requestControlNumber')->name('t14notification_death.step2.request_control_number');
    }
);



/*******Declaration*******/
Route::group(
    [
        'middleware' => ['auth', 'role:Applicant'],
        'prefix' => 'rita/trust/t4.1-notification-death',
    ],
    function () {
        Route::get('/step-three/{applicationID}', 'T14NotificationDeath\Step3Controller@edit')->name('t14notification_death.step3.edit');
        Route::post('/step-three/submit', 'T14NotificationDeath\Step3Controller@update')->name('t14notification_death.step3.update');
    }
);
