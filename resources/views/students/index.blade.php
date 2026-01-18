{{-- resources/views/students/index.blade.php --}}

@extends('layouts.app')

@section('title', 'الطلاب')

@section('content')
    <div class="space-y-6">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">الطلاب</h1>
                <p class="text-slate-500 mt-1">إدارة بيانات الطلاب</p>
            </div>
            <a href="{{ route('students.create',1) }}"
                class="inline-flex items-center justify-center gap-2 bg-blue-600 text-white px-4 py-2.5 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                إضافة طالب جديد
            </a>
        </div>

        {{-- Search & Filter
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
            <div class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1 relative">
                    <input type="text" id="searchInput" placeholder="البحث عن طالب..."
                        class="w-full pl-4 pr-10 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <svg class="w-5 h-5 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <select id="classFilter"
                    class="px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">جميع الصفوف</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
        </div> --}}

        {{-- Students Table --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full" id="studentsTable">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="text-right px-6 py-4 text-sm font-semibold text-slate-600">الطالب</th>
                            <th class="text-right px-6 py-4 text-sm font-semibold text-slate-600">رقم الهوية الوطنية</th>
                            <th class="text-right px-6 py-4 text-sm font-semibold text-slate-600">رقم الهاتف</th>
                            <th class="text-right px-6 py-4 text-sm font-semibold text-slate-600">تاريخ التسجيل</th>
                            <th class="text-center px-6 py-4 text-sm font-semibold text-slate-600">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($students as $student)
                            <tr class="hover:bg-slate-50 transition-colors student-row" 
                                data-name="{{ $student->fname }} {{ $student->mname }} {{ $student->lname }}"
                                data-national-id="{{ $student->national_id_number ?? '' }}">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center overflow-hidden">
                                            @if ($student->image)
                                                <img src="{{ asset('images/students/' . $student->image) }}"
                                                    alt="{{ $student->fname }} {{ $student->lname }}" 
                                                    class="w-full h-full object-cover">
                                            @else
                                                <span class="text-blue-600 font-semibold">
                                                    {{ mb_substr($student->fname, 0, 1) }}{{ mb_substr($student->lname, 0, 1) }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-right">
                                            <span class="font-medium text-slate-800 block">
                                                {{ $student->fname }} {{ $student->mname }} {{ $student->lname }}
                                            </span>
                                            @if($student->parent_job)
                                                <span class="text-xs text-slate-500">{{ $student->parent_job }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600" >
                                    {{ $student->national_id_number ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600" >
                                    @if($student->phone_number)
                                        <div class="flex flex-col">
                                            <span>{{ $student->phone_number }}</span>
                                            @if($student->fphone_number || $student->mphone_number)
                                                <div class="text-xs text-slate-400 mt-1">
                                                    @if($student->fphone_number)
                                                        <div>الأب: {{ $student->fphone_number }}</div>
                                                    @endif
                                                    @if($student->mphone_number)
                                                        <div>الأم: {{ $student->mphone_number }}</div>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $student->created_at->format('Y/m/d') }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('students.show', $student) }}"
                                            class="p-2 text-slate-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                            title="عرض">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('students.edit', $student) }}"
                                            class="p-2 text-slate-500 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-colors"
                                            title="تعديل">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <button type="button"
                                            onclick="confirmDelete({{ $student->id }}, '{{ $student->fname }} {{ $student->lname }}')"
                                            class="p-2 text-slate-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                            title="حذف">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                                        </svg>
                                        <p class="text-slate-500">لا يوجد طلاب حالياً</p>
                                        <a href="{{ route('students.create',1) }}"
                                            class="text-blue-600 hover:underline">إضافة طالب جديد</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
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
    const searchInput = document.getElementById('searchInput');
    const classFilter = document.getElementById('classFilter');
    const studentRows = document.querySelectorAll('.student-row');

    function filterStudents() {
        const searchTerm = searchInput?.value.toLowerCase() ?? '';
        const selectedClass = classFilter?.value ?? '';

        studentRows.forEach(row => {
            const name = row.dataset.name.toLowerCase();
            const classId = row.dataset.class;

            const matchesSearch = name.includes(searchTerm);
            const matchesClass = !selectedClass || classId === selectedClass;

            row.style.display = matchesSearch && matchesClass ? '' : 'none';
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterStudents);
    }

    if (classFilter) {
        classFilter.addEventListener('change', filterStudents);
    }

    // Delete confirmation function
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