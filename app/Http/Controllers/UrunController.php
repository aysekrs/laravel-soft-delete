<?php
namespace App\Http\Controllers;
use App\Models\Urun;
use Illuminate\Http\Request;

class UrunController extends Controller
{
    public function copKutusu() {
        $silinenler = Urun::onlyTrashed()->get(); 
        return view('cop_kutusu', compact('silinenler'));
    }

    public function geriYukle($id) {
        Urun::withTrashed()->find($id)->restore();
        return back()->with('mesaj', 'Ürün geri yüklendi!');
    }
}