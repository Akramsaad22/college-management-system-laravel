<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Doctor;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        // ترتيب حسب ID بدل created_at لأننا شيلنا الـ timestamps
        $courses = Course::with('doctor')->orderBy('id', 'desc')->get();
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        $doctors = Doctor::select('id', 'name')->orderBy('name')->get();
        return view('courses.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'price'     => ['required', 'numeric', 'min:0'],
            'doctor_id' => ['nullable', 'exists:doctors,id'],
        ]);

        Course::create($data);

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function edit(Course $course)
    {
        $doctors = Doctor::select('id', 'name')->orderBy('name')->get();
        return view('courses.edit', compact('course', 'doctors'));
    }

    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'price'     => ['required', 'numeric', 'min:0'],
            'doctor_id' => ['nullable', 'exists:doctors,id'],
        ]);

        $course->update($data);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return back()->with('success', 'Course deleted successfully.');
    }
}
