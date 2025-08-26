<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Certification Application Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*******Certification Application*******/
Route::group([
   'middleware' => ['auth'],
   'prefix' => 'rita/trust/certification-applications',
 ],
 function () {
     Route::get('/', 'CertificationApplications\ApplicationController@index')->name('cert_application.application.index');
     Route::get('/get-data', 'CertificationApplications\ApplicationController@getData')->name('cert_application.application.data');

});
/*******Certification Application*******/
Route::group([
   'middleware' => ['auth'],
   'prefix' => 'rita/trust/certification-applications',
 ],
 function () {
     Route::get('/step-one', 'CertificationApplications\Step1Controller@edit')->name('cert_application.step1.edit');
     Route::post('/step-one/store', 'CertificationApplications\Step1Controller@store')->name('cert_application.step1.store');
});
