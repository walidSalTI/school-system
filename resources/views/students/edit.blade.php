{{-- resources/views/students/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'تعديل بيانات الطالب')
@section('page-title', 'تعديل بيانات الطالب')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            {{-- Header --}}
            <div class="bg-gradient-to-r from-amber-600 to-amber-700 px-8 py-5">
                <h2 class="text-xl font-bold text-white flex items-center gap-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    تعديل بيانات الطالب
                </h2>
            </div>

            {{-- Form --}}
            <form id="studentForm" method="POST" action="{{ route('students.update', $student) }}"
                enctype="multipart/form-data" class="p-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    {{-- Left Column --}}
                    <div class="space-y-6">
                        {{-- Image Upload --}}
                        <div class="flex flex-col items-center">
                            <div class="relative group">
                                <div id="imagePreviewContainer"
                                    class="w-40 h-40 rounded-full bg-slate-100 border-4 border-slate-200 overflow-hidden flex items-center justify-center">
                                    @if ($student->image)
                                        <img id="imagePreview" src="{{ asset('images/students/' . $student->image) }}"
                                            alt="{{ $student->fname }}" class="w-full h-full object-cover">
                                        <svg id="imagePlaceholder" class="w-16 h-16 text-slate-400 hidden" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>
                                    @else
                                        <img id="imagePreview" src="" alt=""
                                            class="w-full h-full object-cover hidden">
                                        <svg id="imagePlaceholder" class="w-16 h-16 text-slate-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>
                                    @endif
                                </div>
                                <label for="image"
                                    class="absolute bottom-0 right-0 w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center cursor-pointer hover:bg-blue-700 transition-colors shadow-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <input type="file" id="image" name="image" accept="image/*" class="hidden">
                                </label>
                            </div>
                            <p class="text-sm text-slate-500 mt-3">انقر لتغيير صورة الطالب</p>
                            @if ($student->image)
                                <p class="text-xs text-slate-400 mt-1">يوجد صورة حالية</p>
                            @endif
                            @error('image')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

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
                                    <input type="text" id="fname" name="fname"
                                        value="{{ old('fname', $student->fname) }}" placeholder="الاسم الأول" required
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
                                    <input type="text" id="mname" name="mname"
                                        value="{{ old('mname', $student->mname) }}" placeholder="الاسم الأوسط"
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
                                    <input type="text" id="lname" name="lname"
                                        value="{{ old('lname', $student->lname) }}" placeholder="الاسم الأخير" required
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

                            {{-- National ID --}}
                            <div class="space-y-2">
                                <label for="national_id_number" class="block text-sm font-medium text-slate-700">
                                    رقم الهوية الوطنية
                                </label>
                                <input type="text" id="national_id_number" name="national_id_number"
                                    value="{{ old('national_id_number', $student->national_id_number) }}"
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

                            {{-- Location --}}
                            <div class="space-y-2">
                                <label for="location" class="block text-sm font-medium text-slate-700">
                                    العنوان
                                </label>
                                <textarea id="location" name="location" rows="2" placeholder="العنوان الكامل"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">{{ old('location', $student->location) }}</textarea>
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

                    {{-- Right Column --}}
                    <div class="space-y-6">
                        {{-- Phone Numbers --}}
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">معلومات التواصل</h3>

                            <div class="space-y-4">
                                {{-- Student Phone --}}
                                <div class="space-y-2">
                                    <label for="phone_number" class="block text-sm font-medium text-slate-700">
                                        رقم هاتف الطالب
                                    </label>
                                    <input type="tel" id="phone_number" name="phone_number"
                                        value="{{ old('phone_number', $student->phone_number) }}"
                                        placeholder="05xxxxxxxx" pattern="[0-9]{10}"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                    @error('phone_number')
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

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    {{-- Father Phone --}}
                                    <div class="space-y-2">
                                        <label for="fphone_number" class="block text-sm font-medium text-slate-700">
                                            رقم هاتف الأب
                                        </label>
                                        <input type="tel" id="fphone_number" name="fphone_number"
                                            value="{{ old('fphone_number', $student->fphone_number) }}"
                                            placeholder="05xxxxxxxx" pattern="[0-9]{10}"
                                            class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                        @error('fphone_number')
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

                                    {{-- Mother Phone --}}
                                    <div class="space-y-2">
                                        <label for="mphone_number" class="block text-sm font-medium text-slate-700">
                                            رقم هاتف الأم
                                        </label>
                                        <input type="tel" id="mphone_number" name="mphone_number"
                                            value="{{ old('mphone_number', $student->mphone_number) }}"
                                            placeholder="05xxxxxxxx" pattern="[0-9]{10}"
                                            class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                        @error('mphone_number')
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

                                {{-- Parent Job --}}
                                <div class="space-y-2">
                                    <label for="parent_job" class="block text-sm font-medium text-slate-700">
                                        وظيفة ولي الأمر
                                    </label>
                                    <input type="text" id="parent_job" name="parent_job"
                                        value="{{ old('parent_job', $student->parent_job) }}"
                                        placeholder="وظيفة ولي الأمر"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                    @error('parent_job')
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

                        {{-- Certificates --}}
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">المستندات والشهادات</h3>

                            <div class="space-y-4">
                                {{-- Certificate 9 --}}
                                <div class="space-y-2">
                                    <label for="certificate_9" class="block text-sm font-medium text-slate-700">
                                        شهادة الصف التاسع
                                    </label>
                                    @if ($student->certificate_9)
                                        <div class="mb-2">
                                            <a href="{{ asset('storage/' . $student->certificate_9) }}" target="_blank"
                                                class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                عرض الشهادة الحالية
                                            </a>
                                        </div>
                                    @endif
                                    <div class="relative">
                                        <input type="file" id="certificate_9" name="certificate_9"
                                            accept=".pdf,.jpg,.jpeg,.png"
                                            class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                    </div>
                                    @error('certificate_9')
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

                                {{-- Certificate 12 --}}
                                <div class="space-y-2">
                                    <label for="certificate_12" class="block text-sm font-medium text-slate-700">
                                        شهادة الصف الثاني عشر
                                    </label>
                                    @if ($student->certificate_12)
                                        <div class="mb-2">
                                            <a href="{{ asset('storage/' . $student->certificate_12) }}" target="_blank"
                                                class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                عرض الشهادة الحالية
                                            </a>
                                        </div>
                                    @endif
                                    <div class="relative">
                                        <input type="file" id="certificate_12" name="certificate_12"
                                            accept=".pdf,.jpg,.jpeg,.png"
                                            class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                    </div>
                                    @error('certificate_12')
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

                {{-- Submit Buttons --}}
                <div class="flex flex-col sm:flex-row gap-4 pt-8 mt-8 border-t border-slate-200">
                    <button type="submit"
                        class="flex-1 py-3 px-6 bg-gradient-to-r from-amber-600 to-amber-700 text-white font-semibold rounded-xl hover:from-amber-700 hover:to-amber-800 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        حفظ التعديلات
                    </button>
                    <a href="{{ route('students.show', $student) }}"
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

@push('scripts')
    <script>
        // Image Preview for edit page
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
                    if (imagePlaceholder) {
                        imagePlaceholder.classList.add('hidden');
                    }
                };
                reader.readAsDataURL(file);
            }
        });

        // Client-side Validation
        const studentForm = document.getElementById('studentForm');

        studentForm.addEventListener('submit', function(e) {
            const fname = document.getElementById('fname').value.trim();
            const lname = document.getElementById('lname').value.trim();
            const nationalId = document.getElementById('national_id_number').value.trim();
            const phoneNumber = document.getElementById('phone_number').value.trim();
            const fphoneNumber = document.getElementById('fphone_number').value.trim();
            const mphoneNumber = document.getElementById('mphone_number').value.trim();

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
            } else if (phoneNumber && !/^[0-9]{10}$/.test(phoneNumber)) {
                isValid = false;
                errorMessage = 'يرجى إدخال رقم هاتف الطالب صحيح (10 أرقام)';
            } else if (fphoneNumber && !/^[0-9]{10}$/.test(fphoneNumber)) {
                isValid = false;
                errorMessage = 'يرجى إدخال رقم هاتف الأب صحيح (10 أرقام)';
            } else if (mphoneNumber && !/^[0-9]{10}$/.test(mphoneNumber)) {
                isValid = false;
                errorMessage = 'يرجى إدخال رقم هاتف الأم صحيح (10 أرقام)';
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
    </script>
@endpush
