<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the students.
     */
    public function index()
    {
        // Grab all students from the database
        $students = Student::all();
        // Send them to the index view (we will build this next)
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created student in the database.
     */
    public function store(Request $request)
    {
        // 1. Validate the incoming form data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'age' => 'required|integer|min:1',
        ]);

        // 2. Save the data to the database
        Student::create($request->all());

        // 3. Redirect back to the dashboard with a success message
        return redirect()->route('students.index')
                         ->with('success', 'Student added successfully.');
    }

    /**
     * Remove the specified student from the database.
     */
    public function destroy(Student $student)
    {
        // Delete the record
        $student->delete();

        // Redirect back with a success message
        return redirect()->route('students.index')
                         ->with('success', 'Student removed securely.');
    }
}