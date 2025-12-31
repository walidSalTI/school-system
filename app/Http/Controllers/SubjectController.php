<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;


class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subjects = Subject::all();
        return view('subjects.index', compact('subjects'));
    }

    /** 
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('subjects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:subjects,name',
        ]);
        Subject::create([
            'name' => $data['name'],
        ]);

        return redirect()->route('subjects.index')
            ->with('success', 'تم إضافة المادة الدراسية بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Subject $subject)
    {
        return view('subjects.show', compact('subject'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:subjects,name',
        ]);
        $subject->update([
            'name' => $data['name'],
        ]);

        return redirect()->route('subjects.index')
            ->with('success', 'تم تعديل المادة الدراسية بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subject $subject)
    {
        // حذف الموضوع من قاعدة البيانات
        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'تم حذف المادة الدراسية بنجاح.');
    }
}
