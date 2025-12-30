<?php

use App\Http\Controllers\Api\PurchaseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseTwoController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Http;
use App\Models\Course;

Route::get('/', [HomeController::class, 'indexTwo']);
Route::get('/index-two', [HomeController::class, 'index']);
Route::get('/index-three', [HomeController::class, 'indexThree']);
Route::get('/index-four', [HomeController::class, 'indexFour']);
Route::get('/index-five', [HomeController::class, 'indexFive']);

Route::get('/grid', [CoursesController::class, 'grid']);
Route::get('/grid-sidebar', [CoursesController::class, 'gridSidebar']);
Route::get('/list', [CoursesController::class, 'list']);
Route::get('/list-sidebar', [CoursesController::class, 'listSidebar']);
Route::get('/youtube-listing', [CoursesController::class, 'youtubeListing']);
Route::get('/video-listing', [CoursesController::class, 'videoListing']);
Route::get('/course-detail', [CoursesController::class, 'courseDetail']);
Route::get('/course-detail/{id}', [CourseController::class, 'show'])->name('course-detail');

Route::get('/course-detail-two', [CoursesController::class, 'courseDetailTwo']);
Route::get('/course-detail-two/{id}', [CourseTwoController::class, 'show'])->name('course-detail-two');

// Courses index with hybrid datatable
Route::get('/courses/index', function() {
    $query = Course::query();
    if ($search = request('search')) {
        $query->where('title', 'like', "%{$search}%")
            ->orWhere('description', 'like', "%{$search}%");
    }
    $courses = $query->paginate(12)->withQueryString();
    return view('courses.index', compact('courses'));
})->name('courses.index');

Route::get('/aboutus', [AboutUsController::class, 'aboutus']);

Route::get('/features', [PagesController::class, 'features']);
Route::get('/pricing', [PagesController::class, 'pricing']);
Route::get('/instructors', [PagesController::class, 'instructors']);
Route::get('/faqs', [PagesController::class, 'faqs']);
Route::get('/terms', [PagesController::class, 'terms']);
Route::get('/privacy', [PagesController::class, 'privacy']);
Route::get('/login', [PagesController::class, 'login']);
Route::get('/signup', [PagesController::class, 'signup']);
Route::get('/forgot-password', [PagesController::class, 'forgotPassword']);
Route::get('/reset-password', [PagesController::class, 'resetPassword']);
Route::get('/verification-code', [PagesController::class, 'verificationCode']);
Route::get('/blogs', [PagesController::class, 'blogs']);
Route::get('/blog-sidebar', [PagesController::class, 'blogSidebar']);
Route::get('/blog-detail', [PagesController::class, 'blogDetail']);

Route::get('/blog-detail/{id}', [BlogController::class, 'show'])->name('blog-detail');

Route::get('/comingsoon', [PagesController::class, 'comingsoon']);
Route::get('/maintenance', [PagesController::class, 'maintenance']);
Route::get('/404', [PagesController::class, 'notFound']);

Route::get('/contactus', [ContactUsController::class, 'contactus']);

Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');


// Dashboard - Courses
Route::prefix('dashboard/courses')->group(function () {
    Route::get('/', function () {
        $query = Course::query();
        if ($search = request('search')) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }
        $courses = $query->paginate(12)->withQueryString();
        return view('dashboard.courses.index', compact('courses'));
    })->name('dashboard.courses.index');

    Route::get('/create', function () {
        return view('dashboard.courses.create');
    })->name('dashboard.courses.create');

    Route::get('/{id}', function ($id) {
        return view('dashboard.courses.show', compact('id'));
    })->name('dashboard.courses.show');

    Route::get('/{id}/edit', function ($id) {
        return view('dashboard.courses.edit', compact('id'));
    })->name('dashboard.courses.edit');

    // just test delete
    Route::delete('/{id}', function ($id) {
        return response()->json(['message' => 'تم الحذف']);
    })->name('dashboard.courses.delete');
});


// Dashboard - curricula
Route::prefix('dashboard/curricula')->group(function () {
    Route::get('/', function () {
        return view('dashboard.curricula.index');
    })->name('dashboard.curricula.index');

    Route::get('/create', function () {
        return view('dashboard.curricula.create');
    })->name('dashboard.curricula.create');

    Route::get('/{id}', function ($id) {
        return view('dashboard.curricula.show', compact('id'));
    })->name('dashboard.curricula.show');

    Route::get('/{id}/edit', function ($id) {
        return view('dashboard.curricula.edit', compact('id'));
    })->name('dashboard.curricula.edit');

    // just test delete
    Route::delete('/{id}', function ($id) {
        return response()->json(['message' => 'تم الحذف']);
    })->name('dashboard.curricula.delete');
});

// Dashboard - stages
Route::prefix('dashboard/stages')->group(function () {
    Route::get('/', function () {
        return view('dashboard.stages.index');
    })->name('dashboard.stages.index');

    Route::get('/create', function () {
        return view('dashboard.stages.create');
    })->name('dashboard.stages.create');

    Route::get('/{id}', function ($id) {
        return view('dashboard.stages.show', compact('id'));
    })->name('dashboard.stages.show');

    Route::get('/{id}/edit', function ($id) {
        return view('dashboard.stages.edit', compact('id'));
    })->name('dashboard.stages.edit');

    // just test delete
    Route::delete('/{id}', function ($id) {
        return response()->json(['message' => 'تم الحذف']);
    })->name('dashboard.stages.delete');
});

Route::prefix('dashboard/grades')->group(function () {
    Route::get('/', function () {
        return view('dashboard.grades.index');
    })->name('dashboard.grades.index');

    Route::get('/create', function () {
        return view('dashboard.grades.create');
    })->name('dashboard.grades.create');

    Route::get('/{id}', function ($id) {
        return view('dashboard.grades.show', compact('id'));
    })->name('dashboard.grades.show');

    Route::get('/{id}/edit', function ($id) {
        return view('dashboard.grades.edit', compact('id'));
    })->name('dashboard.grades.edit');

    Route::delete('/{id}', function ($id) {
        return response()->json(['message' => 'تم الحذف']);
    })->name('dashboard.grades.delete');
});

Route::prefix('dashboard/terms')->group(function () {
    Route::get('/', function () {
        return view('dashboard.terms.index');
    })->name('dashboard.terms.index');

    Route::get('/create', function () {
        return view('dashboard.terms.create');
    })->name('dashboard.terms.create');

    Route::get('/{id}', function ($id) {
        return view('dashboard.terms.show', compact('id'));
    })->name('dashboard.terms.show');

    Route::get('/{id}/edit', function ($id) {
        return view('dashboard.terms.edit', compact('id'));
    })->name('dashboard.terms.edit');

    Route::delete('/{id}', function ($id) {
        return response()->json(['message' => 'تم الحذف']);
    })->name('dashboard.terms.delete');
});


Route::prefix('dashboard/subjects')->group(function () {
    Route::get('/', function () {
        return view('dashboard.subjects.index');
    })->name('dashboard.subjects.index');

    Route::get('/create', function () {
        return view('dashboard.subjects.create');
    })->name('dashboard.subjects.create');

    Route::get('/{id}', function ($id) {
        return view('dashboard.subjects.show', compact('id'));
    })->name('dashboard.subjects.show');

    Route::get('/{id}/edit', function ($id) {
        return view('dashboard.subjects.edit', compact('id'));
    })->name('dashboard.subjects.edit');

    Route::delete('/{id}', function ($id) {
        return response()->json(['message' => 'تم الحذف']);
    })->name('dashboard.subjects.delete');
});

Route::prefix('dashboard/lessons')->group(function () {
    Route::get('/', function () {
        return view('dashboard.lessons.index');
    })->name('dashboard.lessons.index');

    Route::get('/create', function () {
        return view('dashboard.lessons.create');
    })->name('dashboard.lessons.create');

    Route::get('/{id}', function ($id) {
        return view('dashboard.lessons.show', compact('id'));
    })->name('dashboard.lessons.show');

    Route::get('/{id}/edit', function ($id) {
        return view('dashboard.lessons.edit', compact('id'));
    })->name('dashboard.lessons.edit');

    Route::delete('/{id}', function ($id) {
        return response()->json(['message' => 'تم الحذف']);
    })->name('dashboard.lessons.delete');
});



// Fawry payment routes
    Route::post('/courses/{course}/fawry-checkout', [PurchaseController::class, 'initiateFawryPayment'])
    ->name('purchase.fawry-checkout');

    Route::get('/fawry-callback', [PurchaseController::class, 'fawryCallback'])
    ->name('purchase.fawry-callback');
?>
