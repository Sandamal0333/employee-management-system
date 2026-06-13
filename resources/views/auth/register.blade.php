<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: linear-gradient(to right, #4f46e5, #06b6d4);
            min-height: 100vh;

            display: flex;
            align-items: center;
            justify-content: center;

            font-family: Arial, sans-serif;
        }

        .register-card{

            width: 100%;
            max-width: 500px;

            background: rgba(255,255,255,0.15);

            backdrop-filter: blur(12px);

            border-radius: 25px;

            padding: 40px;

            box-shadow: 0 10px 30px rgba(0,0,0,0.2);

            color: white;
        }

        .form-control{

            border-radius: 12px;

            padding: 12px;

            border: none;
        }

        .register-btn{

            border-radius: 12px;

            padding: 12px;

            font-weight: bold;
        }

        a{
            color: white;
        }

    </style>

</head>
<body>

<div class="register-card">

    <div class="text-center mb-4">

        <h1 class="fw-bold">
            📝 Register
        </h1>

        <p>
            Create your Employee System account
        </p>

    </div>

    @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form method="POST" action="{{ route('register') }}">

        @csrf

        <div class="mb-3">

            <label>Name</label>

            <input
                type="text"
                name="name"
                class="form-control"
                required
            >

        </div>

        <div class="mb-3">

            <label>Email</label>

            <input
                type="email"
                name="email"
                class="form-control"
                required
            >

        </div>

        <div class="mb-3">

            <label>Password</label>

            <input
                type="password"
                name="password"
                class="form-control"
                required
            >

        </div>

        <div class="mb-3">

            <label>Confirm Password</label>

            <input
                type="password"
                name="password_confirmation"
                class="form-control"
                required
            >

        </div>

        <button class="btn btn-light text-primary w-100 register-btn">

            Register

        </button>

    </form>

    <div class="text-center mt-4">

        <p class="mb-1">
            Already have an account?
        </p>

        <a href="/login">
            Login Here
        </a>

    </div>

</div>

</body>
</html>