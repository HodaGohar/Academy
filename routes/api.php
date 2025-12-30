<?php

use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\LessonController;
use App\Http\Controllers\API\MCQAnswerController;
use App\Http\Controllers\Api\OQAnswerController;
use App\Http\Controllers\Api\PurchaseController;
use App\Http\Controllers\Api\UsersController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CurriculumController;
use App\Http\Controllers\Api\StageController;
use App\Http\Controllers\Api\GradeController;
use App\Http\Controllers\Api\TermController;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\CourseController;


Route::get('/', function () {
    return 'dddddddddddddddddddddd';
});

Route::post('/register', [AuthController::class,'register']);
Route::post('/verifyCode', [AuthController::class,'verifyCode']);
Route::post('/login', [AuthController::class,'login']);
Route::post('/forgot_password', [AuthController::class,'forgotPassword']);
Route::post('/reset_password', [AuthController::class, 'resetPassword']);


Route::prefix('curricula')->middleware('auth:sanctum')->group(function () {
    Route::post('/store', [CurriculumController::class, 'store']);
    Route::get('/show/{curriculum}', [CurriculumController::class, 'show']);
    Route::post('/update/{curriculum}', [CurriculumController::class, 'update']);
    Route::delete('/{curriculum}', [CurriculumController::class, 'destroy']);
});
Route::get('curricula/index', [CurriculumController::class, 'index']);

Route::prefix('stages')->middleware('auth:sanctum')->group(function () {
    Route::post('/store', [StageController::class, 'store']);
    Route::get('/show/{stage}', [StageController::class, 'show']);
    Route::post('/update/{stage}', [StageController::class, 'update']);
    Route::delete('/{stage}', [StageController::class, 'destroy']);
});
Route::get('stages/index', [StageController::class, 'index']);

Route::prefix('grades')->middleware('auth:sanctum')->group(function () {
    Route::post('/store', [GradeController::class, 'store']);
    Route::get('/show/{grade}', [GradeController::class, 'show']);
    Route::post('/update/{grade}', [GradeController::class, 'update']);
    Route::delete('/{grade}', [GradeController::class, 'destroy']);
});
Route::get('grades/index', [GradeController::class, 'index']);


Route::prefix('terms')->middleware('auth:sanctum')->group(function () {
    Route::post('/store', [TermController::class, 'store']);
    Route::get('/show/{term}', [TermController::class, 'show']);
    Route::post('/update/{term}', [TermController::class, 'update']);
    Route::delete('/{term}', [TermController::class, 'destroy']);
});

Route::get('terms/index', [TermController::class, 'index']);


Route::prefix('subjects')->middleware('auth:sanctum')->group(function () {
    Route::post('/store', [SubjectController::class, 'store']);
    Route::get('/show/{subject}', [SubjectController::class, 'show']);
    Route::post('/update/{subject}', [SubjectController::class, 'update']);
    Route::delete('/{subject}', [SubjectController::class, 'destroy']);
});
    Route::get('subjects/index', [SubjectController::class, 'index']);

    Route::get('/test-pagination', function() {
        $paginator = \App\Models\Course::paginate(12);
        return response()->json([
            'direct' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
            ],
            'through_resource' => new \App\Http\Resources\CourseResourceCollection($paginator)
        ]);
    });
Route::prefix('courses')->middleware('auth:sanctum')->group(function () {
    Route::post('/store', [CourseController::class, 'store']);

    Route::post('/update/{course}', [CourseController::class, 'update']);
    Route::delete('/{course}', [CourseController::class, 'destroy']);

    // purchases
    Route::post('/buyCourse/{course}',[PurchaseController::class ,'BuyCourse']);
});

// it must be general for all visitors

Route::get('courses/index', [CourseController::class, 'index']);
Route::get('courses/show/{course}', [CourseController::class, 'show']);

Route::prefix('lessons')->middleware('auth:sanctum')->group(function () {
    Route::get('/index', [LessonController::class, 'index']);
    Route::post('/createBranch/{lesson}', [LessonController::class, 'createBranch']);
    Route::post('/updateBranch/{branch}', [LessonController::class, 'updateBranch']);
    Route::post('/store', [LessonController::class, 'store']);
    Route::get('/show/{lesson}', [LessonController::class, 'show']);
    Route::post('/update/{lesson}', [LessonController::class, 'update']);
    Route::delete('/{lesson}', [LessonController::class, 'destroy']);
    Route::delete('/{type}/{id}', [LessonController::class, 'deleteContent']);
});

Route::prefix('answers')->middleware('auth:sanctum')->group(function () {

    Route::post('/OQAnswer', [OQAnswerController::class, 'OQAnswer']);
    Route::post('/MCQAnswer', [MCQAnswerController::class, 'MCQAnswer']);
});



Route::prefix('home')->group(function () {
    Route::get('/recommendedCourses', [HomeController::class, 'recommendedCourses']);
});

Route::prefix('lookups')->group(function () {
    Route::get('/users', [UsersController::class, 'lookUps']);
    Route::get('/lessons', [LessonController::class, 'lookUps']);
});

Route::get('subtopic_image/{folder}/{filename}/{no_cache}', [CurriculumController::class, 'subtopic_image'])->name('subtopic_image');
