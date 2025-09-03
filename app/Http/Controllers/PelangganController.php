<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    // ✅ Menampilkan semua data pelanggan
    public function index()
    {
        $pelanggans = Pelanggan::paginate(10);
        return view('pelanggan.index', compact('pelanggans'));
    }

    // ✅ Menampilkan form tambah pelanggan
    public function create()
    {
        return view('pelanggan.create');
    }

    // ✅ Menyimpan data pelanggan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => ['required', 'max:100'],
            'alamat' => ['nullable', 'max:500'],
            'nomor_tlp' => ['nullable', 'max:14']
        ]);

        Pelanggan::create($request->all());

        return redirect()->route('pelanggan.index')->with('store', 'success');
    }

    // ✅ Menampilkan form edit pelanggan
    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', [
            'pelanggan' => $pelanggan
        ]);
    }

    // ✅ Mengupdate data pelanggan
    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'nama' => ['required', 'max:100'],
            'alamat' => ['nullable', 'max:500'],
            'nomor_tlp' => ['nullable', 'max:14']
        ]);

        $pelanggan->update($request->all());

        return redirect()->route('pelanggan.index')->with('update', 'success');
    }

    // ✅ Menghapus pelanggan
    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        return back()->with('destroy', 'success');
    }

    // Tidak digunakan
    public function show(Pelanggan $pelanggan)
    {
        abort(404);
    }
}
