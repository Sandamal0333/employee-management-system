@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-lg border-0 rounded-4">

            <div class="card-header bg-success text-white rounded-top-4">
                <h3 class="mb-0">➕ Add Department</h3>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="/departments">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Department Name</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control form-control-lg"
                            placeholder="Enter department name"
                        >
                    </div>

                    <button class="btn btn-success w-100">
                        Save Department
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection