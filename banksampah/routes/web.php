<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BankSampahController as C;
Route::get('/', [C::class,'publicHome'])->name('home');
Route::get('/login',[C::class,'loginForm'])->name('login');
Route::post('/login',[C::class,'login'])->middleware('throttle:5,1');
Route::post('/logout',[C::class,'logout'])->middleware('auth')->name('logout');
Route::middleware(['auth','password.changed'])->group(function(){
 Route::get('/dashboard',[C::class,'dashboard'])->name('dashboard');
 Route::get('/pengaturan',[C::class,'settings'])->name('settings');
 Route::post('/pengaturan/profil',[C::class,'updateProfile']);
  Route::post('/tema',[C::class,'toggleTheme'])->name('theme');
 Route::post('/pengaturan/password',[C::class,'updatePassword'])->name('settings.password');
 Route::middleware('role:admin,rw')->group(function(){
  Route::get('/petugas',[C::class,'staffDashboard'])->name('staff.dashboard');
  Route::get('/setoran',[C::class,'setoranForm'])->name('setoran');
  Route::post('/setoran',[C::class,'storeSetoran']);
  Route::get('/penarikan',[C::class,'withdrawals'])->name('withdrawals');
  Route::post('/penarikan/{id}',[C::class,'processWithdrawal']);
  Route::get('/jadwal',[C::class,'schedules'])->name('schedules');
  Route::post('/jadwal',[C::class,'storeSchedule']);
  Route::post('/jemput/{id}',[C::class,'processPickup']);
  Route::get('/audit',[C::class,'audit'])->name('audit');
  Route::get('/laporan',[C::class,'report'])->name('report');
  Route::get('/laporan/export',[C::class,'exportReport'])->name('report.export');
 });
 Route::middleware('role:admin')->group(function(){
  Route::get('/harga',[C::class,'prices'])->name('prices');
  Route::post('/harga',[C::class,'savePrice']);
  Route::get('/pengumuman',[C::class,'announcements'])->name('announcements');
  Route::post('/pengumuman',[C::class,'saveAnnouncement']);
 });
 Route::middleware('role:warga')->group(function(){
  Route::post('/ajukan-penarikan',[C::class,'requestWithdrawal']);
  Route::post('/ajukan-jemput',[C::class,'requestPickup']);
 });
});
Route::get('/peringkat',[C::class,'ranking'])->name('ranking');
