<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body style="background-image: url('{{ asset('assets/unduhan.gif') }}'); background-repeat: no-repeat; background-size: cover; min-height: 100vh;">

<div class="container mt-4" style="max-width: 700px;">
    <div class="card shadow" style="background: rgba(255,255,255,0.5); border-radius: 20px;">
        <div class="card-body p-4">
            <h4 class="mb-4 text-center" style="font-family: 'Press Start 2P', cursive; font-size: 13px;">DETAIL BARANG</h4>

            <table class="table table-borderless">
                <tr>
                    <th width="35%">Kategori</th>
                    <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nama Barang</th>
                    <td>{{ $barang->nama_barang }}</td>
                </tr>
                <tr>
                    <th>Harga</th>
                    <td>Rp. {{ number_format($barang->harga_barang, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Jumlah</th>
                    <td>
                        @if ($barang->isHabis())
                            <span class="badge badge-danger">Habis</span>
                        @else
                            {{ $barang->jumlah_barang }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Foto</th>
                    <td>
                        @if ($barang->foto_barang)
                            <img src="{{ asset('storage/' . $barang->foto_barang) }}" width="150" height="150"
                                style="object-fit:cover; border-radius:10px;">
                        @else
                            <span class="text-muted">Tidak ada foto</span>
                        @endif
                    </td>
                </tr>
            </table>

            <div style="display: flex; justify-content: center; align-items: center; margin-top: 10px;">
                <a href="{{ route('admin.barang.edit', $barang->id) }}"
                    style="width: 200px; height: 150px;
                    background: url('{{ asset('assets/button_edit.png') }}') no-repeat center;
                    background-size: contain; display: inline-block; margin-right: -40px;">
                </a>
                <a href="{{ route('admin.barang.index') }}"
                    style="width: 200px; height: 150px;
                    background: url('{{ asset('assets/button_back.png') }}') no-repeat center;
                    background-size: contain; display: inline-block;">
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>