{{-- resources/views/class-section-students/index.blade.php --}}
@extends('layouts.app')

@section('title', 'طلاب الصف الشعبي')

@section('content')
    <div class="space-y-6">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    طلاب {{ $classSection->schoolClass->name ?? 'N/A' }} - {{ $classSection->schoolSection->name ?? 'N/A' }}
                </h1>
                <p class="text-slate-500 mt-1">قائمة الطلاب المسجلين في هذا الصف الشعبي</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('class-section-students.create') }}"
                    class="inline-flex items-center justify-center gap-2 bg-blue-600 text-white px-4 py-2.5 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    تسجيل طالب جديد
                </a>
                <a href="{{ route('ClassSection.index') }}"
                    class="inline-flex items-center justify-center gap-2 bg-slate-600 text-white px-4 py-2.5 rounded-lg hover:bg-slate-700 transition-colors font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    العودة إلى الأقسام
                </a>
            </div>
        </div>

        {{-- Students Count Card --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-blue-600 font-medium">إجمالي الطلاب</p>
                        <p class="text-2xl font-bold text-slate-800 mt-2">{{ $students->count() }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-emerald-600 font-medium">الصف الدراسي</p>
                        <p class="text-2xl font-bold text-slate-800 mt-2">{{ $classSection->schoolClass->name ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-emerald-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-violet-50 border border-violet-200 rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-violet-600 font-medium">الشعبة</p>
                        <p class="text-2xl font-bold text-slate-800 mt-2">{{ $classSection->schoolSection->name ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-violet-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Students Table --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="text-right px-6 py-4 text-sm font-semibold text-slate-600">الطالب</th>
                            <th class="text-right px-6 py-4 text-sm font-semibold text-slate-600">رقم الهوية الوطنية</th>
                            <th class="text-right px-6 py-4 text-sm font-semibold text-slate-600">رقم الهاتف</th>
                            <th class="text-right px-6 py-4 text-sm font-semibold text-slate-600">تاريخ التسجيل في الصف</th>
                            <th class="text-center px-6 py-4 text-sm font-semibold text-slate-600">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($students as $student)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center overflow-hidden">
                                            @if ($student->image)
                                                <img src="{{ asset('images/students/' . $student->image) }}"
                                                    alt="{{ $student->fname }} {{ $student->lname }}"
                                                    class="w-full h-full object-cover">
                                            @else
                                                <span class="text-blue-600 font-semibold">
                                                    {{ mb_substr($student->fname, 0, 1) }}{{ mb_substr($student->lname, 0, 1) }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-right">
                                            <span class="font-medium text-slate-800 block">
                                                {{ $student->fname }} {{ $student->mname }} {{ $student->lname }}
                                            </span>
                                            @if ($student->parent_job)
                                                <span class="text-xs text-slate-500">{{ $student->parent_job }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $student->national_id_number ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    @if ($student->phone_number)
                                        <div class="flex flex-col">
                                            <span>{{ $student->phone_number }}</span>
                                            @if ($student->fphone_number || $student->mphone_number)
                                                <div class="text-xs text-slate-400 mt-1">
                                                    @if ($student->fphone_number)
                                                        <div>الأب: {{ $student->fphone_number }}</div>
                                                    @endif
                                                    @if ($student->mphone_number)
                                                        <div>الأم: {{ $student->mphone_number }}</div>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $student->pivot->created_at->format('Y/m/d') }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('students.show', $student) }}"
                                            class="p-2 text-slate-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                            title="عرض">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <form
                                            action="{{ route('class-section-students.destroy', [$classSection, $student]) }}"
                                            method="POST" class="inline"
                                            onsubmit="return confirm('هل أنت متأكد من إزالة هذا الطالب من الصف الشعبي؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-slate-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                                title="إزالة من الصف">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                                        </svg>
                                        <p class="text-slate-500">لا يوجد طلاب مسجلين في هذا الصف الشعبي</p>
                                        <a href="{{ route('class-section-students.create') }}"
                                            class="text-blue-600 hover:underline">تسجيل طالب جديد</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
    