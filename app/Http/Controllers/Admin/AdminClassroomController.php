<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use Illuminate\Http\Request;

class AdminClassroomController extends Controller
{
    public function index(Request $request)
{
    $search = trim($request->search);

    $classrooms = Classroom::with('students')
        ->when($search !== '', function ($query) use ($search) {
            $query->where(function ($q) use ($search) {

                
                $q->where('name_classroom', 'like', "%{$search}%")

                  
                  ->orWhereHas('students', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });

            });
        })
        ->paginate(5)
        ->withQueryString();

    return view('admin.classroom.admin-classroom', [
        'title' => 'classrooms',
        'classrooms' => $classrooms
    ]);
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_classroom' => 'required|string|max:50|unique:classrooms,name_classroom',
        ]);

        Classroom::create($validated);

        return back()->with('success', 'Classroom berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $classroom = Classroom::findOrFail($id);

        try {
            $validated = $request->validate([
                'name_classroom' => 'required|string|max:50|unique:classrooms,name_classroom,' . $id,
            ]);

            $classroom->update($validated);

            return back()->with('success', 'Classroom berhasil diperbarui!');
        } 
        catch (\Illuminate\Validation\ValidationException $e) {
            
            return back()
                ->withErrors($e->validator)
                ->with('edit_id', $id)
                ->withInput();
        }
    }
}
