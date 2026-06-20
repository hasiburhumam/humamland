<?php

use Illuminate\Support\Facades\Route;

/* New Router */

Route::group(['namespace' => 'Admin', 'prefix' => 'api/admin/'], function () {
    Route::get('auth/check', 'LoginController@checkAuthAdmin');
    Route::get('authenticate/check', 'LoginController@checkAuthenticate');
    Route::post('login', 'LoginController@login');
    Route::post('add', 'LoginController@addAdmin');
    Route::get('all', 'LoginController@allAdmin');
    Route::get('edit/{id}', 'LoginController@show');
    Route::delete('delete/{id}', 'LoginController@destroy');
    Route::post('update/single/{id}', 'LoginController@updateAdmin');
    Route::get('general-settings', 'GeneralSettingController@index');
});

/* ============================= Authentication Router ============================= */
Route::group(['namespace' => 'Admin', 'middleware' => 'admin', 'prefix' => 'api/admin/'], function () {

    /* ======================== Dashboard Router ======================== */
    Route::get('dashboard/get/filter-status', 'DashboardController@filterStatus');
    Route::get('dashboard/feedback/report', 'DashboardController@feedbackReport');
    Route::get('dashboard/set/filter-status', 'DashboardController@setFilterStatus');
    Route::get('dashboard/income/list', 'DashboardController@incomeList');
    Route::get('dashboard/expense/list', 'DashboardController@expenseList');
    Route::get('dashboard/filter/list', 'DashboardController@filterList');
    Route::get('dashboard/report', 'DashboardController@report');
    Route::get('dashboard/projects/information', 'DashboardController@projectInformation');
    Route::get('contact/message', 'DashboardController@message');
    Route::get('purpose/details/{purpose}', 'AccountPurposeController@purposeWiseDetails');
    Route::get('purpose/details/pdf/download/{slug}', 'AccountPurposeController@purposeWisePDF');
   


    /* ================ Balance ================ */
    Route::apiResource('balances', 'BalanceController');
    Route::apiResource('account-purpose', 'AccountPurposeController');

    /* ================ Income ================ */
    Route::apiResource('credit-cashbooks', 'CreditCashbookController');
    /* ================ Debit ================ */
    Route::apiResource('debit-cashbooks', 'DebitCashbookController');
    Route::post('debit-cashbooks/{id}', 'DebitCashbookController@updateDebitCashbooks');
    // Route::post('debit-cashbooks/store', 'DebitCashbookController@storeDebitCashbooks');






    /* ======================== Web Site Manage Blog ======================== */
    Route::get('blog/active-inactive/{id}', 'BlogController@publishUnpublish');
    Route::post('blog/update/{id}', 'BlogController@update');
    Route::apiResource('blogs', 'BlogController');

    /* ======================== Web Site Manage Portfolio ======================== */
    Route::get('portfolio/active-inactive/{id}', 'PortfolioController@publishUnpublish');
    Route::post('portfolio/update/{id}', 'PortfolioController@update');
    Route::apiResource('portfolios', 'PortfolioController');


    /* ======================== Web Site Banner ======================== */
    Route::post('banners/{id}', 'BannerController@update');
    Route::apiResource('banners', 'BannerController');


    /* ======================== Documentation ======================== */
    // Route::apiResource('documentation', 'DocumentationController');


    Route::get('documentation/single-image-delete/{id}', 'DocumentationController@singleImageDelete');
    Route::get('documentation/single-document-delete/{id}', 'DocumentationController@singleDocumentDelete');


    Route::get('/documentation', 'DocumentationController@index');
    Route::post('/documentation', 'DocumentationController@store');
    Route::get('/documentation/{id}', 'DocumentationController@show');
    Route::post('/documentation/{id}', 'DocumentationController@update');
    Route::delete('/documentation/{id}', 'DocumentationController@destroy');



    /* ======================== Web Site Video Tutorials ======================== */
    Route::apiResource('video-tutorials', 'VideoController');


    /* ======================== Web Site Manage General Setting ======================== */
    
    Route::post('general-settings/basic-info/update/{id}', 'GeneralSettingController@updateGeneralInformation');
    Route::post('general-settings/file/upload/{id}', 'GeneralSettingController@fileUpload');

    /* ======================== Pages ======================== */
    Route::get('page/list', 'PageController@index');
    Route::get('page/edit/{id}', 'PageController@edit');
    Route::post('page/update/{id}', 'PageController@update');

    /* ======================== Gallery ======================== */
    Route::get('gallery/list', 'GalleryController@index');
    Route::post('gallery/store', 'GalleryController@store');
    Route::get('gallery/edit/{id}', 'GalleryController@edit');
    Route::post('gallery/update/{id}', 'GalleryController@update');


    /* ======================== Review ======================== */
    Route::get('review/list', 'ReviewController@index');
    Route::post('review/store', 'ReviewController@store');
    Route::get('review/edit/{id}', 'ReviewController@edit');
    Route::post('review/update/{id}', 'ReviewController@update');

    /* ======================== Category ======================== */
    Route::post('categories/{id}', 'CategoryController@update');
    Route::apiResource('categories', 'CategoryController');

    /* ======================== Project ======================== */
    Route::post('projects/{id}', 'ProjectController@update');
    Route::apiResource('projects', 'ProjectController');

    /* ======================== Project Director ======================== */
    Route::get('project-wise/director/{id}', 'ProjectDirectorController@projectWiseDirector');
    Route::get('project-wise/director/pdf/download/{id}', 'ProjectDirectorController@projectWiseDirectorPDF');
    Route::get('project/director/details/{id}', 'ProjectDirectorController@details');
    Route::post('project/director/payment/store', 'ProjectDirectorController@paymentStore');
    Route::post('project/director/refund/store', 'ProjectDirectorController@refundStore');
    Route::get('payment-wise/money/receipt/{id}', 'ProjectDirectorController@paymentWiseMoneyReceipt');
    Route::post('send/message/to/director', 'ProjectDirectorController@sendMessage');




    Route::post('project-directors/{id}', 'ProjectDirectorController@update');




    Route::apiResource('project-directors', 'ProjectDirectorController');

    /* ======================== Team Member ======================== */
    Route::post('team-members/{id}', 'TeamMemberController@update');
    Route::apiResource('team-members', 'TeamMemberController');


    /* ================ Logout ================ */
    Route::get('logout', 'LoginController@logout');


    /* ======================== Client ======================== */
    Route::get('client/list', 'ClientController@index');
    Route::post('client/store', 'ClientController@store');
    Route::get('client/edit/{id}', 'ClientController@edit');
    Route::post('client/update/{id}', 'ClientController@update');
    Route::get('client/status/{id}', 'ClientController@status');
    Route::get('active/client/pdf', 'ClientController@clientPDF');
});
