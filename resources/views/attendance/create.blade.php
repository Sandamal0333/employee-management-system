@extends('layouts.app')

@section('content')

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="main-card">

    <h1 class="page-title mb-4">
        ⏰ Mark Attendance
    </h1>

    <form method="POST" action="/attendance">

        @csrf

        <div class="mb-3">
            <label>Employee</label>
            <select name="employee_id" class="form-select">
                @foreach($employees as $employee)
                <option value="{{ $employee->id }}">
                    {{ $employee->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Date</label>
            <input type="date"
                name="date"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status"
                class="form-select">
                <option value="Present">
                    Present
                </option>
                <option value="Absent">
                    Absent
                </option>
            </select>
        </div>
        <div class="mb-3">
            <label>Check In</label>
            <input type="time" name="check_in" class="form-control">
        </div>

        <div class="mb-3">
            <label>Check Out</label>
            <input
                type="time"
                name="check_out"
                class="form-control">

        </div>

        <button class="btn btn-success">
            Save Attendance
        </button>

    </form>

</div>

@endsection