<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('index');


Auth::routes();

Route::middleware('multi-auth')->group(function () {
    Route::get('/logins', '\App\Http\Controllers\Auth\LoginController@index')->name('login.index');
    Route::get('/account', '\App\Http\Controllers\InformationOutputIntoAccount@index')->name('account.index');

    Route::group(['namespace' => 'App\Http\Controllers\Admin', 'prefix' => 'admin', 'middleware' => 'multi-auth'], function () {
        Route::group(['namespace' => 'Equipments'], function () {
            Route::get('/equipments', 'IndexController@index')->name('admin.equipments.index')->middleware('can:view equipment');
            Route::get('/equipments/create', 'CreateController@create')->name('admin.equipments.create')->middleware('can:create equipment');
            Route::post('/equipments', 'CreateController@store')->name('admin.equipments.store')->middleware('can:create equipment');
            Route::get('/equipments/{equipment}', 'ShowController@show')->name('admin.equipments.show')->middleware('can:view equipment details');
            Route::get('/equipments/{equipment}/edit', 'UpdateController@edit')->name('admin.equipments.edit')->middleware('can:edit equipment');
            Route::patch('/equipments/{equipment}', 'UpdateController@update')->name('admin.equipments.update')->middleware('can:edit equipment');
            Route::delete('/equipments/{equipment}', 'DeleteController@destroy')->name('admin.equipments.delete')->middleware('can:delete equipment');

            Route::get('/equipments/{equipment}/files/types', 'CreateController@selectTypes')->name('admin.equipments.linking')->middleware('can:edit equipment');
            Route::post('/equipments/{equipment}/files/store', 'CreateController@storeFilesWithTypes')->name('admin.equipments.linking.store')->middleware('can:edit equipment');
        });
    });

    Route::group(['namespace' => 'App\Http\Controllers\Admin', 'prefix' => 'admin', 'middleware' => 'multi-auth'], function () {
        Route::group(['namespace' => 'Requests'], function () {
            Route::get('/requests', 'IndexController@index')->name('admin.requests.index');
            Route::get('/requests/create', 'CreateController@create')->name('admin.requests.create');
            Route::post('/requests', 'CreateController@store')->name('admin.requests.store');
            Route::get('/requests/{req}', 'ShowController@show')->name('admin.requests.show');
            Route::get('/requests/{request}/edit', 'UpdateController@edit')->name('admin.requests.edit');
            Route::patch('/requests/{req}', 'UpdateController@update')->name('admin.requests.update');
            Route::delete('/requests/{req}', 'DeleteController@destroy')->name('admin.requests.delete');

            // Маршрут для поиска заявок от сотрудников
            Route::get('/requests/search', 'IndexController@search')
                ->name('admin.requests.search');
        });
    } );

    Route::group(['namespace' => 'App\Http\Controllers\Employee', 'prefix' => 'employee', 'middleware' => 'multi-auth'], function () {
        Route::group(['namespace' => 'Requests'], function () {
            Route::get('/requests/create', 'CreateController@create')->name('employee.requests.create');
            Route::post('/requests', 'CreateController@store')->name('employee.requests.store');
            Route::get('/requests/{req}', 'ShowController@show')->name('employee.requests.show');
            Route::get('/requests/{request}/edit', 'UpdateController@edit')->name('employee.requests.edit');
            Route::patch('/requests/{req}', 'UpdateController@update')->name('employee.requests.update');
            Route::delete('/requests/{req}', 'DeleteController@destroy')->name('employee.requests.delete');
        });
    });

    Route::group(['namespace' => 'App\Http\Controllers\Admin', 'prefix' => 'admin', 'middleware' => 'multi-auth'], function () {
        Route::group(['namespace' => 'Users'], function () {
            Route::get('/users', 'IndexController@index')->name('admin.users.index')->middleware('can:view users');
            Route::get('/users/{user}', 'ShowController@show')->name('admin.users.show')->middleware('can:view user details');
            Route::get('/users/{user}/edit', 'UpdateController@edit')->name('admin.users.edit')->middleware('can:edit users');
            Route::patch('/users/{user}', 'UpdateController@update')->name('admin.users.update')->middleware('can:edit users');
        });
    });

    //Редактирование ролей
    Route::group(['namespace' => 'App\Http\Controllers\Admin', 'prefix' => 'admin', 'middleware' => 'multi-auth'], function () {
        Route::group(['namespace' => 'Roles'], function () {
            Route::get('/roles', 'RoleController@index')->name('admin.roles.index');
            Route::get('/roles/{role}/edit', 'RoleController@edit')->name('admin.roles.edit');
            Route::put('/roles/{role}', 'RoleController@update')->name('admin.roles.update');
            Route::get('/ajax/roles/guardUpdate', 'RoleController@guardUpdate')->name('admin.roles.guardUpdate');
        });
    });


    // AJAX маршруты
    Route::get('/ajax/filter', [\App\Http\Controllers\Admin\Equipments\AjaxController::class, 'filterRefreshEquipment']);
    Route::get('/ajax/get-object', [\App\Http\Controllers\Admin\Equipments\AjaxController::class, 'searchObjectEquipment']);
    Route::get('/ajax/get-location', [\App\Http\Controllers\Admin\Equipments\AjaxController::class, 'searchLocationEquipment']);
    Route::get('/ajax/search-typeEquipment', [\App\Http\Controllers\Admin\Equipments\AjaxController::class, 'searchTypeEquipment']);
    Route::get('/ajax/search-manufacturers', [\App\Http\Controllers\Admin\Equipments\AjaxController::class, 'searchManufacturers']);
    Route::get('/ajax/get-models', [\App\Http\Controllers\Admin\Equipments\AjaxController::class, 'getModels']);
    Route::get('/ajax/get-status', [\App\Http\Controllers\Admin\Equipments\AjaxController::class, 'getStatusEquipment']);

});

use App\Http\Controllers\Auth\RegisterController;
Route::get('register', [RegisterController::class, 'showRegistrationForm'])
    ->middleware(['auth', 'admin'])
    ->name('register');

Route::post('register', [RegisterController::class, 'register'])
    ->middleware(['auth', 'admin']);
