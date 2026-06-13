@extends('layouts.app')

@section('content')

<div class="main-card">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1 class="page-title">
                👨‍💼 Employees
            </h1>

            <p class="text-muted">
                Manage company employees
            </p>
        </div>
        <div class="d-flex gap-2">

            <form action="/employees" method="GET" class="d-flex">

                <input
                    type="text"
                    name="search"
                    class="form-control me-2"
                    placeholder="Search employees..."
                    value="{{ request('search') }}">

                <button class="btn btn-dark">
                    Search
                </button>

            </form>

            <a href="/employees/create"
                class="btn btn-info text-white custom-btn">
                + Add Employee
            </a>

            <a href="/employees/export/pdf" class="btn btn-dark text-white custom-btn">
                📄 Download PDF
            </a>
        </div>
    </div>

    @if(session('success'))

    <div class="alert alert-success rounded-3">
        {{ session('success') }}
    </div>

    @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white">
            <thead class="table-info">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Salary</th>
                    <th>Actions</th>
                    <th>Photo</th>
                </tr>
            </thead>

            <tbody>
                @foreach($employees as $emp)
                <tr>
                    <td class="fw-semibold">
                        <a href="/employees/{{ $emp->id }}"
                            class="text-decoration-none fw-bold text-primary">
                            {{ $emp->name }}
                        </a>
                    </td>
                    <td>
                        {{ $emp->email }}
                    </td>
                    <td>
                        <span class="badge bg-primary p-2">
                            {{ $emp->department->name }}
                        </span>
                    </td>

                    <td>
                        {{ $emp->position }}
                    </td>

                    <td class="text-success fw-bold">
                        Rs. {{ number_format($emp->salary, 2) }}
                    </td>

                    <td>
                        <a href="/employees/{{ $emp->id }}/edit"
                            class="btn btn-warning btn-sm">
                            Edit
                        </a>
                        <form
                            action="/employees/{{ $emp->id }}"
                            method="POST"
                            style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this employee?')">
                                Delete
                            </button>
                        </form>
                    </td>

                    <td>
                        @if($emp->photo)
                        <img src="{{ asset('storage/' . $emp->photo) }}"
                            width="50"
                            height="50"
                            style="border-radius:50%; object-fit:cover;">
                        @else
                        <span class="text-muted">No Photo</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">
            {{ $employees->links() }}
        </div>
    </div>
</div>

@endsection