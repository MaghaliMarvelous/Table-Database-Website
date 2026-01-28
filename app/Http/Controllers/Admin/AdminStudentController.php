<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\Request;

class AdminStudentController extends Controller
{
    public function index(Request $request)
    {
    $search = $request->search;

    $students = Student::with('classroom')
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('date_of_birth', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")

                  // search by classroom name
                  ->orWhereHas('classroom', function ($classroomQuery) use ($search) {
                      $classroomQuery->where('name_classroom', 'like', "%{$search}%");
                  });

            });
        })
        ->paginate(12)
        ->withQueryString();

    $classrooms = Classroom::all();

    return view('admin.student.admin-students', [
        'title' => 'Data Siswa',
        'students' => $students,
        'classrooms' => $classrooms,
        'search' => $search,
    ]);
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'date_of_birth'     => 'required|date',
            'email'        => 'required|email|unique:students,email',
            'classroom_id' => 'required|exists:classrooms,id',
            'address'      => 'required|string|max:255',
        ]);

        Student::create($validated);

        return back()->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'date_of_birth'     => 'required|date',
            'email'        => "required|email|unique:students,email,$student->id",
            'classroom_id' => 'required|exists:classrooms,id',
            'address'      => 'required|string|max:255',
            
        ]);

        $student->update($validated);

        return back()->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return back()->with('success', 'Data berhasil dihapus!');
    }
}
