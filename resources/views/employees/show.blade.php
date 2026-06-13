@extends('layouts.app')

@section('content')

<div class="main-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h1 class="page-title">
                👨‍💼 Employee Profile
            </h1>

            <p class="text-muted">
                Full employee information
            </p>

        </div>

        <a href="/employees" class="btn btn-dark custom-btn">
            ← Back
        </a>

    </div>

    <div class="row g-4">

        <!-- Left Side -->
        <div class="col-md-4">

            <div class="card border-0 shadow-lg rounded-4 text-center p-4 h-100">

                <div class="display-1 mb-3">
                    @if($employee->photo)
                    <img src="{{ asset('storage/' . $employee->photo) }}"
                        width="120"
                        height="120"
                        style="border-radius:50%; object-fit:cover;">
                    @else
                    <div class="display-1">👤</div>
                    @endif
                </div>

                <h2 class="fw-bold">
                    {{ $employee->name }}
                </h2>

                <p class="text-muted">
                    {{ $employee->position }}
                </p>

                <span class="badge bg-primary p-3 mt-2">

                    {{ $employee->department->name }}

                </span>

            </div>

        </div>

        <!-- Right Side -->
        <div class="col-md-8">

            <div class="card border-0 shadow-lg rounded-4 p-4">

                <h3 class="fw-bold mb-4">
                    📋 Employee Details
                </h3>

                <table class="table align-middle">

                    <tr>
                        <th width="30%">Employee ID</th>
                        <td>{{ $employee->id }}</td>
                    </tr>

                    <tr>
                        <th>Full Name</th>
                        <td>{{ $employee->name }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $employee->email }}</td>
                    </tr>

                    <tr>
                        <th>Department</th>
                        <td>{{ $employee->department->name }}</td>
                    </tr>

                    <tr>
                        <th>Position</th>
                        <td>{{ $employee->position }}</td>
                    </tr>

                    <tr>
                        <th>Salary</th>
                        <td class="text-success fw-bold">
                            Rs. {{ number_format($employee->salary, 2) }}
                        </td>
                    </tr>

                    <tr>
                        <th>Joined Date</th>
                        <td>
                            {{ $employee->created_at->format('d M Y') }}
                        </td>
                    </tr>

                </table>

                <div class="mt-4 d-flex gap-2">

                    <a href="/employees/{{ $employee->id }}/edit"
                        class="btn btn-warning custom-btn">

                        ✏️ Edit

                    </a>

                    <form action="/employees/{{ $employee->id }}"
                        method="POST">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger custom-btn"
                            onclick="return confirm('Delete employee?')">

                            🗑 Delete

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection