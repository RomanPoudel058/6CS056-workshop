<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $user = $this->authenticatedUser($request);
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $searchTerm = trim($validated['search'] ?? '');

        $courses = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        if ($searchTerm !== '') {
            $courses->whereLike('name', "%{$searchTerm}%");
        }

        return response()->json(
            $courses
                ->orderBy('id')
                ->get(['id', 'name', 'duration', 'fee', 'difficulty', 'is_active'])
        );
    }

    public function index(Request $request): View
    {
        $user = $this->authenticatedUser($request);

        return view('course.list', [
            'courses' => $user->role === 'admin'
                ? Course::orderBy('id')->get()
                : $user->courses()->orderBy('id')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authenticatedUser($request);

        return view('course.create');
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $user = $this->authenticatedUser($request);

        $course = $user->courses()->create($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Request $request, Course $course): View
    {
        $this->authorizeCourseManagement($request, $course);

        return view('course.detail', [
            'course' => $course,
        ]);
    }

    public function edit(Request $request, Course $course): View
    {
        $this->authorizeCourseManagement($request, $course);

        return view('course.edit', [
            'course' => $course,
        ]);
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        $this->authorizeCourseManagement($request, $course);
        $course->update($request->validated());

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeCourseManagement($request, $course);
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function authenticatedUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }

    private function authorizeCourseManagement(Request $request, Course $course): void
    {
        $user = $this->authenticatedUser($request);

        Gate::forUser($user)->authorize('manage-course', $course);
    }
}
