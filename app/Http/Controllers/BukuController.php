<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buku = Buku::all();
        return view("buku.index", compact("buku"));
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // ini buat validasi request saat ngirim
        $validate = $request->validate([
            'judul' => 'required|min:3', // wajib minimal 3 kata 
            'pengarang' => 'required|min:3',// wajib minimal 3 kata
            'tahun_terbit' => 'required|digits:4',// wajib di isi minial 4
            ]);
            // saat membuat buku
            Buku::create($validate);
            // atau mengembalikan ke route browser, dengan message buku berhasil di tambahkan
            return redirect()->route('buku.index')->with('success', 'buku berhasil di tambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $buku = Buku::all();
        $bukuDetail = Buku::findOrFail($id);
        return view("buku.index", compact("buku", 'bukuDetail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validate = $request->validate([
            'judul' => 'required|min:3', 
            'pengarang' => 'required|min:3',
            'tahun_terbit' => 'required|digits:4',
            ]);
            
            Buku::where('id', $id)->update(($validate));
            return redirect()->route('buku.index')->with('success', 'buku berhasil di Perbaharui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $bukuDetail = Buku::findOrFail($id);
        $bukuDetail->delete();
        return redirect()->route('buku.index')->with('success', 'buku berhasil di hapus');
    }
}
