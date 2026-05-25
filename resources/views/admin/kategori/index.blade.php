<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kategori</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body style="background-image: url('{{ asset('assets/unduhan.gif') }}'); background-repeat: no-repeat; background-size: cover; min-height: 100vh;">

<div class="container card mt-4" style="background: rgba(255,255,255,0.5); border-radius: 20px; max-width: 800px;">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 style="font-family: 'Press Start 2P', cursive; font-size: 13px;">KATEGORI BARANG</h4>
            <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary btn-sm">Kembali ke Barang</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-light" style="border-radius: 20px; overflow: hidden;">
            <thead class="thead-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Barang</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategoris as $kategori)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $kategori->nama_kategori }}</td>
                        <td>{{ $kategori->barang_count }}</td>
                        <td style="text-align:center;">
                            <a href="{{ route('admin.kategori.edit', $kategori->id) }}"
                                style="display:inline-block; width:80px; height:60px;
                                background: url('{{ asset('assets/button_edit.png') }}') no-repeat center;
                                background-size: contain;">
                            </a>
                            <form action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('Yakin hapus kategori ini?')"
                                    style="width:80px; height:60px;
                                    background: url('{{ asset('assets/button_delete.png') }}') no-repeat center;
                                    background-size: contain; border:none; cursor:pointer;">
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $kategoris->links() }}

        <div style="display: flex; align-items: center; margin-top: -20px; margin-left: -20px;">
            <a href="{{ route('admin.kategori.create') }}"
                style="background: url('{{ asset('assets/button_add.png') }}') no-repeat center;
                background-size: contain; width: 200px; height: 150px; display: block;">
            </a>
        </div>
    </div>
</div>
</body>
</html>