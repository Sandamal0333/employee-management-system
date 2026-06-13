@extends('layouts.app')

@section('content')

<div class="container">

    ```
    <h2 class="mb-4">User Management</h2>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Update Role</th>
            </tr>
        </thead>

        <tbody>

            @foreach($users as $user)

            <tr>

                <td>{{ $user->name }}</td>

                <td>{{ $user->email }}</td>

                <td>{{ $user->role }}</td>

                <td>

                    <form action="/users/{{ $user->id }}/role"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <div class="d-flex gap-2">

                            <select name="role"
                                class="form-select">

                                <option value="Employee"
                                    {{ $user->role == 'Employee' ? 'selected' : '' }}>
                                    Employee
                                </option>

                                <option value="HR Manager"
                                    {{ $user->role == 'HR Manager' ? 'selected' : '' }}>
                                    HR Manager
                                </option>

                                <option value="Admin"
                                    {{ $user->role == 'Admin' ? 'selected' : '' }}>
                                    Admin
                                </option>

                            </select>

                            <button class="btn btn-primary">
                                Save
                            </button>

                        </div>

                    </form>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>


</div>

@endsection