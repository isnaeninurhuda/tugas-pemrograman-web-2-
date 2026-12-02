<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Toko;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KaryawanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('karyawan.index', [
            'title'     => 'Data Karyawan',
            'karyawans' => Karyawan::with('toko')->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('karyawan.create', [
            'title' => 'Tambah Data Karyawan',
            'tokos' => Toko::orderBy('nama')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'toko_id'       => 'required|exists:tokos,id',
            'nama'          => 'required|string|max:255',
            'nip'           => 'required|string|max:30|unique:karyawans,nip',
            'email'         => 'required|email|max:255',
            'telepon'       => 'required|string|max:20',
            'jabatan'       => 'required|string|max:100',
            'gaji'          => 'required|integer|min:0',
            'tanggal_masuk' => 'required|date',
        ], [
            'toko_id.required'       => 'Toko wajib dipilih.',
            'toko_id.exists'         => 'Toko yang dipilih tidak valid.',
            'nama.required'          => 'Nama karyawan wajib diisi.',
            'nip.required'           => 'NIP wajib diisi.',
            'nip.unique'             => 'NIP sudah digunakan.',
            'email.required'         => 'Email wajib diisi.',
            'email.email'            => 'Format email tidak valid.',
            'telepon.required'       => 'Telepon wajib diisi.',
            'jabatan.required'       => 'Jabatan wajib diisi.',
            'gaji.required'          => 'Gaji wajib diisi.',
            'gaji.integer'           => 'Gaji harus berupa angka bulat.',
            'gaji.min'               => 'Gaji tidak boleh kurang dari 0.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.date'     => 'Tanggal masuk tidak valid.',
        ]);

        Karyawan::create($validated);

        return to_route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Karyawan $karyawan)
    {
        return view('karyawan.show', [
            'title'    => 'Detail Karyawan',
            'karyawan' => $karyawan->load('toko'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Karyawan $karyawan)
    {
        return view('karyawan.edit', [
            'title'    => 'Edit Data Karyawan',
            'karyawan' => $karyawan,
            'tokos'    => Toko::orderBy('nama')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Karyawan $karyawan)
    {
        $validated = $request->validate([
            'toko_id'       => 'required|exists:tokos,id',
            'nama'          => 'required|string|max:255',
            'nip'           => ['required', 'string', 'max:30', Rule::unique('karyawans', 'nip')->ignore($karyawan->id)],
            'email'         => 'required|email|max:255',
            'telepon'       => 'required|string|max:20',
            'jabatan'       => 'required|string|max:100',
            'gaji'          => 'required|integer|min:0',
            'tanggal_masuk' => 'required|date',
        ], [
            'toko_id.required'       => 'Toko wajib dipilih.',
            'toko_id.exists'         => 'Toko yang dipilih tidak valid.',
            'nama.required'          => 'Nama karyawan wajib diisi.',
            'nip.required'           => 'NIP wajib diisi.',
            'nip.unique'             => 'NIP sudah digunakan.',
            'email.required'         => 'Email wajib diisi.',
            'email.email'            => 'Format email tidak valid.',
            'telepon.required'       => 'Telepon wajib diisi.',
            'jabatan.required'       => 'Jabatan wajib diisi.',
            'gaji.required'          => 'Gaji wajib diisi.',
            'gaji.integer'           => 'Gaji harus berupa angka bulat.',
            'gaji.min'               => 'Gaji tidak boleh kurang dari 0.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.date'     => 'Tanggal masuk tidak valid.',
        ]);

        $karyawan->update($validated);

        return to_route('karyawan.index')->with('success', 'Karyawan berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Karyawan $karyawan)
    {
        $karyawan->delete();

        return to_route('karyawan.index')->with('success', 'Karyawan berhasil dihapus.');
    }
}
