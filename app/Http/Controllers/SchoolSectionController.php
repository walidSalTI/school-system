<?php

namespace App\Http\Controllers;

use App\Models\SchoolSection;
use Illuminate\Http\Request;

class SchoolSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schoolSections = SchoolSection::all();
        return view('SchoolSections.index', compact('schoolSections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('SchoolSections.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:school_sections,name',
        ]);

        SchoolSection::create([
            'name' => $request->name,
        ]);

        return redirect()->route('SchoolSection.index')
            ->with('success', 'تم إضافة الشعبة بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SchoolSection $schoolSection)
    {
        return view('SchoolSections.show', compact('schoolSection'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SchoolSection $schoolSection)
    {
        return view('SchoolSections.edit', compact('schoolSection'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SchoolSection $schoolSection)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:school_sections,name,'.$schoolSection->id,
        ]);

        $schoolSection->update([
            'name' => $request->name,
        ]);

        return redirect()->route('SchoolSection.index')
            ->with('success', 'تم تعديل الشعبة بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SchoolSection $schoolSection)
    {
        // حذف الشعبة من قاعدة البيانات
        $schoolSection->delete();

        return redirect()->route('SchoolSection.index')
            ->with('success', 'تم حذف الشعبة بنجاح.');
    }
}
