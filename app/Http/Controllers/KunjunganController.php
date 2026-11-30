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
    public function index(Request $request)
    {
        $query = Kunjungan::with('siswa', 'obat');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('siswa', function($sq) use ($search) {
                    $sq->where('nama', 'like', "%{$search}%")
                       ->orWhere('kelas', 'like', "%{$search}%");
                })
                ->orWhereHas('obat', function($oq) use ($search) {
                    $oq->where('nama_obat', 'like', "%{$search}%");
                })
                ->orWhere('keluhan', 'like', "%{$search}%");
            });
        }

        // Filter Tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_kunjungan', $request->tanggal);
        }

        // Filter Siswa
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        // Filter Obat
        if ($request->filled('obat_id')) {
            $query->where('obat_id', $request->obat_id);
        }

        $kunjungans = $query->latest()->paginate(15)->withQueryString();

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

        $obat = Obat::findOrFail($validated['obat_id']);

        if ($obat->jumlah_stok < $validated['jumlah_obat']) {
            return back()->withErrors(['jumlah_obat' => 'Stok tidak mencukupi. Tersedia: ' . $obat->jumlah_stok]);
        }

        Kunjungan::create($validated);
        $obat->decrement('jumlah_stok', $validated['jumlah_obat']);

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

         $oldJumlah = $kunjungan->jumlah_obat;
        $oldObatId = $kunjungan->obat_id;
        $newObatId = $validated['obat_id'];
        $newJumlah = $validated['jumlah_obat'];

        
        if ($oldObatId === $newObatId) {
            $diff = $newJumlah - $oldJumlah;
            $obat = Obat::findOrFail($newObatId);
            
            if ($diff > 0 && $obat->jumlah_stok < $diff) {
                return back()->withErrors(['jumlah_obat' => 'Stok tidak mencukupi. Tersedia: ' . $obat->jumlah_stok]);
            }
            
            $obat->decrement('jumlah_stok', $diff);
        } else {
            $oldObat = Obat::findOrFail($oldObatId);
            $newObat = Obat::findOrFail($newObatId);
            
            if ($newObat->jumlah_stok < $newJumlah) {
                return back()->withErrors(['jumlah_obat' => 'Stok obat baru tidak mencukupi. Tersedia: ' . $newObat->jumlah_stok]);
            }
            
            $oldObat->increment('jumlah_stok', $oldJumlah);
            $newObat->decrement('jumlah_stok', $newJumlah);
        }

        $kunjungan->update($validated);

        return redirect()->route('kunjungan.index')
            ->with('success', 'Kunjungan updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kunjungan $kunjungan)
    {
        Obat::find($kunjungan->obat_id)->increment('jumlah_stok', $kunjungan->jumlah_obat);
        $kunjungan->delete();
        return redirect()->route('kunjungan.index')
            ->with('success', 'Kunjungan deleted successfully.');
    }
}
