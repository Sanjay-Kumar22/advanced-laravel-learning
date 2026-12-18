<!DOCTYPE html>
<html>
<head>
    <title>Department List</title>
</head>
<body>

    <h1>Department List</h1>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Department Name</th>
                <th>Total Employees</th>
            </tr>
        </thead>

        <tbody>
            @foreach($departments as $department)
                <tr>
                    <td>{{ $department->id }}</td>
                    <td>{{ $department->name }}</td>
                    <td>{{ $department->employees_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>