{{-- resources/views/ClassSections/create.blade.php --}}
@extends('layouts.app')

@section('title', 'إضافة صف مدرسي')
@section('page-title', 'إضافة صف مدرسي')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-5">
            <h2 class="text-xl font-bold text-white">ربط الصفوف بالشعب المدرسية</h2>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('ClassSection.store') }}" class="p-8">
            @csrf

            <div class="space-y-8">
                {{-- Classes Selection --}}
                <div>
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">اختر الصف:</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($classes as $class)
                            <label class="relative">
                                <input type="radio" 
                                       name="class_id" 
                                       value="{{ $class->id }}"
                                       required
                                       class="hidden peer">
                                <div class="p-4 border border-slate-200 rounded-lg cursor-pointer hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <span class="text-blue-600 font-semibold">
                                                {{ mb_substr($class->name, 0, 1) }}
                                            </span>
                                        </div>
                                        <span class="font-medium text-slate-800">{{ $class->name }}</span>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Sections Selection --}}
                <div>
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">اختر الشعب:</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($sections as $section)
                            <label class="relative">
                                <input type="checkbox" 
                                       name="sections[]" 
                                       value="{{ $section->id }}"
                                       class="hidden peer">
                                <div class="p-4 border border-slate-200 rounded-lg cursor-pointer hover:border-purple-300 peer-checked:border-purple-500 peer-checked:bg-purple-50 transition-all">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center">
                                            <span class="text-purple-600 font-semibold">
                                                {{ mb_substr($section->name, 0, 1) }}
                                            </span>
                                        </div>
                                        <span class="font-medium text-slate-800">{{ $section->name }}</span>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Submit Buttons --}}
            <div class="flex gap-4 pt-8 mt-8 border-t border-slate-200">
                <button type="submit"
                    class="flex-1 py-3 px-6 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                    حفظ الربط
                </button>
                <a href="{{ route('ClassSection.index') }}"
                    class="flex-1 py-3 px-6 bg-slate-100 text-slate-700 font-semibold rounded-lg hover:bg-slate-200 transition-colors text-center">
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Client-side Validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const classSelected = document.querySelector('input[name="class_id"]:checked');
        const sectionsSelected = document.querySelectorAll('input[name="sections[]"]:checked');

        if (!classSelected) {
            e.preventDefault();
            alert('يرجى اختيار صف مدرسي');
            return false;
        }

        if (sectionsSelected.length === 0) {
            e.preventDefault();
            alert('يرجى اختيار شعبة واحدة على الأقل');
            return false;
        }
    });
</script>
@endpush