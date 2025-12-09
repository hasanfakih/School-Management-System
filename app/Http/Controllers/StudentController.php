<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Gender;
use App\Models\Nationality;

class StudentController extends Controller
{
    public function show(){
        $students = Student::all();
        return view('admin.student.stdList', compact('students'));
    }
    public function create(){
        $genders       = Gender::all();
        $nationalities = Nationality::all();

        return view('admin.student.create', compact('genders', 'nationalities'));
    }

    public function store(Request $request){
        $validateData = $request->validate([
            'FName'         => 'required|string|max:20',
            'LName'         => 'required|string|max:20',
            'Father'        => 'required|string|max:20',
            'Mother'        => 'required|string|max:40',
            'GenderID'      => 'required|exists:genders, GenderID',
            'NationalityID' => 'required|exists:nationalities, NationalityID',
            'Phone'         => 'required|string|max:20',
            'Address'       => 'required|string|max:100',
        ]);

        Student::create($validateData);               //instead Insert Into SQL statement

        // return redirect()->route(student.stdList)->with('success', 'Student Record Has been Inserted Successfully');

    }
}
