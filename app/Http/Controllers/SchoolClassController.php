<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schoolClasses = SchoolClass::all();
        return view('SchoolClasses.index', compact('schoolClasses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('SchoolClasses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // التحقق من البيانات
        $request->validate([
            'name' => 'required|string|max:100|unique:school_classes,name',
        ]);

        SchoolClass::create([
            'name' => $request->name,
        ]);

        return redirect()->route('SchoolClass.index')
            ->with('success', 'تم إضافة الصف بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SchoolClass $schoolClass)
    {
        return view('SchoolClasses.show', compact('schoolClass'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SchoolClass $schoolClass)
    {
        return view('SchoolClasses.edit', compact('schoolClass'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SchoolClass $schoolClass)
    {
        // التحقق من البيانات
        $validator = $request->validate([
            'name' => 'required|string|max:100|unique:school_classes,name,' . $schoolClass->id,
        ]);

        $schoolClass->update([
            'name' => $request->name,
        ]);

        return redirect()->route('SchoolClass.index')
            ->with('success', 'تم تعديل الصف بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SchoolClass $schoolClass)
    {
        // حذف الصف من قاعدة البيانات
        $schoolClass->delete();

        return redirect()->route('SchoolClass.index')
            ->with('success', 'تم حذف الصف بنجاح.');
    }
}
