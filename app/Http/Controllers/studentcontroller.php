<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class studentcontroller extends Controller
{
    public function index()
    {
        $students = Student::orderBy('created_at', 'desc')->paginate(5);
        return view('students.index', compact('students'));
    }
    public function create()
    {
        return view('students.create');
    }
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|integer|min:1',
        ]);

        // Create a new student record in the database
        $student = new Student();
        $student->name = $validatedData['name'];
        $student->email = $validatedData['email'];
        $student->phone = $validatedData['phone'];
        $student->save();

        // Redirect to a success page or back to the form with a success message
        return redirect()->route('students.create')->with('success', 'Student created successfully!');
    }
}