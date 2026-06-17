<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Platform')" class="grid">
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.group :heading="__('Master Data')" class="grid">
                    <flux:sidebar.item icon="briefcase" :href="route('jabatan.index')" :current="request()->routeIs('jabatan.*')" wire:navigate>
                        {{ __('Jabatan') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="user-group" :href="route('pegawai.index')" :current="request()->routeIs('pegawai.*')" wire:navigate>
                        {{ __('Pegawai') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="calendar-days" :href="route('presensi.index')" :current="request()->routeIs('presensi.*')" wire:navigate>
                        {{ __('Presensi') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            @role('admin')
            <flux:sidebar.nav>
                <flux:sidebar.item icon="key" :href="route('tokens.index')" :current="request()->routeIs('tokens.*')" wire:navigate>
                    {{ __('API Tokens') }}
                </flux:sidebar.item>

                <flux:sidebar.item icon="book-open-text" :href="route('api.docs')" :current="request()->routeIs('api.docs')" wire:navigate>
                    {{ __('API Docs') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>
            @endrole

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{-- Toast --}}
        @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition class="fixed bottom-4 right-4 z-[100] max-w-sm">
            <div class="flex items-start gap-3 rounded-lg border bg-green-50 border-green-200 px-4 py-3 text-sm text-green-800 shadow-lg">
                <span class="flex-1">{{ session('success') }}</span>
                <button @click="show = false" class="shrink-0 opacity-60 hover:opacity-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
        @endif
        @if (session('error'))
        <div x-data="{ show: true }" x-show="show" x-transition class="fixed bottom-4 right-4 z-[100] max-w-sm">
            <div class="flex items-start gap-3 rounded-lg border bg-red-50 border-red-200 px-4 py-3 text-sm text-red-800 shadow-lg">
                <span class="flex-1">{{ session('error') }}</span>
                <button @click="show = false" class="shrink-0 opacity-60 hover:opacity-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
        @endif

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
