<?php
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| WEB LEARNMATE
|--------------------------------------------------------------------------
*/

/* ================= LOGIN & REGISTER ================= */

Route::get('/', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

/* REGISTER DATABASE */
Route::post('/register-user', [AuthController::class, 'register']);

/* LOGIN DATABASE */
Route::post('/login-user', [AuthController::class, 'login']);


/* ================= SISWA ================= */

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/materi', function () {
    return view('materi');
});

Route::get('/assessment', function () {
    return view('assessment');
});

Route::get('/rekomendasi', function () {
    return view('rekomendasi');
});

Route::get('/profile', function () {
    return view('profile');
});

/* DETAIL MATERI */
Route::get('/materi/{nama}', function ($nama) {
    return view('detail_materi', [
        'nama' => $nama
    ]);
});


/* ================= ADMIN ================= */

/* LOGIN ADMIN */
Route::get('/admin/login', function () {
    return view('admin.login');
});

/* DASHBOARD ADMIN */
Route::get('/admin-dashboard', function () {

$totalUser = User::count();

return view('admin.dashboard', compact('totalUser'));

});

/* KELOLA MATERI */
Route::get('/admin-materi', function () {
return view('admin.materi');
});

/* KELOLA MATERI */
Route::get('/admin-materi', function () {
    return view('admin.materi');
});

/* KELOLA PENGGUNA */
Route::get('/admin-user', function () {

$users = User::all();

return view('admin.pengguna', compact('users'));

});

/* LAPORAN */
Route::get('/admin-laporan', function () {

    $totalUser = User::count();

    return view('admin.laporan', compact('totalUser'));

});