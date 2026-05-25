<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body style="background-image: url('{{ asset('assets/unduhan.gif') }}'); background-repeat: no-repeat; background-size: cover; min-height: 100vh;">

<div class="container mt-5" style="max-width: 600px; position: relative; padding: 40px; top: 20px;">
    <div class="card shadow" style="background: rgba(255,255,255,0.5); border-radius: 20px;">
        <div class="card-body p-4">
            <h3 class="mb-4 text-center" style="font-family: 'Press Start 2P', cursive; font-size: 16px;">REGISTER</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror"
                        name="nama_lengkap" value="{{ old('nama_lengkap') }}" required>
                    @error('nama_lengkap')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Email (@gmail.com)</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                        name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                        name="password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" class="form-control"
                        name="password_confirmation" required>
                </div>
                <div class="form-group">
                    <label>Nomor Handphone (diawali 08)</label>
                    <input type="text" class="form-control @error('no_hp') is-invalid @enderror"
                        name="no_hp" value="{{ old('no_hp') }}" required>
                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display: flex; justify-content: center; align-items: center; margin-top: -10px;">
                    <button type="submit"
                        style="width: 200px; height: 150px;
                        background: url('{{ asset('assets/button_save.png') }}') no-repeat center;
                        background-size: contain; border: none; cursor: pointer;
                        background-color: transparent;">
                    </button>
                    <a href="{{ route('login') }}"
                        style="width: 200px; height: 150px;
                        background: url('{{ asset('assets/button_back.png') }}') no-repeat center;
                        background-size: contain; display: inline-block; margin-left: -40px;">
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>