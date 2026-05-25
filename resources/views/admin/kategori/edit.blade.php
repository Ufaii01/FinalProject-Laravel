<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body style="background-image: url('{{ asset('assets/unduhan.gif') }}'); background-repeat: no-repeat; background-size: cover; min-height: 100vh;">

<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow" style="background: rgba(255,255,255,0.5); border-radius: 20px;">
        <div class="card-body p-4">
            <h4 class="mb-4 text-center" style="font-family: 'Press Start 2P', cursive; font-size: 13px;">EDIT KATEGORI</h4>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" class="form-control @error('nama_kategori') is-invalid @enderror"
                        name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}">
                    @error('nama_kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display: flex; justify-content: center; align-items: center; margin-top: 10px;">
                    <button type="submit"
                        style="width: 200px; height: 150px;
                        background: url('{{ asset('assets/button_save.png') }}') no-repeat center;
                        background-size: contain; border: none; cursor: pointer;
                        background-color: transparent; margin-right: -40px;">
                    </button>
                    <a href="{{ route('admin.kategori.index') }}"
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