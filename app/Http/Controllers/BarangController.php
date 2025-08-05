<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        $title = 'Daftar Barang';
        return view('barang.index', compact('barang', 'title'));
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'Kode_Barang' => 'required|unique:barang',
            'Nama_Barang' => 'required',
            'Harga' => 'required|integer|min:0',
        ]);

        Barang::create([
            'Kode_Barang' => $request->Kode_Barang,
            'Nama_Barang' => $request->Nama_Barang,
            'Harga' => $request->Harga,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }
}
