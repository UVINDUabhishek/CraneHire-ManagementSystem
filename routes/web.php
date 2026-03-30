<?php

Auth::routes();



Route::get('/signin', function () {
        return view('signin');
        })->middleware('guest');

//Login
Route::post('/signin', 'SecurityController@login')->name('login');

//Client Sign Up
Route::get('/clientSignup', 'SecurityController@signup')->name('clientSignup');
Route::post('/saveClient', 'ClientController@saveClient')->name('saveClient');

//After Login ('auth')
Route::group(['middleware' => 'auth', 'prefix' => ''], function () {

    //Log Out
    Route::get('/logout', 'SecurityController@logoutNow')->name('logout');

    //Status Change
    Route::post('/activateDeactivate', 'StatusController@activateDeactivate')->name('activateDeactivate');





//Main start----------------------------------------------------------------------

    //Dashboard
    Route::get('/index', 'MainDashboardController@dashboardIndex')->name('index');
    Route::get('/', 'MainDashboardController@dashboardIndex')->name('/');


    //Admin Account
    Route::get('/adminAccount', 'AdminAccountController@adminAccountFunction')->name('adminAccount');
    Route::post('/getUserInformation', 'AdminAccountController@getUserInformation')->name('getUserInformation');
    Route::post('/updateUserInformation', 'AdminAccountController@updateUserInformation')->name('updateUserInformation');
    Route::post('/changePassword', 'AdminAccountController@changePassword')->name('changePassword');


    //User Management
    Route::get('/userManagement', 'UserManagementController@userManagementFunction')->name('userManagement');
    Route::post('/saveUserByAdmin', 'UserManagementController@saveUserByAdmin')->name('saveUserByAdmin');
    Route::post('/updateUser', 'UserManagementController@updateUser')->name('updateUser');


    //Crane Management
    Route::get('/craneManagement', 'CraneManagementController@craneManagementFunction')->name('craneManagement');
    Route::post('/saveCrane', 'CraneManagementController@saveCrane')->name('saveCrane');
    Route::post('/updateCrane', 'CraneManagementController@updateCrane')->name('updateCrane');
    Route::post('/deleteCrane', 'CraneManagementController@craneDelete')->name('deleteCrane');


    //Customer
    Route::get('/customer', 'CustomerController@customerFunction')->name('customer');
    Route::post('/saveCustomer', 'CustomerController@saveCustomer')->name('saveCustomer');
    Route::post('/updateCustomer', 'CustomerController@updateCustomer')->name('updateCustomer');

    //Quotation
    Route::get('/quotation', 'QuotationController@quotationFunction')->name('quotation');
    Route::post('/saveQuotation', 'QuotationController@saveQuotation')->name('saveQuotation');
    Route::post('/updateQuotation', 'QuotationController@updateQuotation')->name('updateQuotation');
    Route::post('/deleteQuotation', 'QuotationController@quotationDelete')->name('deleteQuotation');



    //Job Card
    Route::get('/jobCard', 'JobCardController@jobCardFunction')->name('jobCard');
    Route::post('/saveJob', 'JobCardController@savejobCard')->name('saveJob');
    Route::post('/updateJob', 'JobCardController@updateJob')->name('updateJob');
    Route::post('/updateProduct', 'JobCardController@updateProduct')->name('updateProduct');
    Route::post('/completeJob', 'JobCardController@completeJob')->name('completeJob');
    




    //Maintenance
    Route::get('/maintenance', 'MaintenanceController@maintenanceFunction')->name('maintenance');
    Route::post('/saveCard', 'MaintenanceController@saveCard')->name('saveCard');
    Route::post('/updateMaintainCard', 'MaintenanceController@updateMaintainCard')->name('updateMaintainCard');
    Route::post('/completeCard', 'MaintenanceController@completeCard')->name('completeCard');
    




    //Invoice
    Route::get('/invoice', 'InvoiceController@invoiceFunction')->name('invoice');
    Route::post('/updateInvoice', 'InvoiceController@updateInvoice')->name('updateInvoice');




    //Reports
    Route::get('/incomeReport', 'IncomeReportController@incomeReportIndex')->name('incomeReport');
    Route::get('/customerReport', 'CustomerReportController@customerReportIndex')->name('customerReport');
    Route::get('/maintenanceReport', 'MaintenanceReportController@maintenanceReportIndex')->name('maintenanceReport');

    


//Main end----------------------------------------------------------------------












});

