<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/dashboard">
            🚀 Employee System
        </a>

        <div class="d-flex align-items-center gap-2">
            {{-- Always visible --}}
            <a href="/dashboard" class="btn btn-light btn-sm">
                Dashboard
            </a>

            @auth
            {{-- ADMIN --}}
            @if(auth()->user()->role === 'Admin')
            <a href="/employees" class="btn btn-info btn-sm text-white">
                Employees
            </a>

            <a href="/departments" class="btn btn-warning btn-sm">
                Departments
            </a>

            <a href="/attendance" class="btn btn-dark btn-sm">
                Attendance
            </a>

            <a href="/users" class="btn btn-secondary btn-sm">
                Users
            </a>
            @endif


            {{-- HR MANAGER --}}
            @if(auth()->user()->role === 'HR Manager')

            <a href="/employees" class="btn btn-info btn-sm text-white">
                Employees
            </a>

            <a href="/attendance" class="btn btn-dark btn-sm">
                Attendance
            </a>

            <a href="/leave" class="btn btn-success btn-sm">
                Leave Approvals
            </a>

            @endif


            {{-- EMPLOYEE --}}
            @if(auth()->user()->role === 'Employee')

            <a href="/leave/create" class="btn btn-success btn-sm">
                Apply Leave
            </a>
            
            <a href="/employees" class="btn btn-info btn-sm text-white">
                Employees
            </a>

            @endif
            @endauth

            {{-- user and logout --}}
            @auth
            <span class="text-white fw-bold ms-2">
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="btn btn-danger btn-sm">
                    Logout
                </button>
            </form>
            @endauth

        </div>

    </div>
</nav>