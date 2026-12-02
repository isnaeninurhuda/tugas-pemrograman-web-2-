<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Toko;

class Tokocontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('toko.index', [
            'title' => 'Data Toko',
            'tokos' => Toko::withCount('karyawans')->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('toko.create', [
            'title' => 'Tambah Data Toko',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'    => 'required|string|max:255',
            'kota'    => 'required|string|max:255',
            'alamat'  => 'required|string',
            'telepon' => 'required|string|max:20',
            'email'   => 'required|email|max:255',
        ], [
            'nama.required'    => 'Nama toko wajib diisi.',
            'kota.required'    => 'Kota wajib diisi.',
            'alamat.required'  => 'Alamat wajib diisi.',
            'telepon.required' => 'Telepon wajib diisi.',
            'telepon.max'      => 'Telepon maksimal 20 karakter.',
            'email.required'   => 'Email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
        ]);

        Toko::create($validated);

        return to_route('toko.index')->with('success', 'Toko berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Toko $toko)
    {
        return view('toko.show', [
            'title' => 'Detail Toko',
            'toko'  => $toko->load('karyawans'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Toko $toko)
    {
        return view('toko.edit', [
            'title' => 'Edit Data Toko',
            'toko'  => $toko,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Toko $toko)
    {
        $validated = $request->validate([
            'nama'    => 'required|string|max:255',
            'kota'    => 'required|string|max:255',
            'alamat'  => 'required|string',
            'telepon' => 'required|string|max:20',
            'email'   => 'required|email|max:255',
        ], [
            'nama.required'    => 'Nama toko wajib diisi.',
            'kota.required'    => 'Kota wajib diisi.',
            'alamat.required'  => 'Alamat wajib diisi.',
            'telepon.required' => 'Telepon wajib diisi.',
            'telepon.max'      => 'Telepon maksimal 20 karakter.',
            'email.required'   => 'Email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
        ]);

        $toko->update($validated);

        return to_route('toko.index')->with('success', 'Toko berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Toko $toko)
    {
        $toko->delete();

        return to_route('toko.index')->with('success', 'Toko berhasil dihapus.');
    }
}
