<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ruangan;

class RuanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     public function index(Request $request)
     {
         $query = Ruangan::query();

         if ($request->has('search')) {
             $search = $request->input('search');
             $query->where('namaRuangan', 'LIKE', "%{$search}%")
                   ->orWhere('kodeRuangan', 'LIKE', "%{$search}%")
                   ->orWhere('lokasi', 'LIKE', "%{$search}%");
         }

         $ruangan = $query->paginate(10);

         return view('ruangan.index', compact('ruangan'));
     }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ruangan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kodeRuangan' => 'required|unique:ruangans',
            'namaRuangan' => 'required',
            'dayaTampung' => 'required|integer',
            'lokasi' => 'required',
        ]);

        Ruangan::create($request->all());
        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Mencari ruangan berdasarkan ID
        $ruangan = Ruangan::findOrFail($id);
        return view('ruangan.show', compact('ruangan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Mencari ruangan berdasarkan ID
        $ruangan = Ruangan::findOrFail($id);
        return view('ruangan.edit', compact('ruangan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kodeRuangan' => 'required|unique:ruangans,kodeRuangan,' . $id,
            'namaRuangan' => 'required',
            'dayaTampung' => 'required|integer',
            'lokasi' => 'required',
        ]);

        // Mencari ruangan berdasarkan ID
        $ruangan = Ruangan::findOrFail($id);

        // Melakukan update pada data ruangan
        $ruangan->update($request->all());

        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Mencari ruangan berdasarkan ID
        $ruangan = Ruangan::findOrFail($id);

        // Menghapus data ruangan
        $ruangan->delete();

        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil dihapus');
    }


}
