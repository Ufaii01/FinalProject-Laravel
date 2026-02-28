<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Employee</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-dark">

<div class="container mt-5">
    <div class="card p-4 text-center">
        <h3>Delete Employee</h3>
        <p>Are you sure you want to delete this employee?</p>

        <form action="{{ route('employee.destroy', $employee->id) }}" method="POST">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger">
                Yes, Delete
            </button>

            <a href="{{ route('employee.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </form>
    </div>
</div>
</body>
</html>