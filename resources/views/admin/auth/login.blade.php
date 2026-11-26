<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng nhập quản trị — HVL99 CMS</title>
    <link rel="icon" type="image/png" href="{{ asset('image/brand/logo.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-[#111111] antialiased">
    <div class="grid min-h-screen grid-cols-1 lg:grid-cols-2">
        {{-- Left Brand Showcase Panel (#0E0F12) --}}
        <section class="hidden flex-col items-center justify-center bg-[#0E0F12] px-12 py-12 text-center lg:flex">
            <div class="w-full max-w-[440px]">
                <img
                    src="{{ asset('image/brand/admin-login.png') }}"
                    alt="Bộ sưu tập sản phẩm thương hiệu HVL99"
                    class="mx-auto aspect-square w-full max-w-[380px] object-contain"
                >
                <div class="mt-8 flex flex-col items-center gap-2">
                    <div class="flex items-center gap-3">
                        <img
                            src="{{ asset('image/brand/logo.png') }}"
                            alt="HVL99 Logo"
                            class="h-8 w-8 object-cover"
                        >
                        <span class="text-xl font-semibold tracking-[0.35em] text-white">HVL99</span>
                    </div>
                    <p class="text-sm text-[#9A968E]">Hệ quản trị nội dung (CMS)</p>
                </div>
            </div>
        </section>

        {{-- Right Login Form Panel --}}
        <main class="flex flex-col items-center justify-center bg-white px-6 py-12 sm:px-12">
            <div class="w-full max-w-[420px]">
                {{-- Mobile Brand Lockup --}}
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <img
                        src="{{ asset('image/brand/logo.png') }}"
                        alt="HVL99 Logo"
                        class="h-9 w-9 object-cover"
                    >
                    <div>
                        <p class="text-sm font-semibold tracking-[0.25em] text-[#111111]">HVL99</p>
                        <p class="text-xs text-[#6B6862]">Hệ quản trị nội dung (CMS)</p>
                    </div>
                </div>

                <h1 class="text-[28px] font-semibold tracking-tight text-[#111111]">
                    Đăng nhập quản trị
                </h1>
                <p class="mt-1.5 text-sm text-[#6B6862]">
                    Dành cho quản trị viên và đội ngũ marketing.
                </p>

                @if ($errors->any())
                    <div class="mt-6 border border-[#C0392B]/40 bg-[#FCECEA] px-4 py-3 text-sm text-[#C0392B]">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-8 space-y-5">
                    @csrf

                    <div>
                        <label for="login-email" class="block text-sm font-medium text-[#111111]">
                            Email
                        </label>
                        <input
                            id="login-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="admin@hvl99.vn"
                            class="mt-2 h-11 w-full border border-[#E4E1DC] bg-white px-3.5 text-sm text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs text-[#C0392B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="login-password" class="block text-sm font-medium text-[#111111]">
                            Mật khẩu
                        </label>
                        <div class="relative mt-2">
                            <input
                                id="login-password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••••"
                                class="h-11 w-full border border-[#E4E1DC] bg-white pl-3.5 pr-11 text-sm text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                            >
                            <button
                                type="button"
                                data-toggle-password="login-password"
                                aria-label="Hiện hoặc ẩn mật khẩu"
                                class="absolute inset-y-0 right-0 flex w-10 items-center justify-center text-[#6B6862] hover:text-[#111111]"
                            >
                                <svg data-eye-show class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <svg data-eye-hide class="hidden h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-[#C0392B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between pt-0.5 text-sm">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-[#6B6862]">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                @checked(old('remember'))
                                class="h-4 w-4 border-[#E4E1DC] accent-[#B08D57]"
                            >
                            <span>Ghi nhớ đăng nhập</span>
                        </label>

                        <button
                            type="button"
                            onclick="document.getElementById('forgot-password-note').classList.toggle('hidden')"
                            class="text-[#6B6862] transition-colors hover:text-[#111111]"
                        >
                            Quên mật khẩu?
                        </button>
                    </div>

                    <div id="forgot-password-note" class="hidden border border-[#E4E1DC] bg-[#F6F4F0] px-3.5 py-2.5 text-xs leading-relaxed text-[#6B6862]">
                        Hệ thống không tự động gửi email khôi phục công khai. Vui lòng liên hệ quản trị viên cấp cao để đặt lại mật khẩu tài khoản CMS.
                    </div>

                    <button
                        type="submit"
                        class="h-11 w-full bg-[#B08D57] text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
                    >
                        Đăng nhập
                    </button>
                </form>

                <p class="mt-6 text-xs text-[#73706A]">
                    Phiên làm việc được bảo mật. Mật khẩu được mã hóa Bcrypt.
                </p>
            </div>
        </main>
    </div>
</body>
</html>
