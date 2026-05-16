<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();
Route::group(['middleware' => ['auth']], function () {
    Route::group(['middleware' => ['two_factor']], function () {
        Route::get('/', 'AppController@index')->name('siteurl');

// Bekendara Modules
Route::resource('armada', 'VehicleController');
Route::resource('pelanggan', 'CustomerController');
Route::resource('maintenance', 'MaintenanceController');

Route::group(['prefix' => 'booking', 'as' => 'booking.'], function () {
    Route::get('/', 'BookingController@index')->name('index');
    Route::get('/create', 'BookingController@create')->name('create');
    Route::post('/store', 'BookingController@store')->name('store');
    Route::get('/{id}', 'BookingController@show')->name('show');
    Route::get('/{id}/edit', 'BookingController@edit')->name('edit');
    Route::put('/{id}', 'BookingController@update')->name('update');
    Route::delete('/{id}', 'BookingController@destroy')->name('destroy');
    Route::get('/{id}/invoice', 'BookingController@invoice')->name('invoice');
    Route::post('/{id}/extend', 'BookingController@extend')->name('extend');
    Route::post('/pickup/{id}', 'BookingController@pickup')->name('pickup');
    Route::post('/return/{id}', 'BookingController@return')->name('return');
});

        // ===========================================
        // USER SETUP (existing)
        // ===========================================
        // Reports
Route::group(['prefix' => 'report', 'as' => 'report.'], function () {
    Route::get('/finance', 'ReportController@finance')->name('finance');
    Route::get('/vehicle', 'ReportController@vehicle')->name('vehicle');
    Route::get('/maintenance', 'ReportController@maintenance')->name('maintenance');
});

// Settings
Route::get('/settings', 'SettingController@index')->name('settings.index');
Route::post('/settings', 'SettingController@store')->name('settings.store');

Route::group(['prefix' => 'user-setup', 'as' => 'user-setup.'], function () {
            // PERMISSIONS
            Route::group(['prefix' => 'permission', 'as' => 'permission.', 'middleware' => 'can:permissions_view'], function () {
                Route::get('get-data', 'PermissionController@ajaxData')->name('get-data');
            });
            Route::resource('permission', 'PermissionController')->middleware('can:permissions_view');

            // ROLES
            Route::group(['prefix' => 'role', 'as' => 'role.', 'middleware' => 'can:roles_view'], function () {});
            Route::resource('role', 'RoleController')->middleware('can:roles_view');

            // USERS
            Route::group(['prefix' => 'user', 'as' => 'user.', 'middleware' => 'can:users_view'], function () {
                Route::get('get-data', 'UserController@ajaxData')->name('get-data');
            });
            Route::resource('user', 'UserController')->middleware('can:users_view');
        });

        // ===========================================
        // DEBUG / UTILITIES
        // ===========================================
        Route::group(['prefix' => 'debug', 'as' => 'debug.'], function () {
            Route::get('log-viewer', 'LogViewerController@index')->name('log-viewer.index');
        });
        Route::get('get-button-option', 'AjaxController@getButtonOption')->name('get.button-option');
    });

    // Two-Factor Routes
    Route::get('2fa', 'TwoFactorController@showTwoFactorForm');
    Route::post('2fa', 'TwoFactorController@verifyTwoFactor')->name('verifyTwoFactor');
});
