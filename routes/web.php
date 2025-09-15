<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\StudentAppointmentController;
use App\Http\Controllers\Nurse\NurseAppointmentController;
use App\Http\Controllers\Nurse\NurseAvailabilityController;
use App\Http\Controllers\Hod\HodController;
use App\Http\Controllers\ProfileController;
//use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;

// Welcome page (always load this first)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout'); 

Route::middleware('auth')->get('/dashboard', function () {
    $user = auth()->user();
    if ($user->hasRole('hod')) return redirect()->route('hod.dashboard');
    if ($user->hasRole('nurse')) return redirect()->route('nurse.dashboard');
    if ($user->hasRole('student')) return redirect()->route('student.dashboard');
    return 'No role assigned.';
})->name('dashboard');

/* STUDENT */
Route::middleware(['auth','role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

        // Redirect /student → /student/dashboard
        Route::get('/', function () {
            return redirect()->route('student.dashboard');
        });

        // Dashboard
        Route::get('/dashboard', function () {
            return view('student.dashboard');
        })->name('dashboard');

        // Appointments
        Route::get('/appointments', [StudentAppointmentController::class, 'index'])
            ->name('appointments.index');
        Route::get('/appointments/create', [StudentAppointmentController::class, 'create'])
            ->name('appointments.create');
        Route::post('/appointments', [StudentAppointmentController::class, 'store'])
            ->name('appointments.store');
        Route::post('/appointments/{appointment}/cancel', [StudentAppointmentController::class, 'cancel'])
            ->name('appointments.cancel');
    });


//Nurse routes
Route::prefix('nurse')
    ->middleware(['auth','role:nurse'])
    ->name('nurse.')
    ->group(function () {

         // Redirect /nurse/dashboard
        Route::get('/', function () {
            return redirect()->route('nurse.dashboard');
        });

        // Dashboard
        Route::get('/dashboard', fn() => view('nurse.dashboard'))->name('dashboard');

        // Appointments (index)
        Route::resource('appointments', NurseAppointmentController::class)
            ->only(['index']);
        Route::put('appointments/{appointment}/status', [NurseAppointmentController::class, 'updateStatus'])
            ->name('appointments.updateStatus');

        // Availability (full RESTful routes)
        Route::resource('availability', NurseAvailabilityController::class)
            ->only(['index','create','store','edit','update','destroy']);

            Route::get('/nurse-slots', [NurseAvailabilityController::class, 'getAvailableSlots']);
});


/* HOD (Admin) */
Route::middleware(['auth','role:hod'])
    ->prefix('hod')
    ->name('hod.')
    ->group(function () {

        // Redirect /hod → /hod/dashboard
        Route::get('/', function () {
            return redirect()->route('hod.dashboard');
        });

        // Dashboard
        Route::get('/dashboard', [HodController::class, 'dashboard'])
            ->name('dashboard');

    Route::post('/appointments/{appointment}/reassign', [HodController::class, 'reassign'])->name('appointments.reassign');
    Route::get('/reports', [HodController::class, 'reports'])->name('reports');

     // Export routes
    Route::get('/reports/pdf', [HodController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/excel', [HodController::class, 'exportExcel'])->name('reports.excel');

     // Nurse management
    Route::get('/nurses', [HodController::class, 'nursesIndex'])->name('nurses.index');
    Route::get('/nurses/create', [HodController::class, 'nursesCreate'])->name('nurses.create');
    Route::post('/nurses', [HodController::class, 'nursesStore'])->name('nurses.store');
Route::post('/nurses/assign-shift', [HodController::class, 'assignShift'])->name('hod.shifts.assign');
 // Students management
    Route::get('/students', [HodController::class, 'students'])->name('students');
    Route::get('/students/create', [HodController::class, 'createStudent'])->name('students.create');
    Route::post('/students/store', [HodController::class, 'storeStudent'])->name('students.store');
    // Shift management
    Route::post('/shifts', [HodController::class, 'assignShift'])->name('shifts.assign');

    Route::get('/availability', [HodController::class, 'availabilityIndex'])->name('availability.index');
    Route::get('/availability/create', [HodController::class, 'availabilityCreate'])->name('availability.create');
    Route::post('/availability', [HodController::class, 'availabilityStore'])->name('availability.store');

   
Route::prefix('hod')->middleware(['auth', 'role:hod'])->group(function () {
    Route::get('/appointments', [HodController::class, 'appointments'])->name('hod.appointments');
    Route::get('/nurse-availability', [HodController::class, 'nurseAvailability'])->name('hod.nurse.availability');
});

});
//use App\Http\Controllers\ProfileController;
//use Illuminate\Support\Facades\Route;
//use App\Http\Controllers\DashboardController;

//Route::get('/', function () {
  //  return view('welcome');
//});

// Single dashboard route handled by controller and properly named
//Route::get('/dashboard', [DashboardController::class, 'index'])
  //  ->middleware(['auth', 'verified'])
   // ->name('dashboard');

//Route::middleware('auth')->group(function () {
  //  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
   // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    //Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
//});

// Removed duplicate un-named dashboard route

//Route::middleware(['role:hod'])->group(function () {
   // Route::get('/hod', [DashboardController::class, 'hodDashboard']);
//});

//Route::middleware(['role:nurse'])->group(function () {
//    Route::get('/nurse', [DashboardController::class, 'nurseDashboard']);
//});

//Route::middleware(['role:student'])->group(function () {
   // Route::get('/student', [DashboardController::class, 'studentDashboard']);
//});

require __DIR__.'/auth.php';
