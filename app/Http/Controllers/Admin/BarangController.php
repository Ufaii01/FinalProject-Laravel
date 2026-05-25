<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\KategoriBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::with('kategori')->latest()->paginate(10);
        return view('admin.barang.index', compact('barang'));
    }

    public function create()
    {
        $kategoris = KategoriBarang::all();
        return view('admin.barang.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id'   => ['required', 'exists:kategori_barang,id'],
            'nama_barang'   => ['required', 'string', 'min:5', 'max:80'],
            'harga_barang'  => ['required', 'integer', 'min:0'],
            'jumlah_barang' => ['required', 'integer', 'min:0'],
            'foto_barang'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'kategori_id.required'   => 'Kategori barang wajib dipilih.',
            'kategori_id.exists'     => 'Kategori tidak ditemukan.',
            'nama_barang.required'   => 'Nama barang wajib diisi.',
            'nama_barang.min'        => 'Nama barang minimal 5 huruf.',
            'nama_barang.max'        => 'Nama barang maksimal 80 huruf.',
            'harga_barang.required'  => 'Harga barang wajib diisi.',
            'harga_barang.integer'   => 'Harga barang harus berupa angka.',
            'jumlah_barang.required' => 'Jumlah barang wajib diisi.',
            'jumlah_barang.integer'  => 'Jumlah barang harus berupa angka.',
            'foto_barang.image'      => 'File harus berupa gambar.',
            'foto_barang.max'        => 'Ukuran gambar maksimal 2MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_barang')) {
            $fotoPath = $request->file('foto_barang')->store('barang', 'public');
        }

        Barang::create([
            'kategori_id'   => $validated['kategori_id'],
            'nama_barang'   => $validated['nama_barang'],
            'harga_barang'  => $validated['harga_barang'],
            'jumlah_barang' => $validated['jumlah_barang'],
            'foto_barang'   => $fotoPath,
        ]);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Barang $barang)
    {
        $barang->load('kategori');
        return view('admin.barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        $kategoris = KategoriBarang::all();
        return view('admin.barang.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kategori_id'   => ['required', 'exists:kategori_barang,id'],
            'nama_barang'   => ['required', 'string', 'min:5', 'max:80'],
            'harga_barang'  => ['required', 'integer', 'min:0'],
            'jumlah_barang' => ['required', 'integer', 'min:0'],
            'foto_barang'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'kategori_id.required'   => 'Kategori barang wajib dipilih.',
            'nama_barang.required'   => 'Nama barang wajib diisi.',
            'nama_barang.min'        => 'Nama barang minimal 5 huruf.',
            'nama_barang.max'        => 'Nama barang maksimal 80 huruf.',
            'harga_barang.required'  => 'Harga barang wajib diisi.',
            'harga_barang.integer'   => 'Harga barang harus berupa angka.',
            'jumlah_barang.required' => 'Jumlah barang wajib diisi.',
            'jumlah_barang.integer'  => 'Jumlah barang harus berupa angka.',
        ]);

        $fotoPath = $barang->foto_barang;

        if ($request->hasFile('foto_barang')) {
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('foto_barang')->store('barang', 'public');
        }

        $barang->update([
            'kategori_id'   => $validated['kategori_id'],
            'nama_barang'   => $validated['nama_barang'],
            'harga_barang'  => $validated['harga_barang'],
            'jumlah_barang' => $validated['jumlah_barang'],
            'foto_barang'   => $fotoPath,
        ]);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->foto_barang) {
            Storage::disk('public')->delete($barang->foto_barang);
        }

        $barang->delete();

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}