{{-- resources/views/students/step3.blade.php --}}
@extends('layouts.app')

@section('title', 'الخطوة الثالثة - معلومات الوالدين')
@section('page-title', 'الخطوة الثالثة - معلومات الوالدين')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-8 py-5">
            <h2 class="text-xl font-bold text-white flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                معلومات الوالدين
            </h2>
            <p class="text-purple-100 mt-2 text-sm">الخطوة 3 من 4 - أدخل معلومات عمل الوالدين</p>
        </div>

        {{-- Progress Bar --}}
        <div class="px-8 pt-6">
            <div class="w-full bg-slate-200 rounded-full h-2">
                <div class="bg-purple-600 h-2 rounded-full" style="width: 75%"></div>
            </div>
            <div class="flex justify-between text-sm text-slate-500 mt-2">
                <span>المعلومات الشخصية</span>
                <span>معلومات الاتصال</span>
                <span class="text-purple-600 font-semibold">معلومات الوالدين</span>
                <span>السجل الأكاديمي</span>
            </div>
        </div>

        {{-- Form --}}
        <form id="studentParentForm" method="POST" action="{{ route('students.postStep3') }}"
            class="p-8">
            @csrf
            @if(session('student_id'))
                <input type="hidden" name="student_id" value="{{ session('student_id') }}">
            @endif

            <div class="space-y-8">
                {{-- Parent Jobs Section --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">معلومات العمل</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        {{-- Father Job --}}
                        <div class="space-y-2">
                            <label for="father_job" class="block text-sm font-medium text-slate-700">
                                عمل الأب
                            </label>
                            <input type="text" id="father_job" name="father_job" value="{{ old('father_job') }}"
                                placeholder="وظيفة الأب"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                            @error('father_job')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Mother Job --}}
                        <div class="space-y-2">
                            <label for="mother_job" class="block text-sm font-medium text-slate-700">
                                عمل الأم
                            </label>
                            <input type="text" id="mother_job" name="mother_job" value="{{ old('mother_job') }}"
                                placeholder="وظيفة الأم"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                            @error('mother_job')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Guardian Job --}}
                        <div class="space-y-2">
                            <label for="parent_job" class="block text-sm font-medium text-slate-700">
                                عمل ولي الأمر
                            </label>
                            <input type="text" id="parent_job" name="parent_job" value="{{ old('parent_job') }}"
                                placeholder="وظيفة ولي الأمر"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                            <p class="text-sm text-slate-500 mt-1">في حالة عدم وجود أب أو أم</p>
                            @error('parent_job')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Note --}}
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="text-sm text-blue-800 font-medium">ملاحظة</p>
                            <p class="text-sm text-blue-600 mt-1">
                                يمكنك ترك حقول العمل فارغة إذا لم تكن المعلومات متوفرة. سيتم استخدام "عمل ولي الأمر" في حالة عدم وجود أب أو أم.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Navigation Buttons --}}
            <div class="flex flex-col sm:flex-row gap-4 pt-8 mt-8 border-t border-slate-200">
                {{-- Back Button --}}
                <button type="button" onclick="goToStep2()"
                    class="flex-1 py-3 px-6 bg-slate-100 text-slate-700 font-semibold rounded-xl hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition-all duration-200 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    العودة إلى معلومات الاتصال
                </button>

                {{-- Next Button --}}
                <button type="submit"
                    class="flex-1 py-3 px-6 bg-gradient-to-r from-purple-600 to-purple-700 text-white font-semibold rounded-xl hover:from-purple-700 hover:to-purple-800 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                        </path>
                    </svg>
                    الانتقال إلى السجل الأكاديمي
                </button>

                {{-- Cancel Button --}}
                <a href="{{ route('students.index') }}"
                    class="flex-1 py-3 px-6 bg-red-50 text-red-700 font-semibold rounded-xl hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    إلغاء التسجيل
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Function to go back to step 2
    function goToStep2() {
        window.location.href = "{{ route('students.postStep2') }}";
    }

    // No validation needed for this form as all fields are optional
</script>
@endpush