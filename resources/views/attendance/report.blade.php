@extends('layouts.app')

@section('content')

<div class="main-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="page-title">
            📊 Attendance Report
        </h1>

        <a href="/attendance"
            class="btn btn-secondary">
            Back
        </a>

    </div>

    <table class="table">

        <thead>

            <tr>
                <th>Employee</th>
                <th>Present Days</th>
                <th>Absent Days</th>
                <th>Attendance %</th>
                <th>Total Hours</th>
            </tr>

        </thead>

        <tbody>

            @foreach($employees as $employee)

            @php
            $present = $employee->attendances
            ->where('status', 'Present')
            ->count();

            $absent = $employee->attendances
            ->where('status', 'Absent')
            ->count();

            $total = $present + $absent;

            $percentage = $total > 0
            ? round(($present / $total) * 100, 2)
            : 0;
            @endphp

            <tr>

                <td>{{ $employee->name }}</td>
                <td>
                    <span class="badge bg-success">
                        {{ $present }}
                    </span>
                </td>

                <td>
                    <span class="badge bg-danger">
                        {{ $absent }}
                    </span>
                </td>

                <td>
                    @if($percentage >= 80)

                    <span class="badge bg-success">
                        {{ $percentage }}%
                    </span>

                    @elseif($percentage >= 50)

                    <span class="badge bg-warning text-dark">
                        {{ $percentage }}%
                    </span>

                    @else

                    <span class="badge bg-danger">
                        {{ $percentage }}%
                    </span>

                    @endif
                </td>

                @php
                $totalHours = 0;
                foreach($employee->attendances as $attendance)
                {
                if($attendance->check_in && $attendance->check_out)
                {
                $start = \Carbon\Carbon::parse($attendance->check_in);
                $end = \Carbon\Carbon::parse($attendance->check_out);

                $totalHours += $start->diffInMinutes($end) / 60;
                }
                }
                @endphp

                <td>
                    {{ round($totalHours, 2) }}
                </td>
            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection