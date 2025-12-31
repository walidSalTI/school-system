{{-- resources/views/students/show.blade.php --}}
@extends('layouts.app')

@section('title', 'عرض بيانات الطالب')
@section('page-title', 'عرض بيانات الطالب')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    {{-- Header with Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('students.index') }}" class="text-slate-500 hover:text-slate-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h1 class="text-2xl font-bold text-slate-800">عرض بيانات الطالب</h1>
        </div>
        
        <div class="flex gap-3">
            <a href="{{ route('students.edit', $student) }}"
                class="inline-flex items-center gap-2 bg-amber-600 text-white px-4 py-2.5 rounded-lg hover:bg-amber-700 transition-colors font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                تعديل
            </a>
            <button onclick="confirmDelete({{ $student->id }}, '{{ $student->fname }} {{ $student->lname }}')"
                class="inline-flex items-center gap-2 bg-red-600 text-white px-4 py-2.5 rounded-lg hover:bg-red-700 transition-colors font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                حذف
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        {{-- Student Profile Header --}}
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6">
            <div class="flex flex-col md:flex-row items-center gap-6">
                {{-- Profile Image --}}
                <div class="relative">
                    <div class="w-32 h-32 rounded-full bg-white border-4 border-white overflow-hidden">
                        @if($student->image)
                            <img src="{{ asset('images/students/' . $student->image) }}" 
                                alt="{{ $student->fname }} {{ $student->lname }}" 
                                class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-blue-100 flex items-center justify-center">
                                <span class="text-blue-600 text-3xl font-bold">
                                    {{ mb_substr($student->fname, 0, 1) }}{{ mb_substr($student->lname, 0, 1) }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Student Info --}}
                <div class="text-white flex-1 text-center md:text-right">
                    <h2 class="text-2xl font-bold mb-2">
                        {{ $student->fname }} {{ $student->mname }} {{ $student->lname }}
                    </h2>
                    <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                        @if($student->phone_number)
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span dir="ltr">{{ $student->phone_number }}</span>
                            </div>
                        @endif
                        
                        @if($student->national_id_number)
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                </svg>
                                <span dir="ltr">{{ $student->national_id_number }}</span>
                            </div>
                        @endif
                        
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>{{ $student->created_at->format('Y/m/d') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Student Details --}}
        <div class="p-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- Personal Information --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">المعلومات الشخصية</h3>
                    
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-slate-500 mb-1">الاسم الكامل</p>
                                <p class="font-medium text-slate-800">
                                    {{ $student->fname }} {{ $student->mname }} {{ $student->lname }}
                                </p>
                            </div>
                            
                            @if($student->national_id_number)
                            <div>
                                <p class="text-sm text-slate-500 mb-1">رقم الهوية الوطنية</p>
                                <p class="font-medium text-slate-800" dir="ltr">{{ $student->national_id_number }}</p>
                            </div>
                            @endif
                        </div>
                        
                        @if($student->location)
                        <div>
                            <p class="text-sm text-slate-500 mb-1">العنوان</p>
                            <p class="font-medium text-slate-800">{{ $student->location }}</p>
                        </div>
                        @endif
                        
                        @if($student->parent_job)
                        <div>
                            <p class="text-sm text-slate-500 mb-1">وظيفة ولي الأمر</p>
                            <p class="font-medium text-slate-800">{{ $student->parent_job }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Contact Information --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">معلومات التواصل</h3>
                    
                    <div class="space-y-4">
                        @if($student->phone_number)
                        <div>
                            <p class="text-sm text-slate-500 mb-1">رقم هاتف الطالب</p>
                            <p class="font-medium text-slate-800" dir="ltr">{{ $student->phone_number }}</p>
                        </div>
                        @endif
                        
                        @if($student->fphone_number)
                        <div>
                            <p class="text-sm text-slate-500 mb-1">رقم هاتف الأب</p>
                            <p class="font-medium text-slate-800" dir="ltr">{{ $student->fphone_number }}</p>
                        </div>
                        @endif
                        
                        @if($student->mphone_number)
                        <div>
                            <p class="text-sm text-slate-500 mb-1">رقم هاتف الأم</p>
                            <p class="font-medium text-slate-800" dir="ltr">{{ $student->mphone_number }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Documents Section --}}
                <div class="lg:col-span-2 space-y-6">
                    <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">المستندات والشهادات</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Certificate 9 --}}
                        <div class="bg-slate-50 rounded-xl p-4">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-medium text-slate-800">شهادة الصف التاسع</h4>
                                @if($student->certificate_9)
                                    <a href="{{ asset('storage/' . $student->certificate_9) }}" 
                                       target="_blank"
                                       class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 text-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        عرض المستند
                                    </a>
                                @else
                                    <span class="text-sm text-slate-400">غير مرفوع</span>
                                @endif
                            </div>
                        </div>

                        {{-- Certificate 12 --}}
                        <div class="bg-slate-50 rounded-xl p-4">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-medium text-slate-800">شهادة الصف الثاني عشر</h4>
                                @if($student->certificate_12)
                                    <a href="{{ asset('storage/' . $student->certificate_12) }}" 
                                       target="_blank"
                                       class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 text-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        عرض المستند
                                    </a>
                                @else
                                    <span class="text-sm text-slate-400">غير مرفوع</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Timestamps --}}
            <div class="mt-8 pt-6 border-t border-slate-200">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="text-sm">
                        <p class="text-slate-500">تاريخ التسجيل</p>
                        <p class="font-medium text-slate-800">{{ $student->created_at->format('Y/m/d h:i A') }}</p>
                    </div>
                    
                    @if($student->updated_at != $student->created_at)
                    <div class="text-sm">
                        <p class="text-slate-500">آخر تحديث</p>
                        <p class="font-medium text-slate-800">{{ $student->updated_at->format('Y/m/d h:i A') }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div id="deleteModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeDeleteModal()"></div>
    <div
        class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white rounded-xl shadow-xl p-6 w-full max-w-md">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2">تأكيد الحذف</h3>
            <p class="text-slate-600 mb-6">هل أنت متأكد من حذف الطالب <span id="deleteStudentName"
                    class="font-semibold"></span>؟</p>
            <div class="flex gap-3 justify-center">
                <button type="button" onclick="closeDeleteModal()"
                    class="px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">
                    إلغاء
                </button>
                <form id="deleteForm" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                        حذف
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function confirmDelete(id, name) {
        const modal = document.getElementById('deleteModal');
        const deleteForm = document.getElementById('deleteForm');
        const deleteStudentName = document.getElementById('deleteStudentName');
        
        deleteForm.action = `/students/${id}`;
        deleteStudentName.textContent = name;
        modal.classList.remove('hidden');
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.add('hidden');
    }
</script>
@endpush