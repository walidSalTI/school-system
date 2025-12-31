{{-- resources/views/components/navbar.blade.php --}}
<header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 lg:px-8 sticky top-0 z-30 shadow-sm">
    {{-- Mobile Menu Button --}}
    <button 
        onclick="toggleSidebar()" 
        class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition-colors"
        aria-label="فتح القائمة"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>

    {{-- Page Title --}}
    <div class="flex-1 lg:flex-none">
        <h1 class="text-lg lg:text-xl font-bold text-slate-800">@yield('page-title', 'لوحة التحكم')</h1>
    </div>

    {{-- Right Section --}}
    <div class="flex items-center gap-4">
        {{-- Notifications --}}
        <button class="relative p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
        </button>

        {{-- User Dropdown (Desktop) --}}
        <div class="hidden lg:flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-700 rounded-full flex items-center justify-center shadow-lg">
                <span class="text-sm font-bold text-white">{{ substr(auth()->user()->name ?? 'م', 0, 1) }}</span>
            </div>
        </div>
    </div>
</header>
@if ((str_contains($_SERVER['REQUEST_URI'], 'students/create')))
@include('components.tabs')
    
@endif