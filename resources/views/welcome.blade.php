<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees Menu</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body style="background-color: #c8eefe;">
    
    <h2 style= "font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif; background-color: #5375be; height: 100px; padding: 20px; display: flex; align-items: center; gap: 15px; border-radius: 10px;">
        <img src="{{ asset('images/ECOASLogo.webp') }}" alt="ECOAS Logo" style="height: 60px; width: auto; margin-right: 10px;">
        ECOAS Employee Management System
    </h2>
    <div class="p-5">
    <h3 style="margin-bottom: 50px; margin-top: 100px; border-radius: 5px; display: flex; align-items: center; gap: 15px;">
        <img src="{{ asset('images/peopleLogo.png') }}" alt="People Logo" style="height: 35px; width: auto;">
        Employee List
    </h3>
    <a href="{{ route('showCreate') }}" class="btn btn-primary mb-3" >+ New Employee</a>
    <table class="table table-bordered ">
        <thead class="table-primary">
            <tr>
                <th>Name</th>
                <th>Age</th>
                <th>Address</th>
                <th>Phone Number</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($EmployeeList as $employee)
            <tr>
                <td>{{ $employee->name }}</td>
                <td>{{ $employee->age }}</td>
                <td>{{ $employee->address }}</td>
                <td>{{ $employee->phone_number }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('showUpdate', $employee->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('delete', $employee->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>