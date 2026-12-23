<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokter;

class DokterControllers extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');  // Get the search query

        $dktr = Dokter::when($search, function ($query) use ($search) {
            return $query->where('namaDokter', 'like', "%{$search}%")
                         ->orWhere('spesialisasi', 'like', "%{$search}%");
        })->orderBy('id', 'desc')->paginate(5);

        return view('dktr.index', compact('dktr', 'search'))->with('i', (request()->input('page', 1) - 1) * 5);
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $ruangan = \App\Models\Ruangan::all(); // Ambil semua ruangan
    return view('dktr.create', compact('ruangan'));
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'idDokter' => 'required',
            'namaDokter' => 'required',
            'tanggalLahir' => 'required',
            'spesialisasi' => 'required',
            'lokasiPraktik' => 'required|exists:ruangans,namaRuangan', // Validasi hanya menerima ruangan yang ada
            'jamPraktik' => 'required',
        ]);


        Dokter::create($request->all());
        return redirect()->route('dktr.index')->with('succes', 'Data Berhasil di Input');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Mencari dokter berdasarkan ID
        $dktr = Dokter::findOrFail($id);
        return view('dktr.show', compact('dktr'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $dktr = Dokter::findOrFail($id);
        $ruangan = \App\Models\Ruangan::all(); // Ambil semua ruangan
        return view('dktr.edit', compact('dktr', 'ruangan'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'idDokter' => 'required',
            'namaDokter' => 'required',
            'tanggalLahir' => 'required',
            'spesialisasi' => 'required',
            'lokasiPraktik' => 'required|exists:ruangans,namaRuangan', // Validasi hanya menerima ruangan yang ada
            'jamPraktik' => 'required',
        ]);


        // Mencari dokter berdasarkan ID
        $dktr = Dokter::findOrFail($id);

        // Melakukan update pada data dokter
        $dktr->update($request->all());

        return redirect()->route('dktr.index')->with('succes', 'Dokter Berhasil di Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Mencari dokter berdasarkan ID
        $dktr = Dokter::findOrFail($id);

        // Menghapus data dokter
        $dktr->delete();

        return redirect()->route('dktr.index')->with('succes', 'Dokter Berhasil di Hapus');
    }
}
