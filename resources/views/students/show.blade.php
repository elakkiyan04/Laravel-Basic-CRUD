@extends('layouts.app')

@section('content')

<div class="card m-4">

    <div class="card-header">
        <div class="row align-items-center">

            <div class="col-6">
                <h2 class="mb-0">View Student</h2>
            </div>

            <div class="col-6 text-end">
                <a href="{{ route('students.index') }}"
                   class="btn-solid theme-primar">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>
            </div>

        </div>
    </div>

    <div class="card-body">

        <div class="row mb-3">
            <div class="col-3"><strong>ID</strong></div>
            <div class="col-9">{{ $student->id }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-3"><strong>Student Name</strong></div>
            <div class="col-9">{{ $student->name }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-3"><strong>Age</strong></div>
            <div class="col-9">{{ $student->age }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-3"><strong>Email</strong></div>
            <div class="col-9">{{ $student->email }}</div>
        </div>

    </div>

</div>

@endsection