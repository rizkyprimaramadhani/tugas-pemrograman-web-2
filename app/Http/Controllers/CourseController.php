<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::with('lecturer')->latest()->get();

        $totalLecturer = \App\Models\Lecturer::count();

        return view('courses.index', [
            'title' => 'Course',
            'courses' => $courses,                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      
            'totalLecturer' => $totalLecturer,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lecturers = Lecturer::all();

        return view('courses.create', [
            'title' => 'Create Course',
            'lecturers' => $lecturers,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lecturer_id' => ['required', 'exists:lecturers,id'],
            'kode_mk' => ['required', 'string', 'max:255', 'unique:courses,kode_mk'],
            'nama_mk' => ['required', 'string', 'max:255'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'kelas' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
        ]);

        Course::create($validated);

        return to_route('courses.index')->withSuccess('Data Course Berhasil Ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        return view('courses.show', [
        'title' => 'Show Course',
        'course' => $course,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        $lecturers = Lecturer::all();

        return view('courses.edit', [
            'title' => 'Edit Course',
            'course' => $course,
            'lecturers' => $lecturers,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
            $validated = $request->validate([
            'lecturer_id' => ['required', 'exists:lecturers,id'],
            'kode_mk' => ['required', 'string', 'max:255', 'unique:courses,kode_mk,' . $course->id],
            'nama_mk' => ['required', 'string', 'max:255'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'kelas' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
        ]);

        $course->update($validated);

        return to_route('courses.index')->withSuccess('Data Course Berhasil Diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();

        return to_route('courses.index')->withSuccess('Data Course Berhasil Dihapus!');
    }
}