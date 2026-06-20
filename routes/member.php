<?php

use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'Member', 'prefix' => 'api/member/'], function () {
    Route::get('auth/check', 'LoginController@checkAuthMember');
    Route::get('authenticate/check', 'LoginController@checkAuthenticate');
    Route::post('login', 'LoginController@login');
    Route::post('register', 'RegisterController@register');
    Route::get('general-settings', 'GeneralSettingController@index');
});

Route::group(['namespace' => 'Member', 'middleware' => 'member', 'prefix' => 'api/member/'], function () {
/* ======================== Dashboard Router ======================== */
Route::get('logout', 'LoginController@logout');
Route::get('dashboard/projects/information', 'DashboardController@projectInformation');
Route::get('dashboard/projects/cost', 'DashboardController@projectCost');
Route::get('dashboard/projects/details/{id}', 'DashboardController@projectDetails');

});
