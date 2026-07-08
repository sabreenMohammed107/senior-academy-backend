<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseRequest;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        return view('admin.courses.index', [
            'courses' => Course::query()->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.courses.form', ['course' => new Course()]);
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['syllabus'], $data['cover']);

        if ($request->hasFile('syllabus')) {
            $data['syllabus_path'] = $request->file('syllabus')->store('courses/syllabi', 'public');
        }
        if ($request->hasFile('cover')) {
            $data['cover_image'] = $request->file('cover')->store('courses/covers', 'public');
        }

        Course::create($data);

        return redirect()->route('admin.courses.index')->with('status', 'Course created successfully.');
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.form', ['course' => $course]);
    }

    public function update(StoreCourseRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();
        unset($data['syllabus'], $data['cover']);

        if ($request->hasFile('syllabus')) {
            if ($course->syllabus_path) {
                Storage::disk('public')->delete($course->syllabus_path);
            }
            $data['syllabus_path'] = $request->file('syllabus')->store('courses/syllabi', 'public');
        }
        if ($request->hasFile('cover')) {
            if ($course->cover_image) {
                Storage::disk('public')->delete($course->cover_image);
            }
            $data['cover_image'] = $request->file('cover')->store('courses/covers', 'public');
        }

        $course->update($data);

        return redirect()->route('admin.courses.index')->with('status', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        if ($course->syllabus_path) {
            Storage::disk('public')->delete($course->syllabus_path);
        }
        if ($course->cover_image) {
            Storage::disk('public')->delete($course->cover_image);
        }
        $course->delete();

        return redirect()->route('admin.courses.index')->with('status', 'Course deleted successfully.');
    }
}
