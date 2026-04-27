<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $search = request('search');

        //get all data
        $students = Student::all();

        //search data
        if ($search){
            $students = Student::where('name', 'like', '%' . $search . '%')
                ->orWhere('student_id', 'like', '%' . $search . '%')
                ->orWhere('course', 'like', '%' . $search . '%')
                ->orWhere('year_level', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->get();
        }

        //generate qrcode from data
        foreach ($students as $student){
            $student->qr = QrCode::size(100)->generate(
                'Student ID:' . $student->student_id . '\n' . 
                'Name:' . $student->name . '\n' . 
                'Course:' . $student->course . '\n' . 
                'Year Level:' . $student->year_level . '\n' . 
                'Email:' . $student->email
            );
        }
        return view('students.index', compact('students', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|unique:students',
            'name' => 'required',
            'course' => 'required',
            'year_level' => 'required',
            'email' => 'required|email'
        ]);

        $students = new Student();
        $students->student_id = $request->student_id;
        $students->name = $request->name;
        $students->course = $request->course;
        $students->year_level = $request->year_level;
        $students->email = $request->email;
        $students->save();

        return redirect()->route('students.index')->with('success', 'Student Added Successfully!!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $qr = QrCode::size(200)->generate(
            'Student ID:' . $student->student_id . '\n' . 
                'Name:' . $student->name . '\n' . 
                'Course:' . $student->course . '\n' . 
                'Year Level:' . $student->year_level . '\n' . 
                'Email:' . $student->email
        );
        return view('students.show', compact('student', 'qr'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'student_id' => 'required|unique:students',
            'name' => 'required',
            'course' => 'required',
            'year_level' => 'required',
            'email' => 'required|email'
        ]);

        $student->student_id = $request->student_id;
        $student->name = $request->name;
        $student->course = $request->course;
        $student->year_level = $request->year_level;
        $student->email = $request->email;
        $student->save();

        return redirect()->route('students.index')->with('success', 'Student Updated Successfully!!!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student Deleted Successfully!!!');
    }
}
