@extends('layouts.app')

@section('content')

<div class="main-card">

    <h1 class="page-title mb-4">
        📅 Apply Leave
    </h1>

    <form method="POST" action="/leave">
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
            <label>Leave Type</label>
            <select name="leave_type" class="form-select">
                <option>Annual Leave</option>
                <option>Sick Leave</option>
                <option>Casual Leave</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Start Date</label>
            <input type="date" name="start_date" class="form-control">
        </div>

        <div class="mb-3">
            <label>End Date</label>
            <input type="date" name="end_date" class="form-control">
        </div>

        <div class="mb-3">
            <label>Reason</label>
            <textarea name="reason" class="form-control"></textarea>
        </div>

        <button class="btn btn-success">
            Submit Request
        </button>

    </form>
</div>

@endsection