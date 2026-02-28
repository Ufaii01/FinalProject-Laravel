<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Employee List</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        .table td:nth-child(n+3),
        .table th:nth-child(n+3) {
            text-align: center;
            vertical-align: middle;
        }
        .table td {
            padding: 0px !important;
        }
    </style>
</head>
<body style="background-image: url('{{ asset('assets/unduhan.gif') }}'); background-repeat: no-repeat; background-size: cover; ">

    <div class="container card" style="background: transparent; box-shadow: 0 4px 8px rgba(0, 0, 0, 0); border-radius: 20px; margin-top: 50px;">
            <div class="card-body">
                <table class="table table-light" style="border-radius: 20px; overflow: hidden;">
                    <thead class="thead-light">
                        <tr>
                            <th style="text-align: center;">Edit</th>
                            <th style="text-align: center;">Delete</th>
                            <th style="text-align: center;">Name</th>
                            <th style="text-align: center;">Age</th>
                            <th style="text-align: center;">Address</th>
                            <th style="text-align: center;">Phone</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td>
                                    <a href="{{ route('employee.edit', $employee->id) }}"
                                    style="display: inline-block; width: 100px; height: 120px; background: url('{{ asset('assets/button_edit.png') }}') no-repeat center; background-size: contain; margin-left: 20px; margin-top: -10px; margin-bottom: -80px; margin-right: -60px;"></a>
                                </td>
                                <td>
                                    <form action="{{ route('employee.destroy', $employee->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            style="
                                            width: 100px;
                                            height: 120px;
                                            background: url('{{ asset('assets/button_delete.png') }}') no-repeat center;
                                            background-size: contain;
                                            border: none;
                                            cursor: pointer;
                                            margin-left: 25px;
                                            margin-top: -10px;
                                            margin-bottom: -80px;
                                            margin-right: -50px;">
                                        </button>
                                    </form>
                                </td>
                                <td>{{ $employee->name }}</td>
                                <td>{{ $employee->age }}</td>
                                <td>{{ $employee->address }}</td>
                                <td>{{ $employee->phone }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="display: flex; align-items: center; gap: 0px; margin-top: -40px; margin-left: -20px;">
                    <a href="{{ route('employee.create') }}" style="background: url('{{ asset('assets/button_add.png') }}') no-repeat center; background-size: contain; width: 200px; height: 150px; display: block; margin-right: -50px;">
                    </a>
                    <a href="{{ route('homepage.home') }}"
                    style="
                    background: url('{{ asset('assets/button_back.png') }}') no-repeat center;
                    background-size: contain;
                    width: 200px;
                    height: 150px;
                    display: block;">
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>