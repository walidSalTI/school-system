{{-- resources/views/students/step1.blade.php --}}
@extends('layouts.app')

@section('title', 'الخطوة الأولى - المعلومات الشخصية')
@section('page-title', 'الخطوة الأولى - المعلومات الشخصية')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-5">
            <h2 class="text-xl font-bold text-white flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
                تسجيل طالب جديد - المعلومات الشخصية
            </h2>
            <p class="text-blue-100 mt-2 text-sm">الخطوة 1 من 4 - ابدأ بإدخال المعلومات الشخصية الأساسية</p>
        </div>

        {{-- Progress Bar --}}
        <div class="px-8 pt-6">
            <div class="w-full bg-slate-200 rounded-full h-2">
                <div class="bg-blue-600 h-2 rounded-full" style="width: 25%"></div>
            </div>
            <div class="flex justify-between text-sm text-slate-500 mt-2">
                <span class="text-blue-600 font-semibold">المعلومات الشخصية</span>
                <span>معلومات الاتصال</span>
                <span>معلومات الوالدين</span>
                <span>السجل الأكاديمي</span>
            </div>
        </div>

        {{-- Form --}}
        <form id="studentPersonalForm" method="POST" action="{{ route('students.postStep1') }}" enctype="multipart/form-data"
            class="p-8">
            @csrf

            <div class="space-y-8">
                {{-- First Row: Image and Basic Info --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    {{-- Left Column: Image --}}
                    <div class="space-y-6">
                        {{-- Image Upload --}}
                        <div class="flex flex-col items-center">
                            <div class="relative group">
                                <div id="imagePreviewContainer"
                                    class="w-40 h-40 rounded-full bg-slate-100 border-4 border-slate-200 overflow-hidden flex items-center justify-center">
                                    <img id="imagePreview" src="" alt="" class="w-full h-full object-cover hidden">
                                    <svg id="imagePlaceholder" class="w-16 h-16 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <label for="image"
                                    class="absolute bottom-0 right-0 w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center cursor-pointer hover:bg-blue-700 transition-colors shadow-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <input type="file" id="image" name="image" accept="image/*" class="hidden">
                                </label>
                            </div>
                            <p class="text-sm text-slate-500 mt-3">انقر لرفع صورة الطالب</p>
                            @error('image')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Right Column: Student Name --}}
                    <div class="space-y-6">
                        {{-- Student Name Fields --}}
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">الاسم الثلاثي للطالب</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                {{-- First Name --}}
                                <div class="space-y-2">
                                    <label for="fname" class="block text-sm font-medium text-slate-700">
                                        الاسم الأول
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="fname" name="fname" value="{{ old('fname') }}"
                                        placeholder="الاسم الأول" required
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                    @error('fname')
                                        <p class="text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Middle Name --}}
                                <div class="space-y-2">
                                    <label for="mname" class="block text-sm font-medium text-slate-700">
                                        الاسم الأوسط
                                    </label>
                                    <input type="text" id="mname" name="mname" value="{{ old('mname') }}"
                                        placeholder="الاسم الأوسط"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                    @error('mname')
                                        <p class="text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Last Name --}}
                                <div class="space-y-2">
                                    <label for="lname" class="block text-sm font-medium text-slate-700">
                                        الاسم الأخير
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="lname" name="lname" value="{{ old('lname') }}"
                                        placeholder="الاسم الأخير" required
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                    @error('lname')
                                        <p class="text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Second Row: Mother Name and Birth Details --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    {{-- Mother's Full Name --}}
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">اسم الأم الثلاثي</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            {{-- Mother First Name --}}
                            <div class="space-y-2">
                                <label for="mother_fname" class="block text-sm font-medium text-slate-700">
                                    الاسم الأول للأم
                                </label>
                                <input type="text" id="mother_fname" name="mother_fname" value="{{ old('mother_fname') }}"
                                    placeholder="الاسم الأول"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                @error('mother_fname')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Mother Middle Name --}}
                            <div class="space-y-2">
                                <label for="mother_mname" class="block text-sm font-medium text-slate-700">
                                    الاسم الأوسط للأم
                                </label>
                                <input type="text" id="mother_mname" name="mother_mname" value="{{ old('mother_mname') }}"
                                    placeholder="الاسم الأوسط"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                @error('mother_mname')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Mother Last Name --}}
                            <div class="space-y-2">
                                <label for="mother_lname" class="block text-sm font-medium text-slate-700">
                                    الاسم الأخير للأم
                                </label>
                                <input type="text" id="mother_lname" name="mother_lname" value="{{ old('mother_lname') }}"
                                    placeholder="الاسم الأخير"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                @error('mother_lname')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Birth Details --}}
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">معلومات الميلاد</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            {{-- Birth Date --}}
                            <div class="space-y-2">
                                <label for="birth_date" class="block text-sm font-medium text-slate-700">
                                    تاريخ الميلاد
                                </label>
                                <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                @error('birth_date')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Birth Place --}}
                            <div class="space-y-2">
                                <label for="birth_place" class="block text-sm font-medium text-slate-700">
                                    مكان الميلاد
                                </label>
                                <input type="text" id="birth_place" name="birth_place" value="{{ old('birth_place') }}"
                                    placeholder="مكان الميلاد"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                @error('birth_place')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Third Row: Khanah Information and Class --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    {{-- Khanah Information --}}
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">معلومات الخانة</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            {{-- Khanah Name --}}
                            <div class="space-y-2">
                                <label for="khanah_name" class="block text-sm font-medium text-slate-700">
                                    اسم الخانة
                                </label>
                                <input type="text" id="khanah_name" name="khanah_name" value="{{ old('khanah_name') }}"
                                    placeholder="اسم الخانة"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                @error('khanah_name')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Khanah Number --}}
                            <div class="space-y-2">
                                <label for="khanah_number" class="block text-sm font-medium text-slate-700">
                                    رقم الخانة
                                </label>
                                <input type="text" id="khanah_number" name="khanah_number" value="{{ old('khanah_number') }}"
                                    placeholder="رقم الخانة"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                @error('khanah_number')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Class and Section --}}
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">معلومات الدراسة الحالية</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            {{-- Class --}}
                            <div class="space-y-2">
                                <label for="class" class="block text-sm font-medium text-slate-700">
                                    الصف
                                </label>
                                <select id="class" name="class"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                    <option value="">اختر الصف</option>
                                    <option value="السابع" {{ old('class') == 'السابع' ? 'selected' : '' }}>السابع</option>
                                    <option value="الثامن" {{ old('class') == 'الثامن' ? 'selected' : '' }}>الثامن</option>
                                    <option value="التاسع" {{ old('class') == 'التاسع' ? 'selected' : '' }}>التاسع</option>
                                    <option value="العاشر" {{ old('class') == 'العاشر' ? 'selected' : '' }}>العاشر</option>
                                    <option value="الحادي عشر" {{ old('class') == 'الحادي عشر' ? 'selected' : '' }}>الحادي عشر</option>
                                    <option value="الثاني عشر" {{ old('class') == 'الثاني عشر' ? 'selected' : '' }}>الثاني عشر</option>
                                </select>
                                @error('class')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Section --}}
                            <div class="space-y-2">
                                <label for="section" class="block text-sm font-medium text-slate-700">
                                    الشعبة
                                </label>
                                <input type="text" id="section" name="section" value="{{ old('section') }}"
                                    placeholder="أدخل الشعبة"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                @error('section')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Fourth Row: National ID --}}
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">معلومات الهوية</h3>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-1">
                        <div class="space-y-2">
                            <label for="national_id_number" class="block text-sm font-medium text-slate-700">
                                رقم الهوية الوطنية
                            </label>
                            <input type="text" id="national_id_number" name="national_id_number" value="{{ old('national_id_number') }}"
                                placeholder="10 أرقام" pattern="[0-9]{10}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <p class="text-sm text-slate-500 mt-1">أدخل 10 أرقام فقط</p>
                            @error('national_id_number')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Navigation Buttons --}}
            <div class="flex flex-col sm:flex-row gap-4 pt-8 mt-8 border-t border-slate-200">
                {{-- Cancel Button --}}
                <a href="{{ route('students.index') }}"
                    class="flex-1 py-3 px-6 bg-slate-100 text-slate-700 font-semibold rounded-xl hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition-all duration-200 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    إلغاء
                </a>

                {{-- Next Button --}}
                <button type="submit"
                    class="flex-1 py-3 px-6 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                        </path>
                    </svg>
                    الانتقال إلى معلومات الاتصال
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Image Preview
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const imagePlaceholder = document.getElementById('imagePlaceholder');

    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.classList.remove('hidden');
                imagePlaceholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    });

    // Client-side Validation
    const studentPersonalForm = document.getElementById('studentPersonalForm');

    studentPersonalForm.addEventListener('submit', function(e) {
        const fname = document.getElementById('fname').value.trim();
        const lname = document.getElementById('lname').value.trim();
        const nationalId = document.getElementById('national_id_number').value.trim();

        let isValid = true;
        let errorMessage = '';

        // Required fields only
        if (!fname) {
            isValid = false;
            errorMessage = 'يرجى إدخال الاسم الأول';
        } else if (!lname) {
            isValid = false;
            errorMessage = 'يرجى إدخال الاسم الأخير';
        }

        // Optional fields validation
        if (nationalId && !/^[0-9]{10}$/.test(nationalId)) {
            isValid = false;
            errorMessage = 'يرجى إدخال رقم هوية وطنية صحيح (10 أرقام)';
        }

        if (!isValid) {
            e.preventDefault();
            alert(errorMessage);
        }
    });
</script>
@endpush