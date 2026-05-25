<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FakturItem extends Model
{
    use HasFactory;

    protected $table = 'faktur_items';

    protected $fillable = [
        'faktur_id',
        'barang_id',
        'nama_barang',
        'kategori_barang',
        'harga_satuan',
        'kuantitas',
        'subtotal',
    ];

    public function faktur()
    {
        return $this->belongsTo(Faktur::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}