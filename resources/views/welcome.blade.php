<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employee Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: linear-gradient(to right, #4f46e5, #06b6d4);
            min-height: 100vh;
            color: white;
            font-family: Arial, sans-serif;
        }

        .hero{
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .hero-card{
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 50px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .feature-card{
            background: white;
            color: black;
            border-radius: 20px;
            padding: 25px;
            transition: 0.3s;
            height: 100%;
        }

        .feature-card:hover{
            transform: translateY(-8px);
        }

        .main-btn{
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: bold;
        }

    </style>

</head>
<body>

<div class="container hero">

    <div class="row align-items-center w-100">

        <!-- LEFT -->
        <div class="col-lg-6 mb-4">

            <div class="hero-card">

                <h1 class="display-3 fw-bold mb-3">
                    🚀 Employee Management System
                </h1>

                <p class="lead mb-4">
                    Modern Laravel system for managing employees,
                    departments, and company operations efficiently.
                </p>

                @auth

                    <a href="/dashboard" class="btn btn-light text-primary main-btn">
                        Go To Dashboard
                    </a>

                @else

                    <a href="/login" class="btn btn-light text-primary main-btn me-2">
                        Login
                    </a>

                    <a href="/register" class="btn btn-dark main-btn">
                        Register
                    </a>

                @endauth

            </div>

        </div>

        <!-- RIGHT -->
        <div class="col-lg-6">

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="feature-card">

                        <div class="display-5 mb-3">
                            👨‍💼
                        </div>

                        <h4 class="fw-bold">
                            Employees
                        </h4>

                        <p>
                            Manage all employee records easily.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="feature-card">

                        <div class="display-5 mb-3">
                            🏢
                        </div>

                        <h4 class="fw-bold">
                            Departments
                        </h4>

                        <p>
                            Organize teams and company structure.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="feature-card">

                        <div class="display-5 mb-3">
                            📊
                        </div>

                        <h4 class="fw-bold">
                            Reports
                        </h4>

                        <p>
                            Analyze business and employee data.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="feature-card">

                        <div class="display-5 mb-3">
                            🔒
                        </div>

                        <h4 class="fw-bold">
                            Secure Access
                        </h4>

                        <p>
                            Authentication and protected routes.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>