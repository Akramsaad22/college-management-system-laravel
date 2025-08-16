<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Doctor;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('doctor')->latest()->paginate(10);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $doctors = Doctor::all(); // عشان نعرض قائمة الدكاترة
        return view('students.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'age'       => 'required|integer|min:1',
            'gender'    => 'required|in:Male,Female',
            'email'     => 'required|email|unique:students,email',
            'phone'     => 'required|string|max:20',
            'birthday'  => 'nullable|date',
            'doctor_id' => 'nullable|exists:doctors,id',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    public function edit(Student $student)
    {
        $doctors = Doctor::all();
        return view('students.edit', compact('student', 'doctors'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'age'       => 'required|integer|min:1',
            'gender'    => 'required|in:Male,Female',
            'email'     => 'required|email|unique:students,email,' . $student->id,
            'phone'     => 'required|string|max:20',
            'birthday'  => 'nullable|date',
            'doctor_id' => 'nullable|exists:doctors,id',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
