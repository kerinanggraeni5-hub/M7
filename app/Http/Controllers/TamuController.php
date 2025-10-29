<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
     //tampilkan form input
    public function formTamu()
    {
        return view('formTamu');
    }

    //simpan data dari form
    public function simpanTamu(Request $request)
    {
        Tamu::create([
            'namatamu' => $request->namatamu,
            'nomorkamar' => $request->nomorkamar,
            'checkin' => $request->checkin,
            'checkout'=> $request->checkout,
            'statuspembayaran'=> $request->statuspembayaran,
        ]);

        return "Data tamu berhasil disimpan!";
    }

    //tampilkan daftar tamu
    public function daftarTamu()
    {
        $data = Tamu::all();
        return view('tamu', ['tamu' => $data]);
    }
}
