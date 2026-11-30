<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Obat;

class KunjunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kunjungans = Kunjungan::with('siswa', 'obat')->latest()->get();
        return view('kunjungan.index', compact('kunjungans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswas = Siswa::all();
        $obats = Obat::all();

        return view('kunjungan.create', compact('siswas', 'obats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'obat_id' => 'required|exists:obats,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string|max:500',
            'jumlah_obat' => 'required|integer|min:1',
        ]);

        Kunjungan::create($validated);
        Obat::find($request->obat_id)->decrement('jumlah_stok', $request->jumlah_obat);

        return redirect()->route('kunjungan.index')
            ->with('success', 'Kunjungan created successfully.');
    }

    /**
     * Display the specified resource.
     */
    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(Kunjungan $kunjungan)
    // {
    //     $kunjungans = Kunjungan::findorfail($kunjungan->id);
    //     $siswas = Siswa::all();
    //     $obats = Obat::all();

    //     return view('kunjungan.edit', compact('kunjungans', 'siswas', 'obats'));
    public function edit(Kunjungan $kunjungan) {
    $siswas = Siswa::all();
    $obats = Obat::all();
    return view('kunjungan.edit', compact('kunjungan', 'siswas', 'obats'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'obat_id' => 'required|exists:obats,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string|max:500',
            'jumlah_obat' => 'required|integer|min:1',
        ]);

        $kunjungan->update($validated);

        return redirect()->route('kunjungan.index')
            ->with('success', 'Kunjungan updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();
        return redirect()->route('kunjungan.index')
            ->with('success', 'Kunjungan deleted successfully.');
    }
}
