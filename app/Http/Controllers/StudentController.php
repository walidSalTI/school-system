<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use App\Models\Subject;
use Ramsey\Uuid\Type\Integer;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subjects = Subject::all();
        $students = Student::all();
        return view('students.index', compact('subjects', 'students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(int $step)
    {
        switch ($step) {
            case 1:
                return view('students.create.step1');
                break;
            case 2:
                return view('students.create.step2');
                break;
            case 3:
                return view('students.create.step3');
                break;
            case 4:
                return view('students.create.step4');
                break;
            default:
                return view('students.create.step1');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function postStep1(Request $request)
    {
        $data = $request->validate([
            'fname' => 'required|string|max:50',
            'mname' => 'nullable|string|max:50',
            'lname' => 'required|string|max:50',
            'mother_fname' => 'nullable|string|max:50',
            'mother_mname' => 'nullable|string|max:50',
            'mother_lname' => 'nullable|string|max:50',
            'phone_number' => 'nullable|string|max:15|unique:students,phone_number',
            'fphone_number' => 'nullable|string|max:15',
            'mphone_number' => 'nullable|string|max:15',
            'birth_date' => 'nullable|date',
            'khanah_name' => 'nullable|string',
            'khanah_number'=> 'nullable|numeric',
            'parent_job' => 'nullable|string|max:100',
            'national_id_number' => 'nullable|string|max:20|unique:students,national_id_number',
            'certificate_9' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'certificate_12' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $imageName = 'default_image.png';
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . "." . $image->getClientOriginalExtension();
            $image->move(public_path('images/students'), $imageName);
        }
        if ($request->hasFile('certificate_9')) {
            $certificate_9 = $request->file('certificate_9');
            $certificate_9Name = time() . "." . $certificate_9->getClientOriginalExtension();
            $certificate_9->move(public_path('certificate_9/'), $certificate_9Name);
            $data['certificate_9'] = $certificate_9Name;
        }
        if ($request->hasFile('certificate_12')) {
            $certificate_12 = $request->file('certificate_12');
            $certificate_12Name = time() . "." . $certificate_12->getClientOriginalExtension();
            $certificate_12->move(public_path('certificate_12/'), $certificate_12Name);
            $data['certificate_12'] = $certificate_12Name;
        }

        // Store in session
        $student = $request->session()->get('student', new \App\Models\Student());
        $student->fill($data);
        $request->session()->put('student', $student);
        // $student = Student::create([
        //     'fname' => $request->fname,
        //     'mname' => $request->mname,
        //     'lname' => $request->lname,
        //     'phone_number' => $request->phone_number,
        //     'fphone_number' => $request->fphone_number,
        //     'mphone_number' => $request->mphone_number,
        //     'parent_job' => $request->parent_job,
        //     'national_id_number' => $request->national_id_number,
        //     'certificate_9' => $request->certificate9,
        //     'certificate_12' => $request->certificate12,
        //     'location' => $request->location,
        //     'image' => $imageName,
        // ]);

        return redirect()->route('students.create', ['step' => 2]);
    }
    public function postStep2(Request $request)
    {

        return redirect()->route('students.create', ['step' => 3]);
    }
    public function postStep3(Request $request)
    {

        return redirect()->route('students.create', ['step' => 4]);
    }
    public function postStep4(Request $request)
    {

        return redirect()->route('students.store');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {

        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'fname' => 'nullable|string|max:50',
            'mname' => 'nullable|string|max:50',
            'lname' => 'nullable|string|max:50',
            'phone_number' => 'nullable|string|max:15|unique:students,phone_number,' . $student->id,
            'fphone_number' => 'nullable|string|max:15',
            'mphone_number' => 'nullable|string|max:15',
            'parent_job' => 'nullable|string|max:100',
            'national_id_number' => 'nullable|string|max:20|unique:students,national_id_number,' . $student->id,
            'certificate_9' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'certificate_12' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . "." . $image->getClientOriginalExtension();
            if ($student->image && $student->image !== 'default_image.png') {
                unlink(public_path('images/students/' . $student->image));
            }
            $image->move(public_path('images/students'), $imageName);
            $student->image = $imageName;
        }
        if ($request->hasFile('certificate_9')) {
            $certificate_9 = $request->file('certificate_9');
            $certificate_9Name = time() . "." . $certificate_9->getClientOriginalExtension();
            if (isset($student->certificate_9)) {
                unlink(public_path('certificate_9/' . $student->certificate_9));
            }
            $certificate_9->move(public_path('certificate_9/'), $certificate_9Name);
            $student->certificate_9 = $certificate_9Name;
        }
        if ($request->hasFile('certificate_12')) {
            $certificate_12 = $request->file('certificate_12');
            $certificate_12Name = time() . "." . $certificate_12->getClientOriginalExtension();
            if (isset($student->certificate_12)) {
                unlink(public_path('certificate_12/' . $student->certificate_12));
            }
            $certificate_12->move(public_path('certificate_12/'), $certificate_12Name);
            $student->certificate_12 = $certificate_12Name;
        }
        $student->update($request->only([
            'fname',
            'mname',
            'lname',
            'phone_number',
            'fphone_number',
            'mphone_number',
            'parent_job',
            'national_id_number',
            'location',
        ]));


        return redirect()->route('students.show', $student)
            ->with('success', 'تم تعديل الطالب بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        // حذف الصورة إذا كانت موجودة
        if ($student->image && $student->image !== 'default_image.png') {
            unlink(public_path('images/students/' . $student->image));
        }

        // حذف ملفات الشهادات إذا كانت موجودة
        if ($student->certificate_9) {
            unlink(public_path('certificate_9/' . $student->certificate_9));
        }

        if ($student->certificate_12) {
            unlink(public_path('certificate_12/' . $student->certificate_12));
        }

        $student->delete();
        return redirect()->route('students.index')
            ->with('success', 'تم حذف الطالب بنجاح.');
    }
}
