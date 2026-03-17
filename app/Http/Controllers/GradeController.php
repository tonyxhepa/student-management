<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGradeRequest;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function create(Student $student): View
    {
        return view('grades.create', compact('student'));
    }

    public function store(StoreGradeRequest $request, Student $student): RedirectResponse
    {
        $student->grades()->create($request->validated());

        return redirect()->route('students.show', $student)->with('success', 'Grade added successfully.');
    }

    public function edit(Grade $grade): View
    {
        return view('grades.edit', compact('grade'));
    }

    public function update(StoreGradeRequest $request, Grade $grade): RedirectResponse
    {
        $grade->update($request->validated());

        return redirect()->route('students.show', $grade->student_id)->with('success', 'Grade updated successfully.');
    }

    public function destroy(Grade $grade): RedirectResponse
    {
        $studentId = $grade->student_id;
        $grade->delete();

        return redirect()->route('students.show', $studentId)->with('success', 'Grade deleted successfully.');
    }
}
