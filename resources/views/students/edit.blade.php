@extends('layouts.app')

@section('content')

<div class="card m-4">

    <div class="card-header">
        <div class="row align-items-center">

            <div class="col-6">
                <h2 class="mb-0">Edit Student</h2>
            </div>

            <div class="col-6 text-end">
                <a href="{{ route('students.index') }}"
                   class="btn btn-secondary">
                    Back
                </a>
            </div>

        </div>
    </div>

    <div class="card-body">

       <form action="{{ route('students.update', $student->id) }}" method="POST">

    @csrf
    @method('PUT')

            <div class="row">

                <div class="col-12 mb-3">
                    <label class="form-label">Student Name</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ $student->name }}" required>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Age</label>
                    <input type="number" name="age"
                           class="form-control"
                           value="{{ $student->age }}" required>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="{{ $student->email }}" required>
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-success">
                        Update
                    </button>
                </div>

            </div>

        </form>

    </div>

</div>

@endsection