<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('posksp.login');
})->middleware('guest')->name('login');

Route::post('/login', function (Request $request) {
    $data = $request->validate(['email' => 'required|email', 'password' => 'required']);

    if (! Auth::attempt($data, $request->boolean('remember'))) {
        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    $request->session()->regenerate();

    return redirect()->intended('/posksp');
})->middleware(['guest', 'throttle:5,1']);

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->middleware('auth')->name('logout');

Route::middleware(['auth', \App\Http\Middleware\BatasiSales::class])->prefix('posksp')->name('posksp.')->group(function () {
    Route::get('/', function () {
        return view('posksp.dashboard', ['data' => config('posksp')]);
    })->name('dashboard');

    require __DIR__.'/portal.php';
    require __DIR__.'/sales.php';
    require __DIR__.'/faktur.php';
    require __DIR__.'/stok.php';
    require __DIR__.'/transaksi.php';

    Route::controller(\App\Http\Controllers\PosKspController::class)->group(function () {
        Route::post('/{halaman}/data/{tabel}', 'simpan');
        Route::put('/{halaman}/data/{tabel}/{id}', 'simpan')->whereNumber('id');
        Route::delete('/{halaman}/data/{tabel}/{id}', 'hapus')->whereNumber('id');
    });

    Route::get('/{halaman}', function ($halaman) {
        if (config('posksp_db.' . $halaman)) {
            return app(\App\Http\Controllers\PosKspController::class)->index($halaman);
        }

        if ($h = config('posksp_halaman.' . $halaman)) {
            return view('posksp.halaman', ['h' => $h]);
        }

        $view = in_array($halaman, ['akun-saya', 'warehouse', 'mapping-coa', 'accounting', 'sales', 'transaksi']) ? $halaman : 'belum-dibuat';

        return view('posksp.' . $view, ['data' => config('posksp')]);
    })->where('halaman', '[a-z0-9-]+');
});
