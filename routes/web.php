<?php
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('dashboard.index'))->name('dashboard');
Route::get('/obat', fn() => view('obat.index'))->name('obat');
Route::get('/jadwal', fn() => view('jadwal.index'))->name('jadwal');
Route::get('/analisa', fn() => view('analisa.index'))->name('analisa');
Route::get('/notifikasi', fn() => view('notifikasi.index'))->name('notifikasi');
Route::get('/siklus', fn() => view('siklus.index'))->name('siklus');
Route::get('/diet', fn() => view('diet.index'))->name('diet');
Route::get('/sleep', fn() => view('sleep.index'))->name('sleep');
Route::get('/jurnal', fn() => view('jurnal.index'))->name('jurnal');
Route::get('/gizi', fn() => view('gizi.index'))->name('gizi');
Route::get('/goals', fn() => view('goals.index'))->name('goals');
Route::get('/lab', fn() => view('lab.index'))->name('lab');
Route::get('/ai', fn() => view('ai.index'))->name('ai');
Route::get('/settings', fn() => view('settings.index'))->name('settings');