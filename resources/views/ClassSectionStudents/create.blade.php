{{-- resources/views/class-section-students/create.blade.php --}}
@extends('layouts.app')

@section('title', 'تسجيل طالب في صف شعبي')

@section('content')
    <div class="space-y-6">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">تسجيل طالب في صف مدرسي</h1>
                <p class="text-slate-500 mt-1">تسجيل طالب في صف مدرسي محدد</p>
            </div>
            <a href="{{ route('ClassSectionStudent.index', ['classSection' => request('class_section_id') ?? 0]) }}"
                class="inline-flex items-center justify-center gap-2 bg-slate-600 text-white px-4 py-2.5 rounded-lg hover:bg-slate-700 transition-colors font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                العودة إلى القائمة
            </a>
        </div>

        {{-- Assignment Form --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <form action="{{ route('ClassSectionStudent.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Student Selection --}}
                    <div>
                        <label for="student_id" class="block text-sm font-medium text-slate-700 mb-2">
                            الطالب
                        </label>
                        <select name="student_id" id="student_id" required
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">اختر الطالب</option>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}"
                                    {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->fname }} {{ $student->mname }} {{ $student->lname }}
                                    @if ($student->national_id_number)
                                        ({{ $student->national_id_number }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Class Section Selection --}}
                    <div>
                        <label for="class_section_id" class="block text-sm font-medium text-slate-700 mb-2">
                            الصف المدرسي
                        </label>
                        <select name="class_section_id" id="class_section_id" required
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">اختر الصف المدرسي</option>
                            @foreach ($classSections as $classSection)
                                <option value="{{ $classSection->id }}"
                                    {{ old('class_section_id') == $classSection->id ? 'selected' : '' }}>
                                    {{ $classSection->schoolClass->name ?? 'N/A' }} -
                                    {{ $classSection->schoolSection->name ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_section_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-slate-200">
                    <a href="{{ route('ClassSectionStudent.index', ['classSection' => request('class_section_id') ?? 0]) }}"
                        class="px-5 py-2.5 border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">
                        إلغاء
                    </a>
                    <button type="submit"
                        class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                        تسجيل الطالب
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
