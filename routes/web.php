<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BiblePlaceController;
use App\Http\Controllers\BibleStoryCategoryController;
use App\Http\Controllers\BibleStoryGroupController;
use App\Http\Controllers\BibleStoryController;

Route::get('/', [App\Http\Controllers\AdminController::class, 'login_check'])->name('admin.login_check');

Route::get('/api', [App\Http\Controllers\Api\ApiController::class, 'check']);

Route::get('auth/login', function () {
    return view('auth.login');
});

Route::get('/page-not-found', function () {
    return view('admin.prayer.error');
});

Route::get('/webform', function () {
    return view('webform');
});

Route::group(['prefix' => 'admin'], function () {

    Route::group(['middleware' => 'admin.guest'], function () {
        Route::view('/login', 'admin.login')->name('admin.login');
        Route::post('/login', [App\Http\Controllers\AdminController::class, 'authenticate'])->name('admin.auth');
    });

    Route::group(['middleware' => 'admin.auth'], function () {
        Route::any('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin/dashboard');

        // Accounts list
        Route::any('/superadmin', [App\Http\Controllers\AdminController::class, 'superadmin'])->name('superadmin');
        Route::get('/admin_add_sub_admin', [App\Http\Controllers\AdminController::class, 'add']);
        Route::post('/admin_insert', [App\Http\Controllers\AdminController::class, 'insert']);
        Route::any('/edit_admin/{id}', [App\Http\Controllers\AdminController::class, 'edit']);
        Route::any('/edit_admin_list/{id}', [App\Http\Controllers\AdminController::class, 'editlist']);
        Route::post('/user_status_update', [App\Http\Controllers\AdminController::class, 'active']);
        Route::post('/delete_admin/{id}', [App\Http\Controllers\AdminController::class, 'delete']);
        Route::get('/logActivity', 'App\Http\Controllers\HomeController@logActivity');
        Route::post('/activitydelete', [App\Http\Controllers\AdminController::class, 'activitydelete']);
        Route::post('/manage/{id}', [App\Http\Controllers\AdminController::class, 'manage']);

        // Profile update
        Route::get('/profile_update', function () { return view('admin.accounts.profile_update'); });
        Route::any('/home', 'App\Http\Controllers\AdminController@profileUpdate')->name('profileupdate');
        Route::post('/uploadFile', 'App\Http\Controllers\CategoryController@uploadFile');

        // Bible Places
        Route::get('bible_places',             [BiblePlaceController::class, 'index']);
        Route::get('add_bible_place',          [BiblePlaceController::class, 'create']);
        Route::post('store_bible_place',       [BiblePlaceController::class, 'store']);
        Route::get('edit_bible_place/{id}',    [BiblePlaceController::class, 'edit']);
        Route::post('update_bible_place/{id}', [BiblePlaceController::class, 'update']);
        Route::post('delete_bible_place/{id}', [BiblePlaceController::class, 'destroy']);

        foreach ([
            ['bible_story_categories', 'bible_story_category', BibleStoryCategoryController::class],
            ['bible_story_groups',     'bible_story_group',     BibleStoryGroupController::class],
            ['bible_stories',          'bible_story',           BibleStoryController::class],
        ] as [$list, $one, $ctrl]) {
            Route::get($list,                  [$ctrl, 'index']);
            Route::get("add_$one",             [$ctrl, 'create']);
            Route::post("store_$one",          [$ctrl, 'store']);
            Route::get("edit_$one/{id}",       [$ctrl, 'edit']);
            Route::post("update_$one/{id}",    [$ctrl, 'update']);
            Route::post("delete_$one/{id}",    [$ctrl, 'destroy']);
        }

        // API test page
        Route::get('rosary-api-list', function () {
            return view('admin.rosary.api_list');
        });
    });

    Route::get('/logout', [App\Http\Controllers\AdminController::class, 'logout'])->name('admin.logout');
});

// Catch-all: must always be LAST
Route::get('{any}', function () {
    return view('admin.error');
})->where('any', '.*');