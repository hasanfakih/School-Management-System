<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('index');
});

// Route::get('/admin',function(){
//     return view('admin.index');
// });


Route::get('/admin', function () {
    return view('admin.index'); 
})->name('admin.index');



Route::get('/teacher',function(){
    return view('teacher.index');
});

Route::get('/student',function(){
    return view('student.index');
});


// Route to show login form
Route::get('/admin/login', [AuthController::class, 'showAdminLoginForm'])->name('admin.login');

// // Route to handle login form submission
Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');



//Route::get('/admin/student/create', [StudentController::class, 'create'])->name('admin.student.create');

Route::post('/admin/student', [StudentController::class, 'store'])->name('admin.student.store');

Route::resource('student', StudentController::class);

