<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // index show page tables
    public function index()
    {
        $students = Student::all();
        return view("students.index", compact("students"));
    }

    // form 
    public function create()
    {
         return view('students.create');//create code 
    }

//   data base store function
    public function store(Request $request)
    {
        Student::create($request->only(['name', 'email', 'age']));

    return redirect()->route('students.create');
    }

// show btn function
    public function show(string $id)
    {
        $student = Student::findOrFail($id);
        return view('students.show', compact('student'));
    }



    // edit btn function
        public function edit($id)
{
    $student = Student::findOrFail($id);

    return view('students.edit', compact('student'));
}
    

//    update function
  public function update(Request $request, $id)
{
    $student = Student::findOrFail($id);

    $student->update($request->only(['name', 'email', 'age']));

    return redirect()->route('students.index');
}
    // destory or delte function
 public function destroy($id)
{
    $student = Student::findOrFail($id);

    $student->delete();

    return redirect()->route('students.index');
}
}
