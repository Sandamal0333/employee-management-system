@extends('layouts.app')

@section('content')

<div class="main-card">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="page-title">
                👋 Welcome, {{ auth()->user()->name }}
            </h1>

            <p class="text-muted">
                Employee Management Dashboard
            </p>
        </div>

        <span class="badge bg-success p-3">
            System Active
        </span>
    </div>

    <div class="row g-4">
        <!-- Employees -->
        <div class="col-md-3">
            <div class="card border-0 shadow-lg rounded-4 bg-primary text-white h-100">
                <div class="card-body text-center">
                    <div class="display-4 mb-3">
                        👨‍💼
                    </div>

                    <h2 class="fw-bold">
                        {{ $employeeCount }}
                    </h2>

                    <p class="mb-0">
                        Total Employees
                    </p>
                </div>
            </div>
        </div>

        <!-- Departments -->
        <div class="col-md-3">
            <div class="card border-0 shadow-lg rounded-4 bg-success text-white h-100">
                <div class="card-body text-center">
                    <div class="display-4 mb-3">
                        🏢
                    </div>

                    <h2 class="fw-bold">
                        {{ $departmentCount }}
                    </h2>

                    <p class="mb-0">
                        Departments
                    </p>
                </div>
            </div>
        </div>

        <!-- Highest Salary -->
        <div class="col-md-3">
            <div class="card border-0 shadow-lg rounded-4 bg-warning text-dark h-100">
                <div class="card-body text-center">
                    <div class="display-4 mb-3">
                        💰
                    </div>

                    <h2 class="fw-bold">
                        Rs. {{ number_format($highestSalary, 2) }}
                    </h2>

                    <p class="mb-0">
                        Highest Salary
                    </p>
                </div>
            </div>
        </div>

        <!-- Latest Employee -->
        <div class="col-md-3">
            <div class="card border-0 shadow-lg rounded-4 bg-dark text-white h-100">
                <div class="card-body text-center">
                    <div class="display-4 mb-3">
                        🆕
                    </div>

                    <h4 class="fw-bold">
                        {{ $latestEmployee?->name ?? 'No Employee' }}
                    </h4>

                    <p class="mb-0">
                        Latest Employee
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->

    <div class="mt-5">
        <h3 class="fw-bold mb-4">
            ⚡ Quick Actions
        </h3>

        <div class="d-flex flex-wrap gap-3">
            <a href="/employees/create"
                class="btn btn-primary custom-btn">
                + Add Employee
            </a>

            <a href="/departments/create"
                class="btn btn-success custom-btn">
                + Add Department
            </a>

            <a href="/employees"
                class="btn btn-dark custom-btn">
                View Employees
            </a>
        </div>
    </div>

    <div class="main-card mt-5" style="background: #e5faf9;">

        <h2 class="page-title mb-4">
            📈 Employee Analytics
        </h2>

        <div class="row">

            <div class="col-md-8 mx-auto">

                <canvas
                    id="departmentChart"
                    data-labels='{{ json_encode($departmentLabels) }}'
                    data-counts='{{ json_encode($departmentCounts) }}'>
                </canvas>

            </div>

        </div>

    </div>

    <script>
        const chartElement = document.getElementById('departmentChart');

        const departmentLabels = JSON.parse(
            chartElement.dataset.labels
        );

        const departmentCounts = JSON.parse(
            chartElement.dataset.counts
        );

        new Chart(chartElement, {

            type: 'bar',

            data: {

                labels: departmentLabels,

                datasets: [{

                    label: 'Employees Per Department',

                    data: departmentCounts,

                    borderWidth: 2

                }]

            },

            options: {

                responsive: true

            }

        });
    </script>

</div>

@endsection