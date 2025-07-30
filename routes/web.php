<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\UserController;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
  Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
  Route::post('/login', [AuthController::class, 'login']);
  Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
  Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
  ->middleware('auth')
  ->name('logout');

Route::get('/dashboard', function () {
  $user = auth()->user();

  if ($user->role === 'admin') {
    $users = User::whereIn('role', ['petugas', 'mahasiswa'])
      ->latest()->get();
    $countPetugas = User::where('role', 'petugas')->count();
    $countMahasiswa = User::where('role', 'mahasiswa')->count();

    return view('dashboard', compact('countPetugas', 'countMahasiswa', 'users'));
  }

  if ($user->role === 'petugas') {
    $loans = Loan::latest()->get();
    $countWaiting = Loan::where('status', 'waiting')->count();
    $countAccepted = Loan::where('status', 'accepted')->count();
    $countRejected = Loan::where('status', 'rejected')->count();

    return view('dashboard', compact('countWaiting', 'countAccepted', 'countRejected', 'loans'));
  }

  // MAHASISWA
  $countWaiting = Loan::where('user_id', $user->id)->where('status', 'waiting')->count();
  $countAccepted = Loan::where('user_id', $user->id)->where('status', 'accepted')->count();
  $countRejected = Loan::where('user_id', $user->id)->where('status', 'rejected')->count();
  $loans = Loan::where('user_id', $user->id)->latest()->get();

  return view('dashboard', compact('countWaiting', 'countAccepted', 'countRejected', 'loans'));
})->middleware('auth')->name('dashboard');

Route::get('/', function () {
  return view('welcome');
});

Route::middleware(['auth'])     // cukup auth saja
->prefix('pinjaman')       // URL: /pinjaman/…
->as('loans.')            // nama route: loans.*
->group(function () {

  // daftar & form create dipakai semua role
  Route::get('/', [LoanController::class, 'index'])->name('index');
  Route::post('/', [LoanController::class, 'store'])->name('store');

  // edit / update / delete hanya petugas
  Route::get('{loan}/edit', [LoanController::class, 'edit'])->name('edit');
  Route::put('{loan}', [LoanController::class, 'update'])->name('update');
  Route::delete('{loan}', [LoanController::class, 'destroy'])->name('destroy');

  // unduh PDF (mahasiswa)
  Route::get('{loan}/pdf', [LoanController::class, 'pdf'])->name('pdf');
});


Route::middleware(['auth'])->group(function () {
  Route::post('/users', [UserController::class, 'store'])->name('users.store');
  Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
  Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});
