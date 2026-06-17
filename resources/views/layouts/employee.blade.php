<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Employee Management' }} — {{ config('app.name') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        <!-- Vite -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gray-50 font-sans antialiased">
        <div class="flex h-screen overflow-hidden">
            {{-- Sidebar --}}
            <aside class="hidden lg:flex lg:flex-col w-64 bg-gray-900 text-white">
                {{-- Logo --}}
                <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-700">
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-500 text-white text-sm font-bold">
                        E
                    </div>
                    <span class="text-lg font-semibold tracking-tight">Employee MS</span>
                </div>

                {{-- Navigation --}}
                <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150
                              {{ request()->routeIs('dashboard') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Dashboard
                    </a>

                    <a href="{{ route('employees.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150
                              {{ request()->routeIs('employees.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        Employees
                    </a>

                    <a href="{{ route('attendance.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150
                              {{ request()->routeIs('attendance.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Attendance
                    </a>

                    <a href="{{ route('leave.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150
                              {{ request()->routeIs('leave.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Leave Requests
                    </a>

                    <a href="{{ route('worksheets.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150
                              {{ request()->routeIs('worksheets.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        Worksheets
                    </a>
                </nav>

                {{-- User section --}}
                <div class="border-t border-gray-700 px-4 py-4">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center w-8 h-8 rounded-full bg-indigo-500 text-white text-xs font-bold">
                            {{ auth()->user()->initials() }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <div class="mt-3 flex gap-2">
                        <a href="{{ route('profile.edit') }}" class="flex-1 text-center text-xs text-gray-400 hover:text-white transition-colors">
                            Settings
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full text-center text-xs text-gray-400 hover:text-white transition-colors">
                                Log out
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            {{-- Mobile header --}}
            <div class="lg:hidden fixed top-0 left-0 right-0 z-50 flex items-center justify-between bg-white border-b border-gray-200 px-4 py-3">
                <div class="flex items-center gap-2">
                    <button type="button" id="mobile-menu-toggle" class="text-gray-600 hover:text-gray-900" onclick="document.getElementById('mobile-sidebar').classList.toggle('hidden')">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <span class="font-semibold text-gray-900">Employee MS</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-7 h-7 rounded-full bg-indigo-500 text-white text-xs font-bold">
                        {{ auth()->user()->initials() }}
                    </div>
                </div>
            </div>

            {{-- Mobile sidebar overlay --}}
            <div id="mobile-sidebar" class="lg:hidden fixed inset-0 z-40 hidden">
                <div class="fixed inset-0 bg-gray-900/50" onclick="document.getElementById('mobile-sidebar').classList.toggle('hidden')"></div>
                <div class="fixed inset-y-0 left-0 w-64 bg-gray-900 text-white shadow-xl">
                    <div class="flex items-center justify-between px-6 py-5 border-b border-gray-700">
                        <span class="text-lg font-semibold">Employee MS</span>
                        <button type="button" class="text-gray-400 hover:text-white" onclick="document.getElementById('mobile-sidebar').classList.toggle('hidden')">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <nav class="px-4 py-6 space-y-1">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800' }}">Dashboard</a>
                        <a href="{{ route('employees.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('employees.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800' }}">Employees</a>
                        <a href="{{ route('attendance.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('attendance.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800' }}">Attendance</a>
                        <a href="{{ route('leave.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('leave.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800' }}">Leave Requests</a>
                        <a href="{{ route('worksheets.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('worksheets.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800' }}">Worksheets</a>
                    </nav>
                </div>
            </div>

            {{-- Main content --}}
            <main class="flex-1 overflow-y-auto lg:pt-0 pt-16">
                {{-- Flash messages --}}
                @if (session('success'))
                    <div class="mx-6 mt-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mx-6 mt-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Page content --}}
                <div class="p-6">
                    {{ $slot }}
                </div>
            </main>
        </div>

        {{-- Livewire scripts --}}
        @stack('scripts')
        @livewireScripts
    </body>
</html>
