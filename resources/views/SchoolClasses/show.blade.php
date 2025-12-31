{{-- resources/views/classes/show.blade.php --}}
@extends('layouts.app')

@section('title', 'عرض الصف')
@section('page-title', 'عرض الصف')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header with Actions --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('SchoolClass.index') }}" class="text-slate-500 hover:text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h1 class="text-2xl font-bold text-slate-800">عرض الصف الدراسي</h1>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('SchoolClass.edit', $schoolClass) }}"
                class="inline-flex items-center gap-2 bg-amber-600 text-white px-4 py-2.5 rounded-lg hover:bg-amber-700 transition-colors font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    تعديل
                </a>
                <button onclick="confirmDelete({{ $schoolClass->id }}, '{{ $schoolClass->name }}')"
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
            {{-- Class Header --}}
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6">
                <div class="flex flex-col md:flex-row items-center gap-6">
                    {{-- Class Icon --}}
                    <div class="relative">
                        <div
                            class="w-32 h-32 rounded-full bg-white border-4 border-white overflow-hidden flex items-center justify-center">
                            <div class="w-full h-full bg-blue-100 flex items-center justify-center">
                                <span class="text-blue-600 text-4xl font-bold">
                                    {{ mb_substr($schoolClass->name, 0, 1) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Class Info --}}
                    <div class="text-white flex-1 text-center md:text-right">
                        <h2 class="text-2xl font-bold mb-2">{{ $schoolClass->name }}</h2>
                        <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>تاريخ الإضافة: {{ $schoolClass->created_at->format('Y/m/d') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Class Details --}}
            <div class="p-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    {{-- Basic Information --}}
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">المعلومات الأساسية</h3>

                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-slate-500 mb-1">اسم الصف</p>
                                <p class="font-medium text-slate-800 text-lg">{{ $schoolClass->name }}</p>
                            </div>

                            <div>
                                <p class="text-sm text-slate-500 mb-1">معرف الصف</p>
                                <p class="font-medium text-slate-800">#{{ $schoolClass->id }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Statistics Information --}}
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-slate-800 border-b pb-2">إحصائيات</h3>

                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-slate-500 mb-1">حالة الصف</p>
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    نشط
                                </span>
                            </div>

                            <div>
                                <p class="text-sm text-slate-500 mb-1">تاريخ الإنشاء</p>
                                <p class="font-medium text-slate-800">{{ $schoolClass->created_at->format('Y/m/d h:i A') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Timestamps --}}
                <div class="mt-8 pt-6 border-t border-slate-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="text-sm">
                            <p class="text-slate-500">تاريخ الإضافة</p>
                            <p class="font-medium text-slate-800">{{ $schoolClass->created_at->format('Y/m/d h:i A') }}</p>
                        </div>

                        @if ($schoolClass->updated_at != $schoolClass->created_at)
                            <div class="text-sm">
                                <p class="text-slate-500">آخر تحديث</p>
                                <p class="font-medium text-slate-800">{{ $schoolClass->updated_at->format('Y/m/d h:i A') }}</p>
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
                <p class="text-slate-600 mb-6">هل أنت متأكد من حذف الصف <span id="deleteClassName"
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
            const deleteClassName = document.getElementById('deleteClassName');

            deleteForm.action = `/classes/${id}`;
            deleteClassName.textContent = name;
            modal.classList.remove('hidden');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
        }
    </script>
@endpush
