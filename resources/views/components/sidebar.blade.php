{{-- resources/views/components/sidebar.blade.php --}}
<aside id="sidebar"
    class="fixed top-0 right-0 z-50 h-full w-64 bg-gradient-to-b from-blue-900 to-blue-950 text-white transform translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out shadow-2xl">
    {{-- Logo Section --}}
    <div class="h-16 flex items-center justify-center border-b border-blue-700/50">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                    </path>
                </svg>
            </div>
            <span class="text-xl font-bold text-white">إدارة الطلاب</span>
        </div>
    </div>

    {{-- Navigation Links --}}
    <nav class="p-4 space-y-2">
        <a href="{{ route('dashboard') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-blue-700/50 transition-all duration-200 group">
            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                </path>
            </svg>
            <span>لوحة التحكم</span>
        </a>

        <a href="{{ route('students.index') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-blue-700/50 transition-all duration-200 group">
            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                </path>
            </svg>
            <span>الطلاب</span>
        </a>

        {{-- <a href="{{ route('students.create') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-blue-700/50 transition-all duration-200 group">
            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
            </svg>
            <span>إضافة طالب</span>
        </a> --}}

        <a href="{{ route('subjects.index') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-blue-700/50 transition-all duration-200 group">
            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                </path>
            </svg>
            <span>المواد</span>
        </a>
        {{-- 
        <a href="{{ route('subjects.create') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-blue-700/50 transition-all duration-200 group">
            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>إضافة مادة</span>
        </a> --}}
        <a href="{{ route('SchoolClass.index') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-blue-700/50 transition-all duration-200 group">
            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V4a2 2 0 00-2-2h-8zM10 4h6M10 6h6M10 8h6M10 10h6M10 12h6M10 14h6" />
            </svg>
            <span>الفصول</span>
        </a>

        {{-- <a href="{{ route('SchoolClass.create') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-blue-700/50 transition-all duration-200 group">
            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>إضافة فصل</span>
        </a> --}}
        <a href="{{ route('SchoolSection.index') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-blue-700/50 transition-all duration-200 group">
            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 19v-5M12 14c-2 0-3-1-3-3s1-3 3-3 3 1 3 3-1 3-3 3zM7 19h10M5 14h14M10 10V5h4v5" />

            </svg>
            <span>الشعب</span>
        </a>

        {{-- <a href="{{ route('SchoolSection.create') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-blue-700/50 transition-all duration-200 group">
            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>إضافة شعبة</span>
        </a> --}}



        {{-- Class Sections Section --}}
        <div>
            <button onclick="toggleClassSections()"
                class="nav-link flex items-center justify-between w-full rounded-xl gap-3 px-4 py-3 text-sm font-medium cursor-pointer text-slate-300 hover:bg-blue-700/50 transition-all duration-200 group">
                <span class="flex items-center">
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round " stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    صف مدرسي
                </span>
                <svg id="classSectionsChevron" class="w-4 h-4 transition-transform duration-200" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            {{-- there is to way to unhide this div 
                1- you are in some url contains ClassSection 
                2- you press the button صف مدرسي
            --}}
            {{-- {{ $classSections }} --}}
            <div id="classSectionsMenu"
                class=" pl-2 mt-1 space-y-1  <?= str_contains($_SERVER['REQUEST_URI'], 'ClassSection') ? '' : 'hidden' ?> ">
                {{-- 
                    check if there is data came here
                --}}
                <ul id="sidebar-classes" class="space-y-1 mr-4">
                    @if (isset($classSections))
                        @forelse ($classSections as $classSection)
                            <li>
                                <a href="#"
                                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-blue-700/50 transition-all duration-200 group">
                                    <span>
                                        {{ $classSection->schoolClass->name }} -
                                        {{ $classSection->schoolSection->name }}
                                    </span>
                                </a>
                            </li>
                        @empty
                            <li class="px-4 py-3 text-slate-500 italic text-sm">No classes found</li>
                        @endforelse
                    @endif
                </ul>
            </div>
        </div>
        <a href="{{ route('ClassSection.create') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-blue-700/50 transition-all duration-200 group">
            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>إضافة صف مدرسي</span>
        </a>
        <a href="{{ route('ClassSectionStudent.create') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-blue-700/50 transition-all duration-200 group">
            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>إضافة طالب الى صف مدرسي</span>
        </a>

    </nav>


    {{--    
        I don't know what is this

        <ul id="sidebar-sections" class="space-y-1">
                    Sections will be loaded dynamically when a class is clicked 
                </ul> --}}



    <a href="{{ route('marks.weekly') }}"
        class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-blue-700/50 transition-all duration-200 group">
        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
            </path>
        </svg>
        <span>درجات الأسبوع</span>
    </a>
    </nav>

    {{-- Bottom Section --}}
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-blue-700/50">
        <div class="flex items-center gap-3 px-4 py-2">
            <div class="w-10 h-10 bg-blue-700 rounded-full flex items-center justify-center">
                <span class="text-sm font-bold">{{ substr(auth()->user()->name ?? 'م', 0, 1) }}</span>
            </div>
            <div class="flex-1">
                <p class="text-sm font-medium text-white">{{ auth()->user()->name ?? 'المستخدم' }}</p>
                <p class="text-xs text-slate-400">مدير النظام</p>
            </div>
        </div>
    </div>
</aside>

<script>
    function toggleClassSections() {
        const menu = document.getElementById('classSectionsMenu');
        const chevron = document.getElementById('classSectionsChevron');

        menu.classList.toggle('hidden');
        chevron.classList.toggle('rotate-180');
    }
</script>
