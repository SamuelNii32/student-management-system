<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Models\Professor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('courses.index', [
            'courses' => Course::with(['professor', 'students'])->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('courses.create', [
            'professors' => Professor::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourseRequest $request)
    {
        Course::create($request->validated());
        Session::flash('success', 'Course added successfully');
        return redirect()->route('courses.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        return view('courses.edit', [
            'course' => $course,
            'professors' => Professor::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourseRequest $request, Course $course)
    {
        $course->update($request->validated());
        Session::flash('success', 'Course updated successfully');
        return redirect()->route('courses.index');
    }

    /**
     * Soft delete the specified resource.
     */
    public function trash($id)
    {
        Course::destroy($id);
        Session::flash('success', 'Course trashed successfully');
        return redirect()->route('courses.index');
    }

    /**
     * Permanently delete the specified resource.
     */
    public function destroy($id)
    {
        $course = Course::withTrashed()->where('id', $id)->first();
        $course->forceDelete();
        Session::flash('success', 'Course deleted successfully');
        return redirect()->route('courses.index');
    }

    /**
     * Restore the soft deleted resource.
     */
    public function restore($id)
    {
        $course = Course::withTrashed()->where('id', $id)->first();
        $course->restore();
        Session::flash('success', 'Course restored successfully');
        return redirect()->route('courses.trashed');
    }
}
