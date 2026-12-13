<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HVL99 CMS')</title>
    <link rel="icon" type="image/png" href="{{ asset('image/brand/logo.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F6F4F0] text-[#111111] antialiased">
    @php
        $adminUser = auth()->user();
        $navItems = [
            [
                'label' => 'Dashboard',
                'route' => 'admin.dashboard',
                'active' => request()->routeIs('admin.dashboard'),
                'icon' => 'dashboard',
            ],
            [
                'label' => 'Danh mục',
                'route' => 'admin.categories.index',
                'active' => request()->routeIs('admin.categories.*'),
                'icon' => 'categories',
            ],
            [
                'label' => 'Sản phẩm',
                'route' => 'admin.products.index',
                'active' => request()->routeIs('admin.products.*'),
                'icon' => 'products',
            ],
            ...(auth()->user()?->hasPermission('users.manage') ? [[
                'label' => 'Phân quyền',
                'route' => 'admin.access.index',
                'active' => request()->routeIs('admin.access.*'),
                'icon' => 'access',
            ]] : []),
            [
                'label' => 'Tài khoản',
                'route' => 'admin.profile.edit',
                'active' => request()->routeIs('admin.profile.*'),
                'icon' => 'profile',
            ],
        ];
    @endphp

    {{-- Mobile Backdrop --}}
    <div id="admin-sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-black/50 lg:hidden"></div>

    <div class="flex min-h-screen">
        {{-- Left Dark Sidebar (#0E0F12) --}}
        <aside
            id="admin-sidebar"
            class="fixed inset-y-0 left-0 z-40 flex w-60 -translate-x-full flex-col justify-between bg-[#0E0F12] text-white transition-transform duration-200 lg:static lg:translate-x-0"
        >
            <div>
                <div class="flex h-[72px] items-center justify-between px-5">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <img
                            src="{{ asset('image/brand/logo.png') }}"
                            alt="HVL99 Logo"
                            class="h-8 w-8 shrink-0 object-cover"
                        >
                        <span class="text-sm font-semibold tracking-[0.22em] text-white">HVL99 CMS</span>
                    </a>
                    <button
                        type="button"
                        id="admin-sidebar-close"
                        aria-label="Đóng menu"
                        class="text-[#9A968E] hover:text-white lg:hidden"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <nav class="mt-3 space-y-1 px-3" aria-label="Menu quản trị">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 text-sm transition-colors {{ $item['active'] ? 'bg-[#1D1F26] font-medium text-white' : 'text-[#9A968E] hover:bg-[#171920] hover:text-white' }}"
                        >
                            @if ($item['icon'] === 'dashboard')
                                <svg class="h-4 w-4 shrink-0 {{ $item['active'] ? 'text-[#B08D57]' : '' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h7v7H4V4zm9 0h7v7h-7V4zM4 13h7v7H4v-7zm9 0h7v7h-7v-7z"/>
                                </svg>
                            @elseif ($item['icon'] === 'categories')
                                <svg class="h-4 w-4 shrink-0 {{ $item['active'] ? 'text-[#B08D57]' : '' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                            @elseif ($item['icon'] === 'products')
                                <svg class="h-4 w-4 shrink-0 {{ $item['active'] ? 'text-[#B08D57]' : '' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/>
                                </svg>
                            @elseif ($item['icon'] === 'access')
                                <svg class="h-4 w-4 shrink-0 {{ $item['active'] ? 'text-[#B08D57]' : '' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                </svg>
                            @else
                                <svg class="h-4 w-4 shrink-0 {{ $item['active'] ? 'text-[#B08D57]' : '' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                </svg>
                            @endif
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="border-t border-white/10 p-3">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="flex w-full items-center gap-3 px-3.5 py-2.5 text-sm text-[#9A968E] transition-colors hover:bg-[#171920] hover:text-white"
                    >
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                        </svg>
                        <span>Đăng xuất</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Shell --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex h-[72px] items-center justify-between border-b border-[#E4E1DC] bg-white px-6 lg:px-10">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        id="admin-sidebar-open"
                        aria-label="Mở menu"
                        class="inline-flex h-9 w-9 items-center justify-center border border-[#E4E1DC] text-[#111111] lg:hidden"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                        </svg>
                    </button>
                    <h1 class="text-xl font-semibold tracking-tight text-[#111111]">
                        @yield('page_title', 'Bảng điều khiển')
                    </h1>
                </div>

                @if ($adminUser)
                    <a
                        href="{{ route('admin.profile.edit') }}"
                        class="flex items-center gap-3 text-sm text-[#6B6862] transition-colors hover:text-[#111111]"
                    >
                        <span class="hidden sm:inline">{{ $adminUser->email }}</span>
                        @if ($adminUser->avatarUrl())
                            <img
                                src="{{ $adminUser->avatarUrl() }}"
                                alt="{{ $adminUser->name }}"
                                class="h-9 w-9 rounded-full border border-[#E4E1DC] object-cover"
                            >
                        @else
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#B08D57] text-sm font-semibold text-white">
                                {{ $adminUser->initial() }}
                            </span>
                        @endif
                    </a>
                @endif
            </header>

            <main class="mx-auto w-full max-w-[1440px] flex-1 p-6 lg:px-10 lg:py-8">
                @if (session('success'))
                    <div class="mb-6 flex items-center justify-between border border-[#B08D57]/40 bg-white px-4 py-3 text-sm text-[#111111]">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-block h-2 w-2 shrink-0 rounded-full bg-[#B08D57]"></span>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#6B6862] hover:text-[#111111]" aria-label="Đóng">×</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 flex items-center justify-between border border-[#C0392B]/40 bg-[#FCECEA] px-4 py-3 text-sm text-[#C0392B]">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-block h-2 w-2 shrink-0 rounded-full bg-[#C0392B]"></span>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#C0392B]/70 hover:text-[#C0392B]" aria-label="Đóng">×</button>
                    </div>
                @endif

                @if (session('info'))
                    <div class="mb-6 flex items-center justify-between border border-[#E4E1DC] bg-[#F9F8F5] px-4 py-3 text-sm text-[#111111]">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-block h-2 w-2 shrink-0 rounded-full bg-[#6B6862]"></span>
                            <span>{{ session('info') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#6B6862] hover:text-[#111111]" aria-label="Đóng">×</button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Floating Toast Container for AJAX actions --}}
    <div id="admin-toast-container" class="pointer-events-none fixed right-6 top-6 z-50 flex w-full max-w-sm flex-col gap-2"></div>

    <x-admin.modals />
    @stack('scripts')
</body>
</html>
