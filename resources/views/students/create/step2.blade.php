{{-- resources/views/students/step2.blade.php --}}
@extends('layouts.app')

@section('title', 'الخطوة الثانية - معلومات الاتصال')
@section('page-title', 'الخطوة الثانية - معلومات الاتصال')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-green-600 to-green-700 px-8 py-5">
            <h2 class="text-xl font-bold text-white flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                </svg>
                معلومات الاتصال والعنوان
            </h2>
            <p class="text-green-100 mt-2 text-sm">الخطوة 2 من 4 - أدخل معلومات الاتصال والعنوان</p>
        </div>

        {{-- Progress Bar --}}
        <div class="px-8 pt-6">
            <div class="w-full bg-slate-200 rounded-full h-2">
                <div class="bg-green-600 h-2 rounded-full" style="width: 50%"></div>
            </div>
            <div class="flex justify-between text-sm text-slate-500 mt-2">
                <span>المعلومات الشخصية</span>
                <span class="text-green-600 font-semibold">معلومات الاتصال</span>
                <span>معلومات الوالدين</span>
                <span>السجل الأكاديمي</span>
            </div>
        </div>

        {{-- Form --}}
        <form id="studentContactForm" method="POST" action="{{ route('students.postStep2') }}"
            class="p-8">
            @csrf
            @if(session('student_id'))
                <input type="hidden" name="student_id" value="{{ session('student_id') }}">
            @endif

            <div class="space-y-8">
                {{-- Phone Numbers Section --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">أرقام الهواتف</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Student Phone --}}
                        <div class="space-y-2">
                            <label for="phone_number" class="block text-sm font-medium text-slate-700">
                                رقم هاتف الطالب
                            </label>
                            <input type="tel" id="phone_number" name="phone_number" value="{{ old('phone_number') }}"
                                placeholder="05xxxxxxxx" pattern="[0-9]{10}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                            <p class="text-sm text-slate-500 mt-1">أدخل 10 أرقام تبدأ بـ 05</p>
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
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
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
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                            @error('mphone_number')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Guardian Phone --}}
                        <div class="space-y-2">
                            <label for="pphone_number" class="block text-sm font-medium text-slate-700">
                                رقم هاتف ولي الأمر
                            </label>
                            <input type="tel" id="pphone_number" name="pphone_number" value="{{ old('pphone_number') }}"
                                placeholder="05xxxxxxxx" pattern="[0-9]{10}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                            <p class="text-sm text-slate-500 mt-1">في حالة عدم وجود أب أو أم</p>
                            @error('pphone_number')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Address Section --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">تفاصيل العنوان</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        {{-- Region --}}
                        <div class="space-y-2">
                            <label for="region" class="block text-sm font-medium text-slate-700">
                                المنطقة
                            </label>
                            <input type="text" id="region" name="region" value="{{ old('region') }}"
                                placeholder="المنطقة"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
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
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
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
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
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
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                            @error('floor')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Navigation Buttons --}}
            <div class="flex flex-col sm:flex-row gap-4 pt-8 mt-8 border-t border-slate-200">
                {{-- Back Button --}}
                <button type="button" onclick="goToStep1()"
                    class="flex-1 py-3 px-6 bg-slate-100 text-slate-700 font-semibold rounded-xl hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition-all duration-200 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    العودة إلى المعلومات الشخصية
                </button>

                {{-- Next Button --}}
                <button type="submit"
                    class="flex-1 py-3 px-6 bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold rounded-xl hover:from-green-700 hover:to-green-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                        </path>
                    </svg>
                    الانتقال إلى معلومات الوالدين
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
    // Function to go back to step 1
    function goToStep1() {
        window.location.href = "{{ route('students.postStep1') }}";
    }

    // Form validation
    const studentContactForm = document.getElementById('studentContactForm');

    studentContactForm.addEventListener('submit', function(e) {
        const phoneNumber = document.getElementById('phone_number').value.trim();
        const fphoneNumber = document.getElementById('fphone_number').value.trim();
        const mphoneNumber = document.getElementById('mphone_number').value.trim();
        const pphoneNumber = document.getElementById('pphone_number').value.trim();

        let isValid = true;
        let errorMessage = '';

        // Validate phone numbers if provided
        if (phoneNumber && !/^[0-9]{10}$/.test(phoneNumber)) {
            isValid = false;
            errorMessage = 'يرجى إدخال رقم هاتف الطالب صحيح (10 أرقام)';
        } else if (fphoneNumber && !/^[0-9]{10}$/.test(fphoneNumber)) {
            isValid = false;
            errorMessage = 'يرجى إدخال رقم هاتف الأب صحيح (10 أرقام)';
        } else if (mphoneNumber && !/^[0-9]{10}$/.test(mphoneNumber)) {
            isValid = false;
            errorMessage = 'يرجى إدخال رقم هاتف الأم صحيح (10 أرقام)';
        } else if (pphoneNumber && !/^[0-9]{10}$/.test(pphoneNumber)) {
            isValid = false;
            errorMessage = 'يرجى إدخال رقم هاتف ولي الأمر صحيح (10 أرقام)';
        }

        if (!isValid) {
            e.preventDefault();
            alert(errorMessage);
        }
    });
</script>
@endpush