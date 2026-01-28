<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;

class AdminSubjectController extends Controller
{
    public function index(Request $request)
{
    $search = trim($request->search);

    $subjects = Subject::query()
        ->when($search !== '', function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('teachers', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        })
        ->with('teachers')
        ->paginate(10)
        ->withQueryString();

    return view('admin.subject.admin-subject', [
        'title' => 'Data Mata Pelajaran',
        'subjects' => $subjects,
    ]);
}


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ]);

        Subject::create($request->only(['name', 'description']));

        return redirect()->back()->with('success', 'Subject berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
{
    $subject = Subject::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'description' => 'required|string|max:255',
    ]);

    $subject->update($validated);

    return back()->with('success', 'Data mata pelajaran berhasil diperbarui!');
}


    // public function destroy(string $id)
    // {
    //     $subject = Subject::with('teachers')->findOrFail($id);
    //     $subject->teachers()->delete();
    //     $subject->delete();

    //     return redirect()->back()->with('success', 'Subject dan semua guru terkait berhasil dihapus!');
    // }
}