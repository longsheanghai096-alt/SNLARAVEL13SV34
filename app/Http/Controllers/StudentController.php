<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    //1.
    public function displayStudent()
    {
        return view('student.listStudent');
    }
    //2.
    public function getStudentbyid($id){
        // Implementation for fetching student by ID
        return view('student.listStudent')->with($id, 'studentid');
    }
}
