<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\UrunController;
use App\Models\Urun;


Route::get('/veri-ekle', function () {
    Urun::create(['ad' => 'Laptop']);
    Urun::create(['ad' => 'Mouse']);
    $silinecek = Urun::create(['ad' => 'Silinmiş Kulaklık']);
    $silinecek->delete(); 
    return "Test verileri eklendi!";
});


Route::get('/cop-kutusu', [UrunController::class, 'copKutusu'])->name('cop.kutusu');
Route::get('/geri-yukle/{id}', [UrunController::class, 'geriYukle'])->name('geri.yukle');