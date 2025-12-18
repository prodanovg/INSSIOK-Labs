<?php
//
//use App\Http\Controllers\FeedbackController;
//use App\Http\Controllers\CourseController;
//use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Route;
//
//
//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');
//
//Route::prefix('courses')->name('courses.')->group(function () {
//    Route::get('/', [CourseController::class, 'index'])->name('index');
//    Route::get('/create', [CourseController::class, 'create'])->name('create');
//    Route::post('/', [CourseController::class, 'store'])->name('store');
//    Route::get('/search', [CourseController::class, 'search'])->name('search');
//    Route::get('/{id}', [CourseController::class, 'show'])->name('show');
//    Route::get('/{id}/edit', [CourseController::class, 'edit'])->name('edit');
//    Route::put('/{id}', [CourseController::class, 'update'])->name('update');
//    Route::delete('/{id}', [CourseController::class, 'destroy'])->name('destroy');
//
//    Route::post('/{course}/feedback', [FeedbackController::class, 'store'])
//        ->name('feedback.store');
//
//    Route::get('/{course}/feedback/{feedback}', [FeedbackController::class, 'show'])
//        ->name('feedback.show');
//});

