{{-- resources/views/marks/weekly.blade.php --}}
@extends('layouts.app')

@section('title', 'درجات الأسبوع')
@section('page-title', 'درجات الأسبوع')

@section('content')
    <div class="space-y-6">
        {{-- Student Info Header --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <div class="flex flex-col md:flex-row md:items-center gap-6">
                {{-- Student Avatar --}}
                <div
                    class="w-20 h-20 rounded-full bg-gradient-to-br from-blue-600 to-blue-700 flex items-center justify-center shadow-lg flex-shrink-0">
                    @if (isset($student->image))
                        <img src="{{ asset('storage/' . $student->image) }}" alt="{{ $student->name }}"
                            class="w-full h-full rounded-full object-cover">
                    @else
                        <span class="text-2xl font-bold text-white">{{ substr($student->name ?? 'ط', 0, 1) }}</span>
                    @endif
                </div>

                {{-- Student Details --}}
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-slate-800">{{ $student->name ?? 'اسم الطالب' }}</h2>
                    <div class="flex flex-wrap gap-4 mt-2">
                        <span class="inline-flex items-center gap-2 text-slate-600">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                </path>
                            </svg>
                            {{ $student->class?? 'الفصل' }}
                        </span>
                        <span class="inline-flex items-center gap-2 text-slate-600">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            {{ $week->name ?? 'الأسبوع الحالي' }}
                        </span>
                    </div>
                </div>

                {{-- Week Badge --}}
                <div class="bg-gradient-to-r from-purple-600 to-purple-700 text-white px-6 py-3 rounded-xl shadow-lg">
                    <p class="text-sm font-medium opacity-90">الأسبوع</p>
                    <p class="text-2xl font-bold">{{ $week->number ?? 1 }}</p>
                </div>
            </div>
        </div>

        {{-- Marks Form --}}
        <form id="marksForm" method="POST" action="{{ route('marks.store') }}">
            @csrf
            <input type="hidden" name="student_id" value="{{ $student->id ?? '' }}">
            <input type="hidden" name="week_id" value="{{ $week->id ?? '' }}">

            {{-- Marks Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @forelse($subjects ?? [] as $subject)
                    <div
                        class="mark-card bg-white rounded-2xl shadow-sm border border-slate-100 p-5 hover:shadow-lg transition-shadow">
                        {{-- Subject Header --}}
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-slate-800">{{ $subject->name_ar }}</h3>
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-lg">
                                الحد الأقصى: {{ $subject->max_mark }}
                            </span>
                        </div>

                        {{-- Mark Input --}}
                        <div class="relative">
                            <input type="number" name="marks[{{ $subject->id }}]" id="mark_{{ $subject->id }}"
                                data-max="{{ $subject->max_mark }}" value="{{ $existingMarks[$subject->id] ?? '' }}"
                                placeholder="0" min="0" max="{{ $subject->max_mark }}"
                                class="mark-input w-full px-4 py-4 text-2xl font-bold text-center rounded-xl border-2 border-slate-200 bg-slate-50 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <span class="text-slate-400 text-lg font-medium">/ {{ $subject->max_mark }}</span>
                            </div>
                        </div>

                        {{-- Validation Error --}}
                        <p class="mark-error text-sm text-red-500 mt-2 hidden flex items-center justify-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span>الدرجة تتجاوز الحد الأقصى</span>
                        </p>
                    </div>
                @empty
                    {{-- Empty State --}}
                    <div class="col-span-full bg-white rounded-2xl shadow-sm border border-slate-100 p-12 text-center">
                        <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                        <p class="text-slate-500">لا توجد مواد مسجلة</p>
                        <a href="{{ route('subjects.create') }}"
                            class="inline-block mt-4 text-blue-600 hover:text-blue-700 font-medium">
                            إضافة مادة جديدة
                        </a>
                    </div>
                @endforelse
            </div>

            {{-- Submit Section --}}
            @if (isset($subjects) && count($subjects) > 0)
                <div class="mt-8 bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        {{-- Summary --}}
                        <div class="flex items-center gap-4">
                            <div class="text-center">
                                <p class="text-sm text-slate-500">إجمالي المواد</p>
                                <p class="text-2xl font-bold text-slate-800">{{ count($subjects) }}</p>
                            </div>
                            <div class="w-px h-12 bg-slate-200"></div>
                            <div class="text-center">
                                <p class="text-sm text-slate-500">المواد المُدخلة</p>
                                <p id="filledCount" class="text-2xl font-bold text-emerald-600">0</p>
                            </div>
                        </div>

                        {{-- Save Button --}}
                        <button type="submit" id="saveBtn"
                            class="w-full sm:w-auto py-3 px-8 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                            حفظ الدرجات
                        </button>
                    </div>
                </div>
            @endif
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // DOM Elements
        const markInputs = document.querySelectorAll('.mark-input');
        const saveBtn = document.getElementById('saveBtn');
        const filledCount = document.getElementById('filledCount');
        const marksForm = document.getElementById('marksForm');

        // Track validation state
        let invalidInputs = new Set();

        // Update filled count
        function updateFilledCount() {
            let count = 0;
            markInputs.forEach(input => {
                if (input.value !== '' && input.value !== null) {
                    count++;
                }
            });
            if (filledCount) {
                filledCount.textContent = count;
            }
        }

        // Validate single input
        function validateInput(input) {
            const value = parseFloat(input.value);
            const max = parseFloat(input.dataset.max);
            const card = input.closest('.mark-card');
            const errorEl = card.querySelector('.mark-error');

            // Check if value exceeds max
            if (input.value !== '' && (value > max || value < 0)) {
                // Invalid - show error
                input.classList.remove('border-slate-200', 'border-emerald-500');
                input.classList.add('border-red-500', 'bg-red-50');
                errorEl.classList.remove('hidden');
                invalidInputs.add(input.id);
            } else if (input.value !== '' && value >= 0 && value <= max) {
                // Valid with value - show success
                input.classList.remove('border-slate-200', 'border-red-500', 'bg-red-50');
                input.classList.add('border-emerald-500', 'bg-emerald-50');
                errorEl.classList.add('hidden');
                invalidInputs.delete(input.id);
            } else {
                // Empty - reset to default
                input.classList.remove('border-red-500', 'border-emerald-500', 'bg-red-50', 'bg-emerald-50');
                input.classList.add('border-slate-200');
                errorEl.classList.add('hidden');
                invalidInputs.delete(input.id);
            }

            // Update submit button state
            updateSubmitButton();
        }

        // Update submit button state
        function updateSubmitButton() {
            if (saveBtn) {
                saveBtn.disabled = invalidInputs.size > 0;
            }
        }

        // Add event listeners to all mark inputs
        markInputs.forEach(input => {
            // Real-time validation
            input.addEventListener('input', function() {
                validateInput(this);
                updateFilledCount();
            });

            // Validate on blur
            input.addEventListener('blur', function() {
                validateInput(this);
            });

            // Initial validation
            validateInput(input);
        });

        // Initial count update
        updateFilledCount();

        // Form submission validation
        marksForm.addEventListener('submit', function(e) {
            if (invalidInputs.size > 0) {
                e.preventDefault();
                alert('يرجى تصحيح الدرجات التي تتجاوز الحد الأقصى');
                return false;
            }
        });
    </script>
@endpush
