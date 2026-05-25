<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\KategoriBarang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        $barang    = $query->latest()->paginate(12);
        $kategoris = KategoriBarang::all();

        return view('user.barang.index', compact('barang', 'kategoris'));
    }

    public function show(Barang $barang)
    {
        $barang->load('kategori');
        return view('user.barang.show', compact('barang'));
    }
}