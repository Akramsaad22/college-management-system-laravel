<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\testController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
});

Route::get('/test', [testController::class, 'test']);

// قائمة الأطباء
Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');

// إنشاء طبيب جديد
Route::get('/doctors/create', [DoctorController::class, 'create'])->name('doctors.create');

// حفظ بيانات الطبيب الجديد
Route::post('/doctors', [DoctorController::class, 'store'])->name('doctors.store');

// ✅ تعديل بيانات طبيب
Route::get('/doctors/{doctor}/edit', [DoctorController::class, 'edit'])->name('doctors.edit');

// ✅ تحديث بيانات طبيب
Route::put('/doctors/{doctor}', [DoctorController::class, 'update'])->name('doctors.update');

// ✅ حذف طبيب
Route::delete('/doctors/{doctor}', [DoctorController::class, 'destroy'])->name('doctors.destroy');

// الراوتات الخاصة بـ Laravel UI
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


// قائمة الطلاب
Route::get('/students', [StudentController::class, 'index'])->name('students.index');

// إنشاء طالب جديد
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');

// حفظ بيانات الطالب الجديد
Route::post('/students', [StudentController::class, 'store'])->name('students.store');

// تعديل بيانات طالب
Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');

// تحديث بيانات طالب
Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');

// حذف طالب
Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

Route::resource('courses', CourseController::class);