<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\Subject;
use Illuminate\Http\Request;

class AdminTeacherController extends Controller
{
    public function index(Request $request)
    {
    $search = trim($request->search);

    $teachers = Teacher::with('subject')
        ->when($search !== '', function ($query) use ($search) {
            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")

                  // search subject name
                  ->orWhereHas('subject', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });

            });
        })
        ->paginate(10)
        ->withQueryString();

    $subjects = Subject::all();

    return view('admin.teacher.admin-teacher', [
        'title' => 'Data Guru',
        'teachers' => $teachers,
        'subjects' => $subjects,
    ]);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:teachers,email',
            'subject_id' => 'required|exists:subjects,id',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
        ]);

        Teacher::create($validated);

        return back()->with('success', 'Data guru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
{
    $teacher = Teacher::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:100|unique:teachers,email,' . $teacher->id,
        'subject_id' => 'required|exists:subjects,id',
        'phone' => 'required|string|max:20',
        'address' => 'required|string|max:255',
    ]);

    $teacher->update($validated);

    return redirect()->back()->with('success', 'Data guru berhasil diperbarui!');
}


    public function destroy(string $id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();

        return back()->with('success', 'Data berhasil dihapus!');
    }
}
