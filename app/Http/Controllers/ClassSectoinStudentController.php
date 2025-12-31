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
    public function index()
    {
        //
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
        //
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
