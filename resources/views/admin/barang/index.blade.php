<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Daftar Barang</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body style="background-image: url('{{ asset('assets/unduhan.gif') }}'); background-repeat: no-repeat; background-size: cover; min-height: 100vh;">

<div class="container card mt-4" style="background: rgba(255,255,255,0.5); border-radius: 20px; max-width: 1100px;">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 style="font-family: 'Press Start 2P', cursive; font-size: 14px;">DAFTAR BARANG</h4>
            <div>
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary btn-sm mr-2">Kelola Kategori</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-light" style="border-radius: 20px; overflow: hidden;">
            <thead class="thead-dark">
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barang as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($item->foto_barang)
                                <img src="{{ asset('storage/' . $item->foto_barang) }}" width="60" height="60" style="object-fit:cover; border-radius:8px;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>Rp. {{ number_format($item->harga_barang, 0, ',', '.') }}</td>
                        <td>
                            @if ($item->isHabis())
                                <span class="badge badge-danger">Habis</span>
                            @else
                                {{ $item->jumlah_barang }}
                            @endif
                        </td>
                        <td style="text-align:center;">
                            <a href="{{ route('admin.barang.edit', $item->id) }}"
                                style="display:inline-block; width:80px; height:60px;
                                background: url('{{ asset('assets/button_edit.png') }}') no-repeat center;
                                background-size: contain;">
                            </a>
                            <form action="{{ route('admin.barang.destroy', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('Yakin hapus barang ini?')"
                                    style="width:80px; height:60px;
                                    background: url('{{ asset('assets/button_delete.png') }}') no-repeat center;
                                    background-size: contain; border:none; cursor:pointer;">
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada barang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $barang->links() }}

        <div style="display: flex; align-items: center; margin-top: -20px; margin-left: -20px;">
            <a href="{{ route('admin.barang.create') }}"
                style="background: url('{{ asset('assets/button_add.png') }}') no-repeat center;
                background-size: contain; width: 200px; height: 150px; display: block; margin-right: -50px;">
            </a>
        </div>

    </div>
</div>
</body>
</html>