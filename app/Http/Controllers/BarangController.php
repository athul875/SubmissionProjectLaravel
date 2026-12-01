<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request -> validate([
            'kode_barang' => 'required|string|max:10|unique:barang,kode_barang',
            'nama_barang' => 'required|string|max:100',
            'kategori_barang' => 'required|string',
            'status' => 'required|string',
        ]);

        Barang::create([
            'kode_barang' => $request -> kode_barang,
            'nama_barang' => $request -> nama_barang,
            'kategori_barang' => $request -> kategori_barang,
            'status' => $request -> status,
        ]);

        return redirect()->route('barang.index')->with('success', 'Data Barang Berhasil Ditambahkan.');
    }
}
