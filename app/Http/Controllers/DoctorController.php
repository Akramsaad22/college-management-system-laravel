<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display a listing of the doctors.
     */
    public function index()
    {
        $doctors = Doctor::latest()->paginate(10);
        return view('doctors.index', compact('doctors'));
    }

    /**
     * Show the form for creating a new doctor.
     */
    public function create()
    {
        return view('doctors.create');
    }

    /**
     * Store a newly created doctor in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:doctors,email',
            'age'    => 'required|integer|min:25|max:70',
            'gender' => 'required|in:Male,Female',
            'salary' => 'required|numeric|min:0',
        ]);

        Doctor::create($request->only(['name', 'email', 'age', 'gender', 'salary']));

        return redirect()->route('doctors.index')->with('success', 'Doctor created successfully!');
    }

    /**
     * Show the form for editing the specified doctor.
     */
    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('doctors.edit', compact('doctor'));
    }

    /**
     * Update the specified doctor in storage.
     */
    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:doctors,email,' . $id,
            'age'    => 'required|integer|min:25|max:70',
            'gender' => 'required|in:Male,Female',
            'salary' => 'required|numeric|min:0',
        ]);

        $doctor->update($request->only(['name', 'email', 'age', 'gender', 'salary']));

        return redirect()->route('doctors.index')->with('success', 'Doctor updated successfully!');
    }

    /**
     * Remove the specified doctor from storage.
     */
    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully!');
    }
}
