<?php

namespace App\Http\Controllers;

use App\Models\Classroom;

class ClassroomController extends Controller
{
    public function index()
    {
        $classroom = Classroom::all(); 
        return view('classrooms', [
            'title' => 'Classrooms', 
            'classrooms' => $classroom
        ]);
    }
        public function adminIndex()
    {
        $classroom = Classroom::all();

        // Mengarah ke resources/views/admin/classroom.blade.php
        return view('admin.classrooms', [ 
            'title' => 'Data Classroom (Admin)',
            'classrooms' => $classroom
        ]);
    }
}