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
   'prefix' => 'rita/trust/t1.5-applications',
 ],
 function () {
     Route::get('/', 'T15Applications\ApplicationController@index')->name('t15application.application.index');
     Route::get('/get-data', 'T15Applications\ApplicationController@getData')->name('t15application.application.data');

});
/*******Trust Incorporation Details*******/
Route::group(
 [ 'middleware' => ['auth','role:Applicant'],
   'prefix' => 'rita/trust/t1.5-applications/returns',
 ],
 function () {
     Route::get('/step-one', 'T15Applications\Step1Controller@edit')->name('t15application.step1.edit');
     Route::post('/step-one/store', 'T15Applications\Step1Controller@store')->name('t15application.step1.store');
     Route::get('/step-one/formt15/{id}', 'T15Applications\Step1Controller@getFormT15')->name('t15application.step1.get_form_t15');
});
