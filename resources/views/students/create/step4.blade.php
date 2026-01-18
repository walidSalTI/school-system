{{-- resources/views/students/step4.blade.php --}}
@extends('layouts.app')

@section('title', 'الخطوة الرابعة - السجل الأكاديمي')
@section('page-title', 'الخطوة الرابعة - السجل الأكاديمي')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-orange-600 to-orange-700 px-8 py-5">
            <h2 class="text-xl font-bold text-white flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 14l9-5-9-5-9 5 9 5z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 14l9-5-9-5-9 5 9 5z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 14v6l9-5m-9 5l-9-5"></path>
                </svg>
                السجل الأكاديمي والشهادات
            </h2>
            <p class="text-orange-100 mt-2 text-sm">الخطوة 4 من 4 - أكمل المعلومات الأكاديمية والشهادات</p>
        </div>

        {{-- Progress Bar --}}
        <div class="px-8 pt-6">
            <div class="w-full bg-slate-200 rounded-full h-2">
                <div class="bg-orange-600 h-2 rounded-full" style="width: 100%"></div>
            </div>
            <div class="flex justify-between text-sm text-slate-500 mt-2">
                <span>المعلومات الشخصية</span>
                <span>معلومات الاتصال</span>
                <span>معلومات الوالدين</span>
                <span class="text-orange-600 font-semibold">السجل الأكاديمي</span>
            </div>
        </div>

        {{-- Form --}}
        <form id="studentAcademicForm" method="POST" action="{{ route('students.postStep4') }}" enctype="multipart/form-data"
            class="p-8">
            @csrf
            @if(session('student_id'))
                <input type="hidden" name="student_id" value="{{ session('student_id') }}">
            @endif

            <div class="space-y-8">
                {{-- Previous School Information --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">معلومات المدرسة السابقة</h3>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        {{-- Left Column --}}
                        <div class="space-y-6">
                            {{-- Previous School Name --}}
                            <div class="space-y-2">
                                <label for="previous_school" class="block text-sm font-medium text-slate-700">
                                    اسم المدرسة السابقة
                                </label>
                                <input type="text" id="previous_school" name="previous_school" value="{{ old('previous_school') }}"
                                    placeholder="اسم المدرسة السابقة"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                                @error('previous_school')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Previous Class --}}
                            <div class="space-y-2">
                                <label for="previous_class" class="block text-sm font-medium text-slate-700">
                                    الصف السابق
                                </label>
                                <select id="previous_class" name="previous_class"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                                    <option value="">اختر الصف السابق</option>
                                    <option value="السابع" {{ old('previous_class') == 'السابع' ? 'selected' : '' }}>السابع</option>
                                    <option value="الثامن" {{ old('previous_class') == 'الثامن' ? 'selected' : '' }}>الثامن</option>
                                    <option value="التاسع" {{ old('previous_class') == 'التاسع' ? 'selected' : '' }}>التاسع</option>
                                    <option value="العاشر" {{ old('previous_class') == 'العاشر' ? 'selected' : '' }}>العاشر</option>
                                    <option value="الحادي عشر" {{ old('previous_class') == 'الحادي عشر' ? 'selected' : '' }}>الحادي عشر</option>
                                    <option value="الثاني عشر" {{ old('previous_class') == 'الثاني عشر' ? 'selected' : '' }}>الثاني عشر</option>
                                </select>
                                @error('previous_class')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Previous School Location --}}
                            <div class="space-y-2">
                                <label for="previous_school_location" class="block text-sm font-medium text-slate-700">
                                    موقع المدرسة السابقة
                                </label>
                                <input type="text" id="previous_school_location" name="previous_school_location" 
                                    value="{{ old('previous_school_location') }}"
                                    placeholder="عنوان المدرسة السابقة"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                                @error('previous_school_location')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Right Column --}}
                        <div class="space-y-6">
                            {{-- Previous Class Mark --}}
                            <div class="space-y-2">
                                <label for="previous_class_mark" class="block text-sm font-medium text-slate-700">
                                    علامة الصف السابق
                                </label>
                                <div class="relative">
                                    <input type="number" id="previous_class_mark" name="previous_class_mark" 
                                        value="{{ old('previous_class_mark') }}" min="0" max="100" step="0.01"
                                        placeholder="مثال: 85.5"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                                    <span class="absolute left-4 top-3 text-slate-500">%</span>
                                </div>
                                @error('previous_class_mark')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Class 9 Mark --}}
                            <div class="space-y-2">
                                <label for="class_9_mark" class="block text-sm font-medium text-slate-700">
                                    علامة الصف التاسع
                                </label>
                                <div class="relative">
                                    <input type="number" id="class_9_mark" name="class_9_mark" 
                                        value="{{ old('class_9_mark') }}" min="0" max="100" step="0.01"
                                        placeholder="مثال: 90.0"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                                    <span class="absolute left-4 top-3 text-slate-500">%</span>
                                </div>
                                @error('class_9_mark')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Transfer Reasons --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">أسباب النقل</h3>
                    
                    <div class="space-y-2">
                        <label for="transfer_reasons" class="block text-sm font-medium text-slate-700">
                            أسباب النقل من المدرسة السابقة
                        </label>
                        <textarea id="transfer_reasons" name="transfer_reasons" rows="4" 
                            placeholder="يرجى ذكر الأسباب التي أدت إلى نقل الطالب من المدرسة السابقة..."
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">{{ old('transfer_reasons') }}</textarea>
                        <p class="text-sm text-slate-500 mt-1">يمكنك ذكر أسباب أكاديمية أو شخصية أو غيرها</p>
                        @error('transfer_reasons')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Certificates Upload Section --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">رفع الشهادات</h3>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        {{-- Previous Certificate --}}
                        <div class="space-y-4">
                            <div class="bg-slate-50 rounded-xl p-6 border border-slate-200">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-slate-800">شهادة الصف السابق</h4>
                                        <p class="text-sm text-slate-500">آخر شهادة دراسية</p>
                                    </div>
                                </div>
                                
                                <div class="space-y-2">
                                    <label for="previous_certificate" class="block text-sm font-medium text-slate-700">
                                        تحميل الشهادة السابقة
                                    </label>
                                    <div class="relative">
                                        <input type="file" id="previous_certificate" name="previous_certificate" 
                                            accept=".pdf,.jpg,.jpeg,.png"
                                            class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">الصيغ المقبولة: PDF, JPG, PNG (الحد الأقصى 5MB)</p>
                                    @error('previous_certificate')
                                        <p class="text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Certificate 9 --}}
                        <div class="space-y-4">
                            <div class="bg-slate-50 rounded-xl p-6 border border-slate-200">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-slate-800">شهادة الصف التاسع</h4>
                                        <p class="text-sm text-slate-500">شهادة إتمام المرحلة المتوسطة</p>
                                    </div>
                                </div>
                                
                                <div class="space-y-2">
                                    <label for="certificate_9" class="block text-sm font-medium text-slate-700">
                                        تحميل شهادة التاسع
                                    </label>
                                    <div class="relative">
                                        <input type="file" id="certificate_9" name="certificate_9" 
                                            accept=".pdf,.jpg,.jpeg,.png"
                                            class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">الصيغ المقبولة: PDF, JPG, PNG (الحد الأقصى 5MB)</p>
                                    @error('certificate_9')
                                        <p class="text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Certificate 12 --}}
                    <div class="space-y-4">
                        <div class="bg-slate-50 rounded-xl p-6 border border-slate-200">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-slate-800">شهادة الصف الثاني عشر</h4>
                                    <p class="text-sm text-slate-500">شهادة إتمام المرحلة الثانوية (إن وجدت)</p>
                                </div>
                            </div>
                            
                            <div class="space-y-2">
                                <label for="certificate_12" class="block text-sm font-medium text-slate-700">
                                    تحميل شهادة الثاني عشر
                                </label>
                                <div class="relative">
                                    <input type="file" id="certificate_12" name="certificate_12" 
                                        accept=".pdf,.jpg,.jpeg,.png"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                                </div>
                                <p class="text-xs text-slate-500 mt-1">الصيغ المقبولة: PDF, JPG, PNG (الحد الأقصى 5MB)</p>
                                @error('certificate_12')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Navigation Buttons --}}
            <div class="flex flex-col sm:flex-row gap-4 pt-8 mt-8 border-t border-slate-200">
                {{-- Back Button --}}
                <button type="button" onclick="goToStep3()"
                    class="flex-1 py-3 px-6 bg-slate-100 text-slate-700 font-semibold rounded-xl hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition-all duration-200 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    العودة إلى معلومات الوالدين
                </button>

                {{-- Submit Button --}}
                <button type="submit"
                    class="flex-1 py-3 px-6 bg-gradient-to-r from-orange-600 to-orange-700 text-white font-semibold rounded-xl hover:from-orange-700 hover:to-orange-800 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                        </path>
                    </svg>
                    إنهاء التسجيل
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
    // Function to go back to step 3
    function goToStep3() {
        window.location.href = "{{ route('students.postStep3') }}";
    }

    // Form validation
    const studentAcademicForm = document.getElementById('studentAcademicForm');
    const maxFileSize = 5 * 1024 * 1024; // 5MB

    studentAcademicForm.addEventListener('submit', function(e) {
        const previousClassMark = document.getElementById('previous_class_mark').value;
        const class9Mark = document.getElementById('class_9_mark').value;

        let isValid = true;
        let errorMessage = '';

        // Validate marks if provided
        if (previousClassMark && (previousClassMark < 0 || previousClassMark > 100)) {
            isValid = false;
            errorMessage = 'يرجى إدخال علامة صحيحة للصف السابق (0-100)';
        } else if (class9Mark && (class9Mark < 0 || class9Mark > 100)) {
            isValid = false;
            errorMessage = 'يرجى إدخال علامة صحيحة للصف التاسع (0-100)';
        }

        // File size validation
        const previousCertificate = document.getElementById('previous_certificate');
        const certificate9 = document.getElementById('certificate_9');
        const certificate12 = document.getElementById('certificate_12');

        if (previousCertificate.files.length > 0 && previousCertificate.files[0].size > maxFileSize) {
            isValid = false;
            errorMessage = 'حجم ملف شهادة الصف السابق كبير جداً. الحد الأقصى هو 5MB';
        } else if (certificate9.files.length > 0 && certificate9.files[0].size > maxFileSize) {
            isValid = false;
            errorMessage = 'حجم ملف شهادة الصف التاسع كبير جداً. الحد الأقصى هو 5MB';
        } else if (certificate12.files.length > 0 && certificate12.files[0].size > maxFileSize) {
            isValid = false;
            errorMessage = 'حجم ملف شهادة الصف الثاني عشر كبير جداً. الحد الأقصى هو 5MB';
        }

        if (!isValid) {
            e.preventDefault();
            alert(errorMessage);
        }
    });

    // Auto-format marks
    document.getElementById('previous_class_mark').addEventListener('blur', function() {
        const value = parseFloat(this.value);
        if (!isNaN(value) && value >= 0 && value <= 100) {
            this.value = value.toFixed(2);
        }
    });

    document.getElementById('class_9_mark').addEventListener('blur', function() {
        const value = parseFloat(this.value);
        if (!isNaN(value) && value >= 0 && value <= 100) {
            this.value = value.toFixed(2);
        }
    });
</script>
@endpush