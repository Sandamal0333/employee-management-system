<!DOCTYPE html>
<html>
<head>
    <title>Employee Report</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #4f46e5;
            color: white;
        }
    </style>
</head>

<body>

<h2>Employee Report</h2>

<table>

    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Department</th>
        <th>Position</th>
        <th>Salary</th>
    </tr>

    @foreach($employees as $emp)

        <tr>
            <td>{{ $emp->name }}</td>
            <td>{{ $emp->email }}</td>
            <td>{{ $emp->department->name ?? '-' }}</td>
            <td>{{ $emp->position }}</td>
            <td>{{ $emp->salary }}</td>
        </tr>

    @endforeach

</table>

</body>
</html>