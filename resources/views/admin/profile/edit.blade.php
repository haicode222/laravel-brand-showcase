@extends('layouts.admin')

@section('title', 'Tài khoản quản trị — HVL99 CMS')
@section('page_title', 'Tài khoản quản trị')

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Left Column: Personal Info & Password Change --}}
        <div class="space-y-6 lg:col-span-8">
            {{-- Profile Details Form --}}
            <section class="border border-[#E4E1DC] bg-white p-6">
                <h2 class="text-base font-semibold text-[#111111]">Thông tin cá nhân</h2>

                <form
                    method="POST"
                    action="{{ route('admin.profile.update') }}"
                    enctype="multipart/form-data"
                    class="mt-5"
                >
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col gap-4 border-b border-[#E4E1DC] pb-6 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            <img
                                id="profile-avatar-preview"
                                src="{{ $user->avatarUrl() ?? '' }}"
                                alt="{{ $user->name }}"
                                class="h-16 w-16 shrink-0 rounded-full border border-[#E4E1DC] object-cover {{ $user->avatarUrl() ? '' : 'hidden' }}"
                            >
                            <span
                                id="profile-avatar-initial"
                                class="h-16 w-16 shrink-0 items-center justify-center rounded-full bg-[#B08D57] text-2xl font-semibold text-white {{ $user->avatarUrl() ? 'hidden' : 'inline-flex' }}"
                            >
                                {{ $user->initial() }}
                            </span>
                            <div>
                                <p class="text-base font-semibold text-[#111111]">{{ $user->name }}</p>
                                <p class="text-sm text-[#6B6862]">{{ $role->label() }}</p>
                            </div>
                        </div>

                        <div>
                            <label
                                for="profile-avatar-input"
                                class="inline-flex h-10 cursor-pointer items-center gap-2 border border-[#111111] bg-white px-4 text-sm font-medium text-[#111111] transition-colors hover:bg-[#F6F4F0]"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                </svg>
                                <span>Đổi ảnh đại diện</span>
                            </label>
                            <input
                                id="profile-avatar-input"
                                type="file"
                                name="avatar"
                                accept="image/jpeg,image/png,image/webp"
                                class="sr-only"
                            >
                            @error('avatar')
                                <p class="mt-1.5 text-xs text-[#C0392B]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="profile-name-input" class="block text-sm font-medium text-[#111111]">
                                Họ và tên *
                            </label>
                            <input
                                id="profile-name-input"
                                type="text"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                required
                                class="mt-2 h-11 w-full border border-[#E4E1DC] bg-white px-3.5 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none"
                            >
                            @error('name')
                                <p class="mt-1 text-xs text-[#C0392B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="profile-phone-input" class="block text-sm font-medium text-[#111111]">
                                Số điện thoại
                            </label>
                            <input
                                id="profile-phone-input"
                                type="text"
                                name="phone"
                                value="{{ old('phone', $user->phone) }}"
                                placeholder="0912 345 678"
                                class="mt-2 h-11 w-full border border-[#E4E1DC] bg-white px-3.5 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none"
                            >
                            @error('phone')
                                <p class="mt-1 text-xs text-[#C0392B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="profile-email-input" class="block text-sm font-medium text-[#111111]">
                                Email đăng nhập *
                            </label>
                            <input
                                id="profile-email-input"
                                type="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                required
                                class="mt-2 h-11 w-full border border-[#E4E1DC] bg-white px-3.5 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none"
                            >
                            @error('email')
                                <p class="mt-1 text-xs text-[#C0392B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="profile-role-readonly" class="block text-sm font-medium text-[#111111]">
                                Vai trò
                            </label>
                            <input
                                id="profile-role-readonly"
                                type="text"
                                value="{{ $role->label() }}"
                                readonly
                                class="mt-2 h-11 w-full border border-[#E4E1DC] bg-[#F6F4F0] px-3.5 text-sm text-[#6B6862] focus:outline-none"
                            >
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end">
                        <button
                            type="submit"
                            class="inline-flex h-11 items-center bg-[#B08D57] px-6 text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
                        >
                            Lưu thay đổi
                        </button>
                    </div>
                </form>
            </section>

            {{-- Change Password Card --}}
            <section class="border border-[#E4E1DC] bg-white p-6">
                <h2 class="text-base font-semibold text-[#111111]">Đổi mật khẩu</h2>

                <form method="POST" action="{{ route('admin.profile.password') }}" class="mt-5 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current-password-input" class="block text-sm font-medium text-[#111111]">
                            Mật khẩu hiện tại
                        </label>
                        <div class="relative mt-2">
                            <input
                                id="current-password-input"
                                type="password"
                                name="current_password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••••"
                                class="h-11 w-full border border-[#E4E1DC] bg-white pl-3.5 pr-11 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none"
                            >
                            <button
                                type="button"
                                data-toggle-password="current-password-input"
                                aria-label="Hiện hoặc ẩn mật khẩu hiện tại"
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
                        @error('current_password')
                            <p class="mt-1 text-xs text-[#C0392B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="new-password-input" class="block text-sm font-medium text-[#111111]">
                                Mật khẩu mới
                            </label>
                            <div class="relative mt-2">
                                <input
                                    id="new-password-input"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Tối thiểu 8 ký tự"
                                    class="h-11 w-full border border-[#E4E1DC] bg-white pl-3.5 pr-11 text-sm text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                                >
                                <button
                                    type="button"
                                    data-toggle-password="new-password-input"
                                    aria-label="Hiện hoặc ẩn mật khẩu mới"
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
                                <p class="mt-1 text-xs text-[#C0392B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="confirm-password-input" class="block text-sm font-medium text-[#111111]">
                                Xác nhận mật khẩu mới
                            </label>
                            <div class="relative mt-2">
                                <input
                                    id="confirm-password-input"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Nhập lại mật khẩu mới"
                                    class="h-11 w-full border border-[#E4E1DC] bg-white pl-3.5 pr-11 text-sm text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                                >
                                <button
                                    type="button"
                                    data-toggle-password="confirm-password-input"
                                    aria-label="Hiện hoặc ẩn xác nhận mật khẩu"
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
                        </div>
                    </div>

                    <p class="text-xs text-[#73706A]">
                        Mật khẩu cần có chữ hoa, chữ thường và chữ số. Mật khẩu được mã hóa Bcrypt trước khi lưu.
                    </p>

                    <div class="flex justify-end">
                        <button
                            type="submit"
                            class="inline-flex h-11 items-center bg-[#B08D57] px-6 text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
                        >
                            Cập nhật mật khẩu
                        </button>
                    </div>
                </form>
            </section>
        </div>

        {{-- Right Column: Active Session & Role Permissions --}}
        <div class="space-y-6 lg:col-span-4">
            {{-- Session Card --}}
            <section class="border border-[#E4E1DC] bg-white p-6">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-semibold text-[#111111]">Phiên đăng nhập</h2>
                    <span class="border border-[#E4E1DC] bg-[#F9F8F5] px-2.5 py-0.5 text-xs font-medium text-[#6B6862]">
                        {{ count($sessionSummary['sessions']) }} phiên
                    </span>
                </div>

                <dl class="mt-4 grid grid-cols-2 gap-4 border-b border-[#E4E1DC] pb-4 text-sm">
                    <div>
                        <dt class="text-xs text-[#73706A]">Đăng nhập gần nhất</dt>
                        <dd class="mt-0.5 font-medium tabular-nums text-[#111111]">
                            {{ $user->last_login_at?->format('d/m/Y · H:i') ?? 'Phiên hiện tại' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs text-[#73706A]">Đổi mật khẩu lần cuối</dt>
                        <dd class="mt-0.5 font-medium tabular-nums text-[#111111]">
                            {{ $user->password_changed_at?->format('d/m/Y') ?? 'Chưa cập nhật' }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-4 space-y-3">
                    <p class="text-xs font-medium uppercase tracking-wider text-[#73706A]">Thiết bị đang đăng nhập</p>

                    @foreach ($sessionSummary['sessions'] as $activeSession)
                        <div class="flex items-start justify-between gap-3 border border-[#E4E1DC] bg-[#FAF9F6] p-3">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-sm font-medium text-[#111111]">{{ $activeSession['device'] }}</span>
                                    @if ($activeSession['is_current'])
                                        <span class="inline-flex items-center gap-1 bg-emerald-50 px-2 py-0.5 text-[11px] font-medium text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Hiện tại
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-1 text-xs text-[#6B6862]">
                                    IP: {{ $activeSession['ip_address'] }} · {{ $activeSession['last_active_human'] }}
                                </p>
                                <p class="mt-0.5 text-[11px] tabular-nums text-[#9A968E]">
                                    Hoạt động: {{ $activeSession['last_active_at'] }}
                                </p>
                            </div>

                            @if (! $activeSession['is_current'])
                                <form method="POST" action="{{ route('admin.profile.sessions.destroy', $activeSession['id']) }}" class="shrink-0">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="border border-[#E4E1DC] bg-white px-2.5 py-1 text-xs font-medium text-[#C0392B] transition-colors hover:border-[#C0392B] hover:bg-[#FCECEA]"
                                    >
                                        Đăng xuất
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if ($sessionSummary['api_tokens_count'] > 0)
                    <div class="mt-4 flex items-center justify-between border-t border-[#E4E1DC] pt-3 text-xs text-[#6B6862]">
                        <span>Token API đang hoạt động</span>
                        <span class="font-semibold tabular-nums text-[#111111]">{{ $sessionSummary['api_tokens_count'] }} token</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.profile.logout-other-devices') }}" class="mt-5">
                    @csrf
                    <button
                        type="submit"
                        class="flex h-10 w-full items-center justify-center border border-[#111111] bg-white text-sm font-medium text-[#111111] transition-colors hover:bg-[#F6F4F0]"
                    >
                        Đăng xuất khỏi các thiết bị khác
                    </button>
                </form>

                <p class="mt-2.5 text-[11px] leading-relaxed text-[#73706A]">
                    Hủy toàn bộ phiên trình duyệt khác, token API và khóa đăng nhập tự động từ thiết bị lạ.
                </p>
            </section>

            {{-- Permissions Card --}}
            <section class="border border-[#E4E1DC] bg-white p-6">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-semibold text-[#111111]">Quyền hạn RBAC</h2>
                    <span class="border border-[#E4E1DC] bg-[#F9F8F5] px-2.5 py-0.5 text-xs font-medium text-[#6B6862]">
                        {{ $role->label() }}
                    </span>
                </div>

                <dl class="mt-5 space-y-3.5 text-sm">
                    @foreach ($permissions as $permission)
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-[#6B6862]">{{ $permission['label'] }}</dt>
                            <dd class="font-medium text-[#111111]">{{ $permission['scope'] }}</dd>
                        </div>
                    @endforeach
                </dl>

                <div class="mt-5 border-t border-[#E4E1DC] pt-4">
                    <p class="text-[11px] font-medium uppercase tracking-wider text-[#73706A]">
                        Mã quyền được cấp ({{ count($user->permissionCodes()) }})
                    </p>
                    <div class="mt-2.5 flex flex-wrap gap-1.5">
                        @foreach ($user->permissionCodes() as $code)
                            <span class="border border-[#E4E1DC] bg-[#FAF9F6] px-2 py-0.5 font-mono text-[11px] text-[#111111]">
                                {{ $code }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
