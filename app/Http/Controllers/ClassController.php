<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClassRequest;
use App\Models\StudentClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClassController extends Controller
{
    public function index(): View
    {
        $classes = StudentClass::withCount('students')->latest()->paginate(15);

        return view('classes.index', compact('classes'));
    }

    public function create(): View
    {
        return view('classes.create');
    }

    public function store(StoreClassRequest $request): RedirectResponse
    {
        StudentClass::create($request->validated());

        return redirect()->route('classes.index')->with('success', 'Class created successfully.');
    }

    public function show(StudentClass $class): View
    {
        $class->load('students');

        return view('classes.show', compact('class'));
    }

    public function edit(StudentClass $class): View
    {
        return view('classes.edit', compact('class'));
    }

    public function update(StoreClassRequest $request, StudentClass $class): RedirectResponse
    {
        $class->update($request->validated());

        return redirect()->route('classes.show', $class)->with('success', 'Class updated successfully.');
    }

    public function destroy(StudentClass $class): RedirectResponse
    {
        $class->delete();

        return redirect()->route('classes.index')->with('success', 'Class deleted successfully.');
    }
}
