<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes (require authentication)
|--------------------------------------------------------------------------
*/



/*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
Route::get('/', function () {
    $totalStudents = App\Models\Student::all()->count();
    return view('dashboard.index',compact('totalStudents'));
})->name('dashboard');

Route::get('/dashboard', function () {
    $totalStudents = App\Models\Student::all()->count();
    return view('dashboard.index',compact('totalStudents'));
})->name('dashboard.index');

/*
    |--------------------------------------------------------------------------
    | Students
    |--------------------------------------------------------------------------
    */
Route::get('/students', [App\Http\Controllers\StudentController::class, 'index'])->name('students.index');
Route::get('/students/create/{step}', [App\Http\Controllers\StudentController::class, 'create'])->name('students.create');//send the step page
//multi store functions form postStep1 to postStep4
Route::post('/students/create-step-1', [App\Http\Controllers\StudentController::class, 'postStep1'])->name('students.postStep1');
Route::post('/students/create-step-2', [App\Http\Controllers\StudentController::class, 'postStep2'])->name('students.postStep2');
Route::post('/students/create-step-3', [App\Http\Controllers\StudentController::class, 'postStep3'])->name('students.postStep3');
Route::post('/students/create-step-4', [App\Http\Controllers\StudentController::class, 'postStep4'])->name('students.postStep4');
Route::post('/students', [App\Http\Controllers\StudentController::class, 'store'])->name('students.store');
Route::get('/students/{student}', [App\Http\Controllers\StudentController::class, 'show'])->name('students.show');
Route::get('/students/{student}/edit', [App\Http\Controllers\StudentController::class, 'edit'])->name('students.edit');
Route::put('/students/{student}', [App\Http\Controllers\StudentController::class, 'update'])->name('students.update');
Route::delete('/students/{student}', [App\Http\Controllers\StudentController::class, 'destroy'])->name('students.destroy');

/*
    |--------------------------------------------------------------------------
    | Subjects
    |--------------------------------------------------------------------------
    */
Route::get('/subjects', [App\Http\Controllers\SubjectController::class, 'index'])->name('subjects.index');
Route::get('/subjects/create', [App\Http\Controllers\SubjectController::class, 'create'])->name('subjects.create');
Route::post('/subjects', [App\Http\Controllers\SubjectController::class, 'store'])->name('subjects.store');
Route::get('/subjects/{subject}', [App\Http\Controllers\SubjectController::class, 'show'])->name('subjects.show');
Route::get('/subjects/{subject}/edit', [App\Http\Controllers\SubjectController::class, 'edit'])->name('subjects.edit');
Route::put('/subjects/{subject}', [App\Http\Controllers\SubjectController::class, 'update'])->name('subjects.update');
Route::delete('/subjects/{subject}', [App\Http\Controllers\SubjectController::class, 'destroy'])->name('subjects.destroy');

/*
    |--------------------------------------------------------------------------
    | SchooleClass
    |--------------------------------------------------------------------------
    */
Route::get('/SchoolClass', [App\Http\Controllers\SchoolClassController::class, 'index'])->name('SchoolClass.index');
Route::get('/SchoolClass/create', [App\Http\Controllers\SchoolClassController::class, 'create'])->name('SchoolClass.create');
Route::post('/SchoolClass', [App\Http\Controllers\SchoolClassController::class, 'store'])->name('SchoolClass.store');
Route::get('/SchoolClass/{schoolClass}', [App\Http\Controllers\SchoolClassController::class, 'show'])->name('SchoolClass.show');
Route::get('/SchoolClass/{schoolClass}/edit', [App\Http\Controllers\SchoolClassController::class, 'edit'])->name('SchoolClass.edit');
Route::put('/SchoolClass/{schoolClass}', [App\Http\Controllers\SchoolClassController::class, 'update'])->name('SchoolClass.update');
Route::delete('/SchoolClass/{schoolClass}', [App\Http\Controllers\SchoolClassController::class, 'destroy'])->name('SchoolClass.destroy');

/*
    |--------------------------------------------------------------------------
    | SchoolSection
    |--------------------------------------------------------------------------
    */
Route::get('/SchoolSection', [App\Http\Controllers\SchoolSectionController::class, 'index'])->name('SchoolSection.index');
Route::get('/SchoolSection/create', [App\Http\Controllers\SchoolSectionController::class, 'create'])->name('SchoolSection.create');
Route::post('/SchoolSection', [App\Http\Controllers\SchoolSectionController::class, 'store'])->name('SchoolSection.store');
Route::get('/SchoolSection/{schoolSection}', [App\Http\Controllers\SchoolSectionController::class, 'show'])->name('SchoolSection.show');
Route::get('/SchoolSection/{schoolSection}/edit', [App\Http\Controllers\SchoolSectionController::class, 'edit'])->name('SchoolSection.edit');
Route::put('/SchoolSection/{schoolSection}', [App\Http\Controllers\SchoolSectionController::class, 'update'])->name('SchoolSection.update');
Route::delete('/SchoolSection/{schoolSection}', [App\Http\Controllers\SchoolSectionController::class, 'destroy'])->name('SchoolSection.destroy');

/*
    |--------------------------------------------------------------------------
    | ClassSection
    |--------------------------------------------------------------------------
    */
Route::resource('ClassSection', App\Http\Controllers\ClassSectionController::class);

/*
    |--------------------------------------------------------------------------
    | ClassSection
    |--------------------------------------------------------------------------
    */
Route::resource('ClassSection', App\Http\Controllers\ClassSectionController::class);

/*
    |--------------------------------------------------------------------------
    | ClassSectionStudent
    |--------------------------------------------------------------------------
    */
    Route::get('/{classSection}', [ App\Http\Controllers\ClassSectionStudentController::class, 'index'])->name('ClassSectionStudent.index');
    Route::get('/create/assign', [ App\Http\Controllers\ClassSectionStudentController::class, 'create'])->name('ClassSectionStudent.create');
    Route::post('/assign', [ App\Http\Controllers\ClassSectionStudentController::class, 'store'])->name('ClassSectionStudent.store');


/*
    |--------------------------------------------------------------------------
    | Weekly Marks
    |--------------------------------------------------------------------------
    */
Route::get('/marks/weekly', [App\Http\Controllers\WeeklyMarkController::class, 'index'])->name('marks.weekly');
Route::get('/marks/weekly/{student}/{week}', [App\Http\Controllers\WeeklyMarkController::class, 'show'])->name('marks.weekly.show');
Route::post('/marks/weekly/', [App\Http\Controllers\WeeklyMarkController::class, 'store'])->name('marks.store');
