{{-- resources/views/students/create.blade.php --}}
@extends('layouts.app')

@section('title', 'إضافة طالب جديد')
@section('page-title', 'إضافة طالب جديد')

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
                تسجيل طالب جديد
            </h2>
        </div>

        {{-- Form --}}
        <form id="studentForm" method="POST" action="{{ route('students.postStep1') }}" enctype="multipart/form-data"
            class="p-8">
            @csrf

            <div class="space-y-8">
                {{-- First Row: Personal Information --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    {{-- Left Column --}}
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

                    {{-- Right Column --}}
                    <div class="space-y-6">
                        {{-- Student Name Fields --}}
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">معلومات الطالب الشخصية</h3>
                            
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
                                        <p class="text-sm text-red-500 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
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
                                        <p class="text-sm text-red-500 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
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
                                        <p class="text-sm text-red-500 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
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

                {{-- Third Row: Khanah Information and class --}}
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

                    {{-- class and Section --}}
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">معلومات الدراسة</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            {{-- class --}}
                            <div class="space-y-2">
                                <label for="class" class="block text-sm font-medium text-slate-700">
                                    الصف
                                </label>
                                <input type="text" id="class" name="class" value="{{ old('class') }}"
                                    placeholder="null"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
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
                                    placeholder="null"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                @error('section')
                                    <p class="text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Fourth Row: National ID and Location --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    {{-- National ID --}}
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">معلومات الهوية</h3>
                        
                        <div class="space-y-2">
                            <label for="national_id_number" class="block text-sm font-medium text-slate-700">
                                رقم الهوية الوطنية
                            </label>
                            <input type="text" id="national_id_number" name="national_id_number" value="{{ old('national_id_number') }}"
                                placeholder="10 أرقام" pattern="[0-9]{10}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            @error('national_id_number')
                                <p class="text-sm text-red-500 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    {{-- Location --}}
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">العنوان العام</h3>
                        
                        <div class="space-y-2">
                            <label for="location" class="block text-sm font-medium text-slate-700">
                                العنوان
                            </label>
                            <textarea id="location" name="location" rows="2" placeholder="العنوان الكامل"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">{{ old('location') }}</textarea>
                            @error('location')
                                <p class="text-sm text-red-500 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Fifth Row: Detailed Address --}}
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">تفاصيل السكن</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        {{-- Region --}}
                        <div class="space-y-2">
                            <label for="region" class="block text-sm font-medium text-slate-700">
                                المنطقة
                            </label>
                            <input type="text" id="region" name="region" value="{{ old('region') }}"
                                placeholder="المنطقة"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            @error('region')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Street --}}
                        <div class="space-y-2">
                            <label for="street" class="block text-sm font-medium text-slate-700">
                                الشارع
                            </label>
                            <input type="text" id="street" name="street" value="{{ old('street') }}"
                                placeholder="الشارع"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            @error('street')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Building --}}
                        <div class="space-y-2">
                            <label for="building" class="block text-sm font-medium text-slate-700">
                                البناء
                            </label>
                            <input type="text" id="building" name="building" value="{{ old('building') }}"
                                placeholder="البناء"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            @error('building')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Floor --}}
                        <div class="space-y-2">
                            <label for="floor" class="block text-sm font-medium text-slate-700">
                                الطابق
                            </label>
                            <input type="text" id="floor" name="floor" value="{{ old('floor') }}"
                                placeholder="الطابق"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            @error('floor')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Sixth Row: Contact Information with Toggle --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">معلومات التواصل</h3>
                    
                    {{-- Phone Numbers Toggle --}}
                    <div class="mb-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" id="useGuardianPhone" class="hidden">
                            <div class="relative">
                                <div class="w-10 h-6 bg-slate-300 rounded-full shadow-inner transition-colors duration-200"></div>
                                <div class="absolute left-0 top-0 w-6 h-6 bg-white rounded-full shadow transform transition-transform duration-200"></div>
                            </div>
                            <span class="text-sm font-medium text-slate-700">استخدام رقم ولي الأمر فقط</span>
                        </label>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        {{-- Student Phone --}}
                        <div class="space-y-2">
                            <label for="phone_number" class="block text-sm font-medium text-slate-700">
                                رقم هاتف الطالب
                            </label>
                            <input type="tel" id="phone_number" name="phone_number" value="{{ old('phone_number') }}"
                                placeholder="05xxxxxxxx" pattern="[0-9]{10}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 phone-input">
                            @error('phone_number')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Father Phone --}}
                        <div class="space-y-2">
                            <label for="fphone_number" class="block text-sm font-medium text-slate-700">
                                رقم هاتف الأب
                            </label>
                            <input type="tel" id="fphone_number" name="fphone_number" value="{{ old('fphone_number') }}"
                                placeholder="05xxxxxxxx" pattern="[0-9]{10}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 phone-input">
                            @error('fphone_number')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Mother Phone --}}
                        <div class="space-y-2">
                            <label for="mphone_number" class="block text-sm font-medium text-slate-700">
                                رقم هاتف الأم
                            </label>
                            <input type="tel" id="mphone_number" name="mphone_number" value="{{ old('mphone_number') }}"
                                placeholder="05xxxxxxxx" pattern="[0-9]{10}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 phone-input">
                            @error('mphone_number')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Guardian Phone --}}
                        <div class="space-y-2">
                            <label for="guardian_phone" class="block text-sm font-medium text-slate-700">
                                رقم هاتف ولي الأمر
                            </label>
                            <input type="tel" id="guardian_phone" name="guardian_phone" value="{{ old('guardian_phone') }}"
                                placeholder="05xxxxxxxx" pattern="[0-9]{10}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 phone-input" disabled>
                            @error('guardian_phone')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Seventh Row: Job Information with Toggle --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">معلومات العمل</h3>
                    
                    {{-- Job Toggle --}}
                    <div class="mb-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" id="useGuardianJob" class="hidden">
                            <div class="relative">
                                <div class="w-10 h-6 bg-slate-300 rounded-full shadow-inner transition-colors duration-200"></div>
                                <div class="absolute left-0 top-0 w-6 h-6 bg-white rounded-full shadow transform transition-transform duration-200"></div>
                            </div>
                            <span class="text-sm font-medium text-slate-700">استخدام عمل ولي الأمر فقط</span>
                        </label>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        {{-- Father Job --}}
                        <div class="space-y-2">
                            <label for="father_job" class="block text-sm font-medium text-slate-700">
                                عمل الأب
                            </label>
                            <input type="text" id="father_job" name="father_job" value="{{ old('father_job') }}"
                                placeholder="عمل الأب"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 job-input">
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
                                placeholder="عمل الأم"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 job-input">
                            @error('mother_job')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Guardian Job (Parent Job) --}}
                        <div class="space-y-2">
                            <label for="parent_job" class="block text-sm font-medium text-slate-700">
                                عمل ولي الأمر
                            </label>
                            <input type="text" id="parent_job" name="parent_job" value="{{ old('parent_job') }}"
                                placeholder="عمل ولي الأمر"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 job-input" disabled>
                            @error('parent_job')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Eighth Row: Certificates --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">المستندات والشهادات</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Certificate 9 --}}
                        <div class="space-y-2">
                            <label for="certificate_9" class="block text-sm font-medium text-slate-700">
                                شهادة الصف التاسع
                            </label>
                            <div class="relative">
                                <input type="file" id="certificate_9" name="certificate_9" accept=".pdf,.jpg,.jpeg,.png"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            </div>
                            @error('certificate_9')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Certificate 12 --}}
                        <div class="space-y-2">
                            <label for="certificate_12" class="block text-sm font-medium text-slate-700">
                                شهادة الصف الثاني عشر
                            </label>
                            <div class="relative">
                                <input type="file" id="certificate_12" name="certificate_12" accept=".pdf,.jpg,.jpeg,.png"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            </div>
                            @error('certificate_12')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Submit Buttons --}}
            <div class="flex flex-col sm:flex-row gap-4 pt-8 mt-8 border-t border-slate-200">
                <button type="submit"
                    class="flex-1 py-3 px-6 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                        </path>
                    </svg>
                    الانتقال الى الواجهة التالية
                </button>
                <a href="{{ route('students.index') }}"
                    class="flex-1 py-3 px-6 bg-slate-100 text-slate-700 font-semibold rounded-xl hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition-all duration-200 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Custom toggle switch styles */
    input:checked + div .bg-slate-300 {
        background-color: #2563eb !important;
    }
    input:checked + div > div:last-child {
        transform: translateX(1rem);
    }
</style>
@endpush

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

    // Toggle Phone Inputs
    const useGuardianPhone = document.getElementById('useGuardianPhone');
    const useGuardianJob = document.getElementById('useGuardianJob');
    const phoneInputs = document.querySelectorAll('.phone-input');
    const jobInputs = document.querySelectorAll('.job-input');
    const guardianPhoneInput = document.getElementById('guardian_phone');
    const guardianJobInput = document.getElementById('parent_job');

    useGuardianPhone.addEventListener('change', function() {
        const isChecked = this.checked;
        
        if (isChecked) {
            // Enable guardian phone, disable others
            guardianPhoneInput.disabled = false;
            guardianPhoneInput.required = true;
            phoneInputs.forEach(input => {
                if (input !== guardianPhoneInput) {
                    input.disabled = true;
                    input.required = false;
                    input.value = '';
                }
            });
        } else {
            // Enable all phone inputs, disable guardian phone
            guardianPhoneInput.disabled = true;
            guardianPhoneInput.required = false;
            guardianPhoneInput.value = '';
            phoneInputs.forEach(input => {
                if (input !== guardianPhoneInput) {
                    input.disabled = false;
                    input.required = false;
                }
            });
        }
    });

    useGuardianJob.addEventListener('change', function() {
        const isChecked = this.checked;
        
        if (isChecked) {
            // Enable guardian job, disable others
            guardianJobInput.disabled = false;
            guardianJobInput.required = true;
            jobInputs.forEach(input => {
                if (input !== guardianJobInput) {
                    input.disabled = true;
                    input.required = false;
                    input.value = '';
                }
            });
        } else {
            // Enable all job inputs, disable guardian job
            guardianJobInput.disabled = true;
            guardianJobInput.required = false;
            guardianJobInput.value = '';
            jobInputs.forEach(input => {
                if (input !== guardianJobInput) {
                    input.disabled = false;
                    input.required = false;
                }
            });
        }
    });

    // Client-side Validation
    const studentForm = document.getElementById('studentForm');

    studentForm.addEventListener('submit', function(e) {
        const fname = document.getElementById('fname').value.trim();
        const lname = document.getElementById('lname').value.trim();
        const nationalId = document.getElementById('national_id_number').value.trim();
        
        // Phone validation based on toggle state
        let phoneError = false;
        let phoneMessage = '';
        
        if (useGuardianPhone.checked) {
            const guardianPhone = guardianPhoneInput.value.trim();
            if (guardianPhone && !/^[0-9]{10}$/.test(guardianPhone)) {
                phoneError = true;
                phoneMessage = 'يرجى إدخال رقم هاتف ولي الأمر صحيح (10 أرقام)';
            }
        } else {
            const phoneNumber = document.getElementById('phone_number').value.trim();
            const fphoneNumber = document.getElementById('fphone_number').value.trim();
            const mphoneNumber = document.getElementById('mphone_number').value.trim();
            
            if (phoneNumber && !/^[0-9]{10}$/.test(phoneNumber)) {
                phoneError = true;
                phoneMessage = 'يرجى إدخال رقم هاتف الطالب صحيح (10 أرقام)';
            } else if (fphoneNumber && !/^[0-9]{10}$/.test(fphoneNumber)) {
                phoneError = true;
                phoneMessage = 'يرجى إدخال رقم هاتف الأب صحيح (10 أرقام)';
            } else if (mphoneNumber && !/^[0-9]{10}$/.test(mphoneNumber)) {
                phoneError = true;
                phoneMessage = 'يرجى إدخال رقم هاتف الأم صحيح (10 أرقام)';
            }
        }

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
        } else if (phoneError) {
            isValid = false;
            errorMessage = phoneMessage;
        }

        if (!isValid) {
            e.preventDefault();
            alert(errorMessage);
        }
    });

    // File size validation for certificates
    const certificate9 = document.getElementById('certificate_9');
    const certificate12 = document.getElementById('certificate_12');
    const maxFileSize = 5 * 1024 * 1024; // 5MB

    function validateFileSize(fileInput, fieldName) {
        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            if (file.size > maxFileSize) {
                alert(`حجم ملف ${fieldName} كبير جداً. الحد الأقصى هو 5MB`);
                fileInput.value = '';
                return false;
            }
        }
        return true;
    }

    certificate9.addEventListener('change', function() {
        validateFileSize(this, 'شهادة الصف التاسع');
    });

    certificate12.addEventListener('change', function() {
        validateFileSize(this, 'شهادة الصف الثاني عشر');
    });

    // Initialize toggle switches
    document.addEventListener('DOMContentLoaded', function() {
        // Add click handlers to toggle switches
        document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('click', function() {
                const toggle = this.nextElementSibling;
                const innerCircle = toggle.querySelector('div:last-child');
                
                if (this.checked) {
                    toggle.querySelector('.bg-slate-300').classList.add('bg-blue-600');
                    innerCircle.style.transform = 'translateX(1rem)';
                } else {
                    toggle.querySelector('.bg-slate-300').classList.remove('bg-blue-600');
                    innerCircle.style.transform = 'translateX(0)';
                }
            });
        });
    });
</script>
@endpush