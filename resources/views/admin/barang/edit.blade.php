<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body style="background-image: url('{{ asset('assets/unduhan.gif') }}'); background-repeat: no-repeat; background-size: cover; min-height: 100vh;">

<div class="container mt-4" style="max-width: 700px;">
    <div class="card shadow" style="background: rgba(255,255,255,0.5); border-radius: 20px;">
        <div class="card-body p-4">
            <h4 class="mb-4 text-center" style="font-family: 'Press Start 2P', cursive; font-size: 13px;">EDIT BARANG</h4>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Kategori Barang</label>
                    <select class="form-control @error('kategori_id') is-invalid @enderror" name="kategori_id">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $barang->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" class="form-control @error('nama_barang') is-invalid @enderror"
                        name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}">
                    @error('nama_barang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Harga Barang</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp.</span>
                        </div>
                        <input type="number" class="form-control @error('harga_barang') is-invalid @enderror"
                            name="harga_barang" value="{{ old('harga_barang', $barang->harga_barang) }}" min="0">
                    </div>
                    @error('harga_barang')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Jumlah Barang</label>
                    <input type="number" class="form-control @error('jumlah_barang') is-invalid @enderror"
                        name="jumlah_barang" value="{{ old('jumlah_barang', $barang->jumlah_barang) }}" min="0">
                    @error('jumlah_barang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Foto Barang</label>
                    @if ($barang->foto_barang)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $barang->foto_barang) }}" width="100" height="100"
                                style="object-fit:cover; border-radius:8px;">
                            <small class="d-block text-muted mt-1">Foto saat ini. Upload baru untuk mengganti.</small>
                        </div>
                    @endif
                    <input type="file" class="form-control-file @error('foto_barang') is-invalid @enderror"
                        name="foto_barang" accept="image/*">
                    @error('foto_barang')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display: flex; justify-content: center; align-items: center; margin-top: 10px;">
                    <button type="submit"
                        style="width: 200px; height: 150px;
                        background: url('{{ asset('assets/button_save.png') }}') no-repeat center;
                        background-size: contain; border: none; cursor: pointer;
                        background-color: transparent; margin-right: -40px;">
                    </button>
                    <a href="{{ route('admin.barang.index') }}"
                        style="width: 200px; height: 150px;
                        background: url('{{ asset('assets/button_back.png') }}') no-repeat center;
                        background-size: contain; display: inline-block;">
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>