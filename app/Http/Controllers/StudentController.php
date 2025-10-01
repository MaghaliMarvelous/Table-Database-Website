<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $students = [
        //     [
        //     'id' => 1,
        //     'name' => 'Adrik',
        //     'class' => 'X PPLG 2',
        //     'email' => 'adrikk@mail.com',
        //     'address' => 'Undaan, Kudus',
        //     ],

        //     [
        //     'id' => 2,
        //     'name' => 'Rakha',
        //     'class' => 'XI PPLG 1',
        //     'email' => 'romania@mail.com',
        //     'address' => 'Surabaya',
        //     ],

        //     [
        //     'id' => 3,
        //     'name' => 'Zaky',
        //     'class' => 'XI PPLG 1',
        //     'email' => 'robert@mail.com',
        //     'address' => 'Bekasi',
        //     ],

        //     [
        //     'id' => 4,
        //     'name' => 'Galih',
        //     'class' => 'XI PPLG 1',
        //     'email' => 'guyfromforntie@mail.com',
        //     'address' => 'Bekasi',
        //     ],

        //     [
        //     'id' => 5,
        //     'name' => 'Raden',
        //     'class' => 'XI PPLG 1',
        //     'email' => 'denden@mail.com',
        //     'address' => 'Banten',
        //     ]
        // ];

        $students = Student::all();

        return view('student', compact('students'))->with('judul', 'Students');

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
