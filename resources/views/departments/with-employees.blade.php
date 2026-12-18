<!DOCTYPE html>
<html>
<head>
    <title>Departments With Employees</title>
</head>
<body>

    <h1>Departments With Employees</h1>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Department Name</th>
            </tr>
        </thead>

        <tbody>
            @foreach($departments as $department)
                <tr>
                    <td>{{ $department->id }}</td>
                    <td>{{ $department->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>