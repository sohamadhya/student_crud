<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'course' => 'required',
            'photo' => 'image|mimes:jpg,jpeg,png',
        ]);

        $photoName = null;
        if ($request->photo) {
            $photoName = time().'.'.$request->photo->extension();
            $request->photo->move(public_path('photos'), $photoName);
        }

        Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'course' => $request->course,
            'photo' => $photoName
        ]);

        return redirect()->route('students.index')->with('success', 'Student added!');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'course' => 'required',
            'photo' => 'image|mimes:jpg,jpeg,png',
        ]);

        $photoName = $student->photo;

        if ($request->photo) {
            $photoName = time().'.'.$request->photo->extension();
            $request->photo->move(public_path('photos'), $photoName);
        }

        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'course' => $request->course,
            'photo' => $photoName
        ]);

        return redirect()->route('students.index')->with('success', 'Student updated!');
    }

    public function destroy(Student $student)
    {
        if ($student->photo && file_exists(public_path('photos/'.$student->photo))) {
            unlink(public_path('photos/'.$student->photo));
        }

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted!');
    }
}
