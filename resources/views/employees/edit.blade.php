@extends('layouts.app')

@section('content')

<div class="main-card">
    <h1 class="page-title mb-4">
        ✏️ Edit Employee
    </h1>

    @if ($errors->any())
    <div class="alert alert-danger">

        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>

    @endif
    <form method="POST" action="/employees/{{ $employee->id }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ $employee->name }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ $employee->email }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Department</label>
            <select name="department_id" class="form-select">
                @foreach($departments as $dept)
                <option
                    value="{{ $dept->id }}"
                    {{ $employee->department_id == $dept->id ? 'selected' : '' }}>
                    {{ $dept->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Position</label>
            <input
                type="text"
                name="position"
                class="form-control"
                value="{{ $employee->position }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Salary</label>
            <input
                type="number"
                name="salary"
                class="form-control"
                value="{{ $employee->salary }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Current Photo</label>
            <div class="mb-2">
                @if($employee->photo)
                <img src="{{ asset('storage/' . $employee->photo) }}"
                    width="100"
                    height="100"
                    style="border-radius:50%; object-fit:cover;">

                @else
                <p class="text-muted">No photo uploaded</p>
                @endif

            </div>
            <label class="form-label">Change Photo</label>
            <input type="file" name="photo" class="form-control">

        </div>

        <button class="btn btn-primary custom-btn">
            Update Employee
        </button>

    </form>

</div>

@endsection