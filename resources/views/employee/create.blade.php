<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Employee</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>

<body style="background-image: url('{{ asset('assets/unduhan.gif') }}'); background-repeat: no-repeat; background-size: cover;">

<div class="container mt-5" style ="max-width: 800px; position: relative; padding: 60px; top: 20px;" >
    <div class="card shadow" style="background: rgba(255,255,255,0.5); border-radius: 20px;">
        <div class="card-body" >
            <h3 class="mb-4 text-center">Create Employee</h3>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('employee.store') }}" method="POST">
                @csrf
                <div class="form-row">
                    <div class="col-md-4 mb-3">
                        <label>Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Age</label>
                        <input type="number" class="form-control @error('age') is-invalid @enderror" name="age" value="{{ old('age') }}" required>
                        @error('age')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Phone</label>
                        <div class="input-group">
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required>
                            @error('phone')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Address</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address') }}" required>
                        @error('address')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <br>
                    <div class="col-12"
                        style="
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        gap: -20px;
                        margin-top: -20px;
                    ">

                        <button type="submit"
                            style="
                            width: 200px;
                            height: 150px;
                            background: url('{{ asset('assets/button_save.png') }}') no-repeat center;
                            background-size: contain;
                            border: none;
                            cursor: pointer;
                            background-color: transparent;
                            display: inline-block;
                            margin-right: -40px;">
                        </button>

                        <a href="{{ route('employee.index') }}"
                            style="
                            width: 200px;
                            height: 150px;
                            background: url('{{ asset('assets/button_back.png') }}') no-repeat center;
                            background-size: contain;
                            cursor: pointer;
                            display: inline-block;">
                        </a>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>