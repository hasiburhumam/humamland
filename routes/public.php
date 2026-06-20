<?php

use Illuminate\Support\Facades\Route;

Route::group(
    [
        'namespace' => 'Frontend',
    ],
    function () {
        /* ================ root router ================ */
        Route::get('/', 'HomeController@index')->name('welcome');
        Route::get('/about-us', 'HomeController@about')->name('about_us');
        Route::get('/project/details/{id}', 'HomeController@project_details')->name('project_details');
        Route::get('/members', 'HomeController@members')->name('member');
        Route::get('/gallery', 'HomeController@gallery')->name('gallery');
        Route::get('/project', 'HomeController@project')->name('project');
        Route::get('/managing-committee', 'HomeController@specialTeam')->name('managing-committee');
        Route::get('/project-director', 'HomeController@director')->name('project-director');
        Route::get('/contact', 'HomeController@contact')->name('contact');
        Route::post('/contact-form/submit', 'HomeController@contactFormSubmit')->name('contact-form-submit');
        Route::get('/director/all/{id}', 'HomeController@directorAll')->name('director-all');
        /* ================ Contact router ================ */
    }
);
