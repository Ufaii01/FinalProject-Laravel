<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Faktur;
use App\Models\FakturItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FakturController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        $total = collect($cart)->sum('subtotal');

        return view('user.faktur.index', compact('cart', 'total'));
    }

    public function addToCart(Request $request, Barang $barang)
    {
        $request->validate([
            'kuantitas' => ['required', 'integer', 'min:1'],
        ], [
            'kuantitas.required' => 'Kuantitas wajib diisi.',
            'kuantitas.min'      => 'Kuantitas minimal 1.',
        ]);

        $kuantitas = (int) $request->kuantitas;

        if ($barang->isHabis()) {
            return back()->with('error', 'Barang sudah habis, silakan tunggu hingga barang di-restock ulang.');
        }

        if ($kuantitas > $barang->jumlah_barang) {
            return back()->with('error', "Stok barang tidak cukup. Stok tersedia: {$barang->jumlah_barang}.");
        }

        $cart = session()->get('cart', []);
        $key  = 'barang_' . $barang->id;

        if (isset($cart[$key])) {
            $newQty = $cart[$key]['kuantitas'] + $kuantitas;
            if ($newQty > $barang->jumlah_barang) {
                return back()->with('error', "Total kuantitas melebihi stok. Stok tersedia: {$barang->jumlah_barang}.");
            }
            $cart[$key]['kuantitas'] = $newQty;
            $cart[$key]['subtotal']  = $cart[$key]['harga_satuan'] * $newQty;
        } else {
            $cart[$key] = [
                'barang_id'      => $barang->id,
                'nama_barang'    => $barang->nama_barang,
                'kategori_barang'=> $barang->kategori->nama_kategori,
                'harga_satuan'   => $barang->harga_barang,
                'kuantitas'      => $kuantitas,
                'subtotal'       => $barang->harga_barang * $kuantitas,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('user.faktur.index')
            ->with('success', 'Barang berhasil ditambahkan ke faktur.');
    }

    public function updateCart(Request $request, $key)
    {
        $request->validate([
            'kuantitas' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$key])) {
            return back()->with('error', 'Item tidak ditemukan.');
        }

        $barang = Barang::find($cart[$key]['barang_id']);

        if (!$barang || $barang->isHabis()) {
            return back()->with('error', 'Barang sudah habis, silakan tunggu hingga barang di-restock ulang.');
        }

        $kuantitas = (int) $request->kuantitas;

        if ($kuantitas > $barang->jumlah_barang) {
            return back()->with('error', "Stok barang tidak cukup. Stok tersedia: {$barang->jumlah_barang}.");
        }

        $cart[$key]['kuantitas'] = $kuantitas;
        $cart[$key]['subtotal']  = $cart[$key]['harga_satuan'] * $kuantitas;

        session()->put('cart', $cart);

        return back()->with('success', 'Kuantitas berhasil diperbarui.');
    }

    public function removeFromCart($key)
    {
        $cart = session()->get('cart', []);
        unset($cart[$key]);
        session()->put('cart', $cart);

        return back()->with('success', 'Barang berhasil dihapus dari faktur.');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('user.faktur.index')
                ->with('error', 'Keranjang kosong. Tambahkan barang terlebih dahulu.');
        }

        $total = collect($cart)->sum('subtotal');

        return view('user.faktur.checkout', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alamat_pengiriman' => ['required', 'string', 'min:10', 'max:100'],
            'kode_pos'          => ['required', 'string', 'regex:/^\d{5}$/'],
        ], [
            'alamat_pengiriman.required' => 'Alamat pengiriman wajib diisi.',
            'alamat_pengiriman.min'      => 'Alamat pengiriman minimal 10 karakter.',
            'alamat_pengiriman.max'      => 'Alamat pengiriman maksimal 100 karakter.',
            'kode_pos.required'          => 'Kode pos wajib diisi.',
            'kode_pos.regex'             => 'Kode pos harus 5 digit angka.',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('user.faktur.index')
                ->with('error', 'Keranjang kosong.');
        }

        foreach ($cart as $item) {
            $barang = Barang::find($item['barang_id']);
            if (!$barang || $barang->isHabis()) {
                return back()->with('error', "Barang \"{$item['nama_barang']}\" sudah habis, silakan tunggu hingga barang di-restock ulang.");
            }
            if ($item['kuantitas'] > $barang->jumlah_barang) {
                return back()->with('error', "Stok \"{$item['nama_barang']}\" tidak cukup. Stok tersedia: {$barang->jumlah_barang}.");
            }
        }

        DB::transaction(function () use ($request, $cart) {
            $total = collect($cart)->sum('subtotal');

            $faktur = Faktur::create([
                'nomor_invoice'     => Faktur::generateNomorInvoice(),
                'user_id'           => Auth::id(),
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'kode_pos'          => $request->kode_pos,
                'total_harga'       => $total,
            ]);

            foreach ($cart as $item) {
                FakturItem::create([
                    'faktur_id'       => $faktur->id,
                    'barang_id'       => $item['barang_id'],
                    'nama_barang'     => $item['nama_barang'],
                    'kategori_barang' => $item['kategori_barang'],
                    'harga_satuan'    => $item['harga_satuan'],
                    'kuantitas'       => $item['kuantitas'],
                    'subtotal'        => $item['subtotal'],
                ]);

                Barang::where('id', $item['barang_id'])
                    ->decrement('jumlah_barang', $item['kuantitas']);
            }

            session()->forget('cart');
            session()->put('last_faktur_id', $faktur->id);
        });

        return redirect()->route('user.faktur.print', session('last_faktur_id'))
            ->with('success', 'Faktur berhasil disimpan.');
    }

    public function print(Faktur $faktur)
    {
        if ($faktur->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $faktur->load(['user', 'items']);

        return view('user.faktur.print', compact('faktur'));
    }

    public function history()
    {
        $fakturs = Faktur::where('user_id', Auth::id())
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('user.faktur.history', compact('fakturs'));
    }
}