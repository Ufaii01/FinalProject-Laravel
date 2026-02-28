<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Edit</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>

<body style="background-image: url('{{ asset('assets/unduhan.gif') }}'); background-repeat: no-repeat; background-size: cover;">

<div class="container mt-5" style="max-width: 1000px; position: relative; padding: 40px; top: 60px;">
    <div class="card shadow" style="background: rgba(255,255,255,0.5); border-radius: 20px;">
        <div class="card-body">

            <h3 class="mb-4 text-center">Edit Employee</h3>

            <form action="{{ route('employee.update', $employee->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="col-md-4 mb-3">
                        <label>Name</label>
                        <input type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               name="name"
                               value="{{ old('name', $employee->name) }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Age</label>
                        <input type="number"
                               class="form-control @error('age') is-invalid @enderror"
                               name="age"
                               value="{{ old('age', $employee->age) }}">
                        @error('age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- PHONE -->
                    <div class="col-md-4 mb-3">
                        <label>Phone</label>
                        <input type="text"
                               class="form-control @error('phone') is-invalid @enderror"
                               name="phone"
                               value="{{ old('phone', $employee->phone) }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Address</label>
                        <input type="text"
                               class="form-control @error('address') is-invalid @enderror"
                               name="address"
                               value="{{ old('address', $employee->address) }}">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
                    <div style="
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    gap: -200px;
                    margin-top: -30px;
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
                        margin-right: -60px;
                    ">
                    </button>

                    <button type="reset" 
                        style="
                        width: 200px;
                        height: 150px;
                        background: url('{{ asset('assets/button_reset.png') }}') no-repeat center;
                        background-size: contain;
                        border: none;
                        cursor: pointer;
                        background-color: transparent;
                        display: inline-block;
                        margin-right: -60px;
                    ">
                    </button>

                    <a href="{{ route('homepage.home') }}"
                        style="
                        width: 200px;
                        height: 150px;
                        background: url('{{ asset('assets/button_back.png') }}') no-repeat center;
                        background-size: contain;
                        border: none;
                        cursor: pointer;
                        background-color: transparent;
                        display: inline-block;
                    ">
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>