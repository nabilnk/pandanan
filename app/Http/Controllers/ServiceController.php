<?php

namespace App\Http\Controllers;

use App\Models\PaketJasa; 
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $paketJasa = PaketJasa::all(); 
        return view('landing.service', compact('paketJasa')); 
    }

    
    public function showPackageDetail($id)
    {
        // DATA STATIS 
        $detailData = [
            1 => ['title' => 'Paket 1: Adopsi Karang Tunggal', 'description' => 'Mendapatkan 1 terumbu karang yang akan ditanam atas nama Anda. Cocok untuk donasi personal.', 'image' => 'paket-1.png', 'price' => '30000', 'content' => 'Detail penuh tentang Paket 1...'],
            2 => ['title' => 'Paket 2: Media Block MACS', 'description' => 'Mendapatkan 1 media blok MACS, sebuah teknologi mutakhir untuk restorasi terumbu karang skala besar.', 'image' => 'paket-2.png', 'price' => '325000', 'content' => 'Detail penuh tentang Paket 2...'],
            3 => ['title' => 'Paket 3: Media dan Karang Lengkap', 'description' => 'Kombinasi 1 media blok MACS dan 12 bibit karang. Solusi paling efektif untuk restorasi cepat.', 'image' => 'paket-3.png', 'price' => '350000', 'content' => 'Detail penuh tentang Paket 3...'],
        ];

        if (!array_key_exists((int)$id, $detailData)) {
            abort(404);
        }

        $package = $detailData[(int)$id];
        $package['id'] = $id; 

        return view('landing.package-detail', compact('package')); 
    }
}