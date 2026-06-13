@extends('layouts.app')

@section('content')

<div class="main-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="page-title">
                🏢 Departments
            </h1>

            <p class="text-muted">
                Manage company departments
            </p>
        </div>

        <a href="/departments/create" class="btn btn-primary custom-btn">
            + Add Department
        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success rounded-3">
            {{ session('success') }}
        </div>

    @endif

    <div class="table-responsive">

        <table class="table table-hover align-middle bg-white">

            <thead class="table-primary">

                <tr>
                    <th>ID</th>
                    <th>Department Name</th>
                </tr>

            </thead>

            <tbody>

                @foreach($departments as $dept)

                <tr>
                    <td>{{ $dept->id }}</td>
                    <td class="fw-semibold">
                        {{ $dept->name }}
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection