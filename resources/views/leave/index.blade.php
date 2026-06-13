@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="main-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="page-title">
            📅 Leave Requests
        </h1>

        <a href="/leave/create"
            class="btn btn-success">
            + Apply Leave
        </a>

    </div>

    <table class="table">

        <thead>
            <tr>
                <th>Employee</th>
                <th>Type</th>
                <th>Start</th>
                <th>End</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($leaveRequests as $leave)

            <tr>
                <td>{{ $leave->employee->name }}</td>
                <td>{{ $leave->leave_type }}</td>
                <td>{{ $leave->start_date }}</td>
                <td>{{ $leave->end_date }}</td>
                <td>
                    @if($leave->status == 'Approved')
                    <span class="badge bg-success">
                        Approved
                    </span>
                    @elseif($leave->status == 'Rejected')
                    <span class="badge bg-danger">
                        Rejected
                    </span>

                    @else
                    <span class="badge bg-warning text-dark">
                        Pending
                    </span>
                    @endif
                </td>
                <td>
                    @if($leave->status == 'Pending')
                    <div class="d-flex gap-2">
                        <form action="/leave/{{ $leave->id }}/approve" method="POST">
                            @csrf
                            @method('PUT')
                            <button class="btn btn-success btn-sm">
                                Approve
                            </button>
                        </form>

                        <form action="/leave/{{ $leave->id }}/reject" method="POST">
                            @csrf
                            @method('PUT')

                            <button class="btn btn-danger btn-sm">
                                Reject
                            </button>
                        </form>
                    </div>
                    @else
                    -
                    @endif
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection