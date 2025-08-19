<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Beckend\StudentController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');






Route::controller(StudentController::class)->group(function() {
    Route::prefix('student')->group(function(){
        Route::get('/show', 'Show');
        Route::post('/insert', 'Insert');
        Route::get('/edit', 'Edit');
        Route::put('/update', 'Update');
        Route::delete('/delete', 'Delete');
        Route::get('/search', 'Search');
        Route::get('/get', 'Get');
    });
});





