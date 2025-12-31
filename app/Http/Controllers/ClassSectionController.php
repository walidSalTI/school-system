<?php

namespace App\Http\Controllers;

use App\Models\ClassSection;
use App\Models\SchoolClass;
use App\Models\SchoolSection;
use Illuminate\Http\Request;

class ClassSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $classes = SchoolClass::all();
        $sections = SchoolSection::all();
        return view('ClassSections.index', compact('classes','sections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = SchoolClass::all();
        $sections = SchoolSection::all();

        return view('ClassSections.create', compact('classes', 'sections'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'sections' => 'required|array|min:1',
            'sections.*' => 'exists:school_sections,id'
        ]);

        $classId = $request->class_id;
        $sectionIds = $request->sections;

        // Get the class
        $class = SchoolClass::findOrFail($classId);

        // First, detach all existing sections for this class
        $class->sections()->detach();

        // Attach new sections
        $class->sections()->attach($sectionIds);

        return redirect()->route('ClassSection.index')
            ->with('success', 'تم ربط الشعب بالصف بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClassSection $classSection)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClassSection $classSection)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClassSection $classSection)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClassSection $classSection)
    {
        //
    }
}
