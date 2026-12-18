<!DOCTYPE html>
<html>
<head>
    <title>Departments Without Employees</title>
</head>
<body>

    <h1>Departments Without Employees</h1>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Department Name</th>
            </tr>
        </thead>

        <tbody>
            @forelse($departments as $department)
                <tr>
                    <td>{{ $department->id }}</td>
                    <td>{{ $department->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">No departments found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>