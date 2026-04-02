<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UlasanController;
use App\Models\Mobil;
use App\Models\Motor;
use App\Models\Media;
use App\Models\Ulasan;

Route::get('/', function () {

    if (auth()->check()) {

        if (auth()->user()->role === 'admin') {
            return redirect('/admin/dashboard');
        }

        return redirect('/customer/dashboard');
    }
    
    $ulasans = Ulasan::where('is_approved', 1)
    ->latest()
    ->get();

    $ratingAvg = Ulasan::where('is_approved', 1)
    ->avg('rating');

    $mobil = Mobil::paginate(3, ['*'], 'mobil_page');
    $motor = Motor::paginate(3, ['*'], 'motor_page');
    $media = Media::latest()->get();

    return view('landing', compact(
    'mobil',
    'motor',
    'media',
    'ulasans',
    'ratingAvg'
    ));
});


Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class,'showRegister']);
    Route::post('/register', [AuthController::class,'register']);
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/admin/dashboard', [BookingController::class,'dashboard']);

    Route::get('/admin/mobil', [MobilController::class, 'index']);
    Route::get('/admin/mobil/create', [MobilController::class, 'create']);
    Route::post('/admin/mobil', [MobilController::class, 'store']);
    Route::get('/admin/mobil/{id}/edit', [MobilController::class, 'edit']);
    Route::put('/admin/mobil/{id}', [MobilController::class, 'update']);
    Route::delete('/admin/mobil/delete/{id}', [MobilController::class,'destroy']);

    Route::get('/admin/motor', [MotorController::class, 'index']);
    Route::get('/admin/motor/create', [MotorController::class, 'create']);
    Route::post('/admin/motor', [MotorController::class, 'store']);
    Route::get('/admin/motor/{id}/edit', [MotorController::class, 'edit']);
    Route::post('/admin/motor/{id}', [MotorController::class, 'update']);
    Route::delete('/admin/motor/delete/{id}', [MotorController::class,'destroy']);

    Route::get('/admin/booking', [BookingController::class, 'adminIndex']);
    Route::get('/admin/booking/bayar/{id}', [BookingController::class, 'bayar']);
    Route::get('/admin/booking/edit/{id}', [BookingController::class,'edit']);
    Route::put('/admin/booking/update/{id}', [BookingController::class,'update']);
    Route::delete('/admin/booking/delete/{id}', [BookingController::class,'destroy']);

    Route::get('/admin/booking/struk/{id}', [BookingController::class, 'struk']);

    Route::get('/admin/media',[MediaController::class,'index']);
    Route::get('/admin/media/create',[MediaController::class,'create']);
    Route::post('/admin/media',[MediaController::class,'store']);
    Route::delete('/admin/media/{id}',[MediaController::class,'destroy']);

    Route::get('/admin/ulasan', [UlasanController::class,'admin']);
    Route::get('/admin/ulasan/approve/{id}', [UlasanController::class,'approve']);

    Route::get('/customer/dashboard', function () {

        if (auth()->user()->role === 'admin') {
            abort(403);
        }

        return view('customer.dashboard');

    });

    Route::middleware('auth')->group(function () {
        Route::get('/customer/booking/create',[BookingController::class,'create']);
        Route::post('/customer/booking',[BookingController::class,'store']);

        Route::get('/customer/riwayat',[RiwayatController::class,'index']);

        Route::get('/customer/ulasan', function () {
            return view('customer.ulasan.create');
        });
    });
});

Route::get('/ulasan', [UlasanController::class, 'index'])
    ->name('customer.ulasan.index');
Route::post('/ulasan', [UlasanController::class,'store']);
Route::delete('/ulasan/{id}', [UlasanController::class, 'destroy'])
    ->name('ulasan.destroy');