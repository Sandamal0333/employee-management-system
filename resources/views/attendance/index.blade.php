@extends('layouts.app')

@section('content')

<div class="main-card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title">
            📋 Attendance Records
        </h1>

        <div class="d-flex gap-2">
            <a href="/attendance/report" class="btn btn-primary custom-btn">
                📊 Attendance Report
            </a>

            <a href="/attendance/create" class="btn btn-success custom-btn">
                + Mark Attendance
            </a>
            <a href="/leave" class="btn btn-info custom-btn">
                📅 Leave
            </a>
        </div>
    </div>

    <table class="table">

        <thead>
            <tr>
                <th>Employee</th>
                <th>Date</th>
                <th>Status</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Hours Worked</th>
                <th>Work Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendances as $attendance)
            <tr>
                <td>
                    {{ $attendance->employee->name }}
                </td>

                <td>
                    {{ $attendance->date }}
                </td>

                <td>
                    @if($attendance->status == 'Present')
                    <span class="badge bg-success">
                        Present
                    </span>

                    @else
                    <span class="badge bg-danger">
                        Absent
                    </span>

                    @endif
                </td>
                <td>
                    {{ $attendance->check_in ?? '-' }}
                </td>
                <td>
                    {{ $attendance->check_out ?? '-' }}
                </td>
                <td>
                    @if($attendance->check_in && $attendance->check_out)
                    @php
                    $start = \Carbon\Carbon::parse($attendance->check_in);
                    $end = \Carbon\Carbon::parse($attendance->check_out);
                    $hours = $start->diffInMinutes($end) / 60;
                    @endphp
                    {{ round($hours, 2) }} hrs

                    @else
                    -
                    @endif
                </td>

                <td>

                    @if($attendance->check_in && $attendance->check_out)

                    @php
                    $start = \Carbon\Carbon::parse($attendance->check_in);
                    $end = \Carbon\Carbon::parse($attendance->check_out);

                    $hours = $start->diffInMinutes($end) / 60;
                    @endphp

                    @if($hours >= 8)
                    <span class="badge bg-success">
                        Full Day
                    </span>

                    @elseif($hours >= 4)
                    <span class="badge bg-warning text-dark">
                        Half Day
                    </span>

                    @else
                    <span class="badge bg-danger">
                        Short Day
                    </span>
                    @endif

                    @else
                    <span class="badge bg-secondary">
                        Incomplete
                    </span>
                    @endif

                </td>
            </tr>
            @endforeach

            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

        </tbody>
    </table>
</div>

@endsection