<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Obat::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_obat', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('satuan', 'like', "%{$search}%");
            });
        }

        // Filter Kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter Satuan
        if ($request->filled('satuan')) {
            $query->where('satuan', $request->satuan);
        }

        $obats = $query->latest()->paginate(15)->withQueryString();

        return view('obat.index', compact('obats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $obats = Obat::all();

        return view('obat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|unique:obats,nama_obat',
            'kategori' => 'required', 
            'jumlah_stok' => 'required',
            'satuan' => 'required',
            'tanggal_kadaluarsa' => 'required',
            'gambar'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('obat-images', 'public');
        }

        Obat::create($validated);

        return redirect()->route('obat.index')
            ->with('success', 'Obat created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|unique:obats,nama_obat,' . $obat->id,    
            'kategori' => 'required', 
            'jumlah_stok' => 'required',
            'satuan' => 'required',
            'tanggal_kadaluarsa' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('obat-images', 'public');
        }

        $obat->update($validated);

        return redirect()->route('obat.index')
            ->with('success', 'Obat updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Obat $obat)
    {
        if ($obat->kunjungans()->exists()) {
            return redirect()->route('obat.index')
                ->with('error_popup', 'Obat tidak dapat dihapus karena sedang digunakan dalam data kunjungan.');
        }

        try {
            $obat->delete();
            return redirect()->route('obat.index')
                ->with('success', 'Obat deleted successfully.');
        } catch (QueryException $e) {
            return redirect()->route('obat.index')
                ->with('error_popup', 'Obat tidak dapat dihapus karena sedang digunakan dalam data kunjungan.');
        }
    }
}
