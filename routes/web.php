<?php
use App\Http\Controllers\TaskController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('cms/')->name('cms.')->group(function () {


    Route::view('temp', 'cms.temp')->name('temp'); 
    Route::get('tasks/trashed', [TaskController::class, 'trashed'])->name('tasks.trashed');
    
    Route::post('tasks/{task}/restore', [TaskController::class, 'restore'])->name('tasks.restore');
    
    Route::delete('tasks/{task}/force-delete', [TaskController::class, 'forceDelete'])->name('tasks.forceDelete');
    Route::resource('tasks', TaskController::class);  

   

    });


 
