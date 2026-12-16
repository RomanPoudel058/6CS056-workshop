<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    private const STUDENTS_PER_PAGE = 10;

    public function index(): View
    {
        return view('student.list');
    }

    public function data(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);
        $searchTerm = trim($validated['search'] ?? '');
        $currentPage = (int) ($validated['page'] ?? 1);
        $studentsQuery = Student::query();

        if ($searchTerm !== '') {
            $studentsQuery->whereLike('name', "%{$searchTerm}%");
        }

        $totalStudents = (clone $studentsQuery)->count();
        $lastPage = max(1, (int) ceil($totalStudents / self::STUDENTS_PER_PAGE));
        $currentPage = min($currentPage, $lastPage);
        $students = $studentsQuery
            ->orderBy('id')
            ->skip(($currentPage - 1) * self::STUDENTS_PER_PAGE)
            ->take(self::STUDENTS_PER_PAGE)
            ->get(['id', 'name', 'email', 'phone']);

        return response()->json([
            'students' => $students,
            'current_page' => $currentPage,
            'last_page' => $lastPage,
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(StoreStudentRequest $request)
    {
        $student = Student::create($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student)
    {
        return view('student.detail', [
            'student' => $student,
        ]);
    }

    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student,
        ]);
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update($request->validated());

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
