<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use Illuminate\Http\Request;

class LecturerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lecturers = Lecturer::withCount('courses')->latest()->get();

        $totalLecturer = Lecturer::count();
        $totalCourse = \App\Models\Course::count();

        return view('lecturers.index', [
            'title' => 'Lecturer',
            'lecturers' => $lecturers,
            'totalLecturer' => $totalLecturer,
            'totalCourse' => $totalCourse,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('lecturers.create', [
            'title' => 'Create Lecturer',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_dosen' => ['required', 'string', 'max:255'],
            'nidn' => ['required', 'digits:10', 'unique:lecturers,nidn'],
            'email' => ['required', 'email', 'unique:lecturers,email'],
            'no_telepon' => ['required', 'digits_between:10,15'],
        ]);

        Lecturer::create($validated);

        return to_route('lecturers.index')
            ->withSuccess('Data Lecturer berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lecturer $lecturer)
    {
        return view('lecturers.show', [
            'title' => 'Show Lecturer',
            'lecturer' => $lecturer,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lecturer $lecturer)
    {
        return view('lecturers.edit', [
            'title' => 'Edit Lecturer',
            'lecturer' => $lecturer,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lecturer $lecturer)
    {
        $validated = $request->validate([
            'nama_dosen' => ['required', 'string', 'max:255'],
            'nidn' => ['required', 'digits:10', 'unique:lecturers,nidn,' . $lecturer->id],
            'email' => ['required', 'email', 'unique:lecturers,email,' . $lecturer->id],
            'no_telepon' => ['required', 'digits_between:10,15'],
        ]);

        $lecturer->update($validated);

        return to_route('lecturers.index')
            ->withSuccess('Data Lecturer berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lecturer $lecturer)
    {
        $lecturer->delete();

        return to_route('lecturers.index')
            ->withSuccess('Data Lecturer berhasil dihapus!');
    }
}