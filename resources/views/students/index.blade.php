@extends('layouts.app')

@section('content')

<div class="card m-4">

    <div class="card-header">
        <div class="row align-items-center">

            <div class="col-6">
                <h2 class="mb-0">Student Details</h2>
            </div>

            <div class="col-6 text-end">
                <a href="{{ route('students.create') }}"
                   class="btn-solid theme-primary">
                    <i class="fa-solid fa-plus"></i> Create
                </a>
            </div>

        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-12">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Age</th>
                            <th>Email</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($students as $student)

                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->age }}</td>
                            <td>{{ $student->email }}</td>

                            <td class="text-center">
                          <!--show btn  -->
                                <a href="{{ route('students.show', $student->id) }}" 
                                   class="btn btn-info btn-sm">
                             <i class="fa-solid fa-eye"></i>
                                   </a>
                                   <!-- edit btn -->
                               <a href="{{ route('students.edit', $student->id) }}"
                                  class="btn btn-sm">
                            <i class="fa-solid fa-pen-to-square"></i>
                                 </a>
                       <!-- delte btn  -->
                                <form action="{{ route('students.destroy', $student->id) }}"
                              method="POST" class="d-inline">

                            @csrf
                             @method('DELETE')

                             <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fa-solid fa-trash"></i>
                         </button>

                              </form>

                            </td>
                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>
        </div>
    </div>

</div>

@endsection