<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::all();
        $title = 'Transaksi';
        return view('transaksi.index', compact('transaksi', 'title'));
    }
}
