<!DOCTYPE html>
<html>
<head>
    <title>Employee List</title>
</head>
<body>

    <h1>Employee List</h1>
    <h2>Total Database Queries: {{ count($queries) }}</h2>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Salary</th>
                <th>Department</th>
            </tr>
        </thead>

        <tbody>
            @foreach($employees as $employee)
                <tr>
                    <td>{{ $employee->id }}</td>
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->salary }}</td>
                    <td>{{ $employee->department->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

   <h3>Executed SQL Queries</h3>

@foreach($queries as $query)
    <p>{{ $query['query'] }}</p>
@endforeach

</body>
</html>