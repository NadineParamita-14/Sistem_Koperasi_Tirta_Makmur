<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShuPeriod;

class ShuController extends Controller
{
    public function index()
    {
        // Menampilkan data ke halaman kelola_shu.blade.php
        $shuPeriods = ShuPeriod::orderBy('tahun', 'desc')->get();
        return view('admin.kelola_shu', compact('shuPeriods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer',
            'total_shu_setahun' => 'required|numeric',
            'total_jasa_simpanan_all' => 'required|numeric',
            'total_jasa_pinjaman_all' => 'required|numeric',
        ]);

        // Alur: Ambil 20% dari Total SHU untuk dibagikan
        $jatahAnggota = $request->total_shu_setahun * 0.20;

        // Hitung Koefisien (Desimal)
        $koefSimpanan = $request->total_jasa_simpanan_all > 0 
            ? ($jatahAnggota / $request->total_jasa_simpanan_all) : 0;
        
        $koefPinjaman = $request->total_jasa_pinjaman_all > 0 
            ? ($jatahAnggota / $request->total_jasa_pinjaman_all) : 0;

        \App\Models\ShuPeriod::create([
            'tahun' => $request->tahun,
            'total_shu_setahun' => $request->total_shu_setahun,
            'total_jasa_simpanan_all' => $request->total_jasa_simpanan_all,
            'total_jasa_pinjaman_all' => $request->total_jasa_pinjaman_all,
            'koefisien_simpanan' => $koefSimpanan,
            'koefisien_pinjaman' => $koefPinjaman,
        ]);

        return back()->with('status', 'Periode SHU berhasil disimpan!');
    }
}