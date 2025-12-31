<?php

namespace App\Http\Controllers;

use App\Models\ClassSection;
use App\Models\ClassSectoinStudent;
use App\Models\Student;
use Illuminate\Http\Request;

class ClassSectionStudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ClassSection $classSection)
    {
        $students = $classSection->students;

        return view('class-section-students.index', compact('classSection', 'students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::all();
        $classSections = ClassSection::with(['schoolClass', 'schoolSection'])->get();

        return view('ClassSectionStudents.create', compact('students', 'classSections'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'class_section_id' => 'required|exists:class_sections,id',
        ]);

        // Check if assignment already exists
        // $existingAssignment = ClassSectionStudent::where('student_id', $validated['student_id'])
        //     ->where('class_section_id', $validated['class_section_id'])
        //     ->first();

        // if ($existingAssignment) {
        //     return back()->withErrors(['error' => 'هذا الطالب مسجل بالفعل في هذا الصف الشعبي.']);
        // }

        // Create the assignment
        ClassSectoinStudent::create([
            'student_id' => $validated['student_id'],
            'class_section_id' => $validated['class_section_id'],
        ]);

        return redirect()->route('class-section-students.index', $validated['class_section_id'])
            ->with('success', 'تم تسجيل الطالب في الصف الشعبي بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClassSectoinStudent $classSectoinStudent)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClassSectoinStudent $classSectoinStudent)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClassSectoinStudent $classSectoinStudent)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClassSectoinStudent $classSectoinStudent)
    {
        //
    }
}
