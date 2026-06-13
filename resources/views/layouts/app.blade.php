<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employee System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: linear-gradient(to right, #eef2ff, #dbeafe);
            min-height: 100vh;
            font-family: Arial, sans-serif;
        }

        .main-card{
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            padding: 25px;
        }

        .page-title{
            font-weight: bold;
            color: #1e3a8a;
        }

        .custom-btn{
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 600;
        }

        .table{
            border-radius: 10px;
            overflow: hidden;
        }

    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    @include('layouts.navigation')

    <div class="container py-5">
        @yield('content')
    </div>

</body>
</html>