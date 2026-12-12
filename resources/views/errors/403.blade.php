<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 — Không có quyền truy cập | HVL99</title>
    <link rel="icon" type="image/png" href="{{ asset('image/brand/logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#F6F4F0] px-5 text-[#111111] antialiased">
    <div class="w-full max-w-md border border-[#E4E1DC] bg-white p-8 text-center">
        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#B08D57]">403 · FORBIDDEN</p>
        <h1 class="mt-3 text-2xl font-bold tracking-tight text-[#111111]">
            Không có quyền truy cập
        </h1>
        <p class="mt-3 text-sm leading-relaxed text-[#6B6862]">
            {{ $exception->getMessage() ?: 'Tài khoản của bạn không có quyền thực hiện thao tác này.' }}
        </p>
        <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
            @auth
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex h-10 items-center justify-center bg-[#B08D57] px-5 text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
                >
                    Về trang quản trị
                </a>
            @endauth
            <a
                href="{{ route('client.home') }}"
                class="inline-flex h-10 items-center justify-center border border-[#111111] bg-white px-5 text-sm font-medium text-[#111111] transition-colors hover:bg-[#F6F4F0]"
            >
                Về trang chủ
            </a>
        </div>
    </div>
</body>
</html>
