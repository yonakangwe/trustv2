<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Search Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::group([
   'prefix' => 'rita_/trustv1-1/search-records-of-trustees',
 ],
 function () {
  Route::get('/step-one','TrustSearchApplications\StepOneController@create')->name('search.step_one.create');
  Route::post('/step-one','TrustSearchApplications\StepOneController@store')->name('search.step_one.store');

});

Route::group([
   'prefix' => 'rita_/trustv2-2/search-records-of-trustees',
 ],
 function () {
  Route::get('/step-two','TrustSearchApplications\StepTwoController@create')->name('search.step_two.create');
  Route::post('/step-two','TrustSearchApplications\StepTwoController@store')->name('search.step_two.store');

});

Route::group([
   'prefix' => 'rita_/trustv2-2/search-records-of-trustees',
 ],
 function () {
  Route::get('/index','TrustSearchApplications\SearchApplicationsController@index')->name('search.search_application.index');
  Route::post('/get-result-view','TrustSearchApplications\SearchApplicationsController@getSearchResults')->name('search.search_application.result');
  Route::post('/get-search-report','TrustSearchApplications\SearchApplicationsController@getSearchReport')->name('search.search_application.report');
  Route::get('/step-three/{applicationID}','TrustSearchApplications\SearchApplicationsController@index2')->name('search.step_three.index');
});
