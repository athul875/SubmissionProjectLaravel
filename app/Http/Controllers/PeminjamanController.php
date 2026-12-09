<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;
use Dflydev\DotAccessData\Data;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function inner()
    {
        $data = Peminjaman::join('anggotas', 'anggotas.id', '=', 'peminjamans.anggota_id')
        ->join('bukus', 'bukus.id', '=', 'peminjamans.buku_id')->select('anggotas.nama', 'bukus.judul', 'peminjamans.tanggal_pinjam')
        ->get();
        return view('join.inner', compact('data'));
    }

    public function left()
    {
        $data = Anggota::leftJoin('peminjamans', 'anggotas.id', '=', 'peminjamans.anggota_id')
        ->select('anggotas.nama', 'peminjamans.tanggal_pinjam')->get();
        return view('join.left', compact('data'));
    }

    public function relasi()
    {
        $data = Peminjaman::with(['anggota', 'buku'])->get();
        return view('join.relasi', compact('data'));
    }
    public function aktif()
    {
        $data = Anggota::has('peminjaman')->get();
        return view('join.aktif', compact('data'));
    }

    public function jumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();
        return view('join.jumlah', compact('data'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Peminjaman $pemunjaman)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Peminjaman $pemunjaman)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Peminjaman $pemunjaman)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Peminjaman $pemunjaman)
    {
        //
    }
}
