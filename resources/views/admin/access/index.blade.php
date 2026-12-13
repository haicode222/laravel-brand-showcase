@extends('layouts.admin')

@section('title', 'Quản lý phân quyền RBAC — HVL99 CMS')
@section('page_title', 'Phân quyền RBAC')

@section('content')
    @if ($errors->any())
        <div class="mb-6 border border-[#C0392B]/40 bg-[#FCECEA] px-5 py-4 text-sm text-[#C0392B]">
            <p class="font-medium">Vui lòng kiểm tra lại dữ liệu phân quyền:</p>
            <ul class="mt-1.5 list-inside list-disc space-y-0.5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Left Column: CMS Users & Role Assignment --}}
        <div class="space-y-6 lg:col-span-7">
            <section class="border border-[#E4E1DC] bg-white p-6">
                <div class="flex items-center justify-between gap-2 border-b border-[#E4E1DC] pb-4">
                    <div>
                        <h2 class="text-base font-semibold text-[#111111]">Tài khoản quản trị & Biên tập</h2>
                        <p class="mt-1 text-xs text-[#6B6862]">Quản lý vai trò truy cập theo mô hình RBAC.</p>
                    </div>
                    <span class="border border-[#E4E1DC] bg-[#F9F8F5] px-2.5 py-0.5 text-xs font-medium text-[#6B6862]">
                        {{ $users->count() }} tài khoản
                    </span>
                </div>

                <div class="mt-4 divide-y divide-[#E4E1DC]">
                    @foreach ($users as $account)
                        @php
                            $accountRole = $account->role instanceof \App\Enums\UserRole
                                ? $account->role
                                : \App\Enums\UserRole::Admin;
                            $isSelf = auth()->id() === $account->id;
                        @endphp
                        <div class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-medium text-[#111111]">{{ $account->name }}</span>
                                    @if ($isSelf)
                                        <span class="bg-emerald-50 px-2 py-0.5 text-[11px] font-medium text-emerald-700">Bạn</span>
                                    @endif
                                    <span class="border border-[#E4E1DC] bg-[#FAF9F6] px-2 py-0.5 text-[11px] text-[#6B6862]">
                                        {{ $accountRole->label() }}
                                    </span>
                                </div>
                                <p class="mt-0.5 text-xs text-[#6B6862]">
                                    {{ $account->email }}{{ $account->phone ? ' · '.$account->phone : '' }}
                                </p>
                            </div>

                            <form
                                method="POST"
                                action="{{ route('admin.access.users.role', $account) }}"
                                class="flex shrink-0 items-center gap-2"
                            >
                                @csrf
                                @method('PATCH')
                                <select
                                    name="role"
                                    aria-label="Vai trò của {{ $account->email }}"
                                    @disabled($isSelf)
                                    class="h-9 border border-[#E4E1DC] bg-white px-2.5 text-xs text-[#111111] focus:border-[#B08D57] focus:outline-none disabled:bg-[#F6F4F0] disabled:text-[#73706A]"
                                >
                                    @foreach ($roles as $roleOption)
                                        <option value="{{ $roleOption->name }}" @selected($accountRole->value === $roleOption->name)>
                                            {{ $roleOption->label }}
                                        </option>
                                    @endforeach
                                </select>
                                @if (! $isSelf)
                                    <button
                                        type="submit"
                                        class="h-9 border border-[#111111] bg-white px-3 text-xs font-medium text-[#111111] transition-colors hover:bg-[#F6F4F0]"
                                    >
                                        Lưu vai trò
                                    </button>
                                @endif
                            </form>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Dynamic Role Permissions Matrix --}}
            <section class="border border-[#E4E1DC] bg-white p-6">
                <h2 class="text-base font-semibold text-[#111111]">Phân quyền chi tiết theo Vai trò</h2>
                <p class="mt-1 text-xs text-[#6B6862]">
                    Bật/tắt trực tiếp các permission (`tainguyen.hanhdong`) cho từng Role trong database.
                </p>

                <div class="mt-5 space-y-6">
                    @foreach ($roles as $role)
                        @php
                            $grantedCodes = $role->permissions->pluck('code')->all();
                        @endphp
                        <form
                            method="POST"
                            action="{{ route('admin.access.roles.permissions', $role) }}"
                            class="border border-[#E4E1DC] bg-[#FAF9F6] p-4"
                        >
                            @csrf
                            @method('PUT')

                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#E4E1DC] pb-3">
                                <div>
                                    <h3 class="text-sm font-semibold text-[#111111]">
                                        {{ $role->label }} <span class="font-mono text-xs text-[#73706A]">({{ $role->name }})</span>
                                    </h3>
                                    <p class="text-xs text-[#6B6862]">{{ $role->description }}</p>
                                </div>
                                <span class="text-xs text-[#6B6862]">
                                    {{ count($grantedCodes) }} / {{ $permissions->count() }} quyền
                                </span>
                            </div>

                            <div class="mt-3 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                                @foreach ($permissions as $permission)
                                    @php
                                        $lockedForAdmin = $role->name === 'admin'
                                            && in_array($permission->code, ['dashboard.view', 'profile.manage', 'users.manage', 'roles.manage'], true);
                                    @endphp
                                    <label class="flex cursor-pointer items-start gap-2.5 border border-[#E4E1DC] bg-white p-2.5 text-xs">
                                        <input
                                            type="checkbox"
                                            name="permissions[]"
                                            value="{{ $permission->code }}"
                                            @checked(in_array($permission->code, $grantedCodes, true))
                                            @disabled($lockedForAdmin)
                                            class="mt-0.5 h-4 w-4 accent-[#B08D57]"
                                        >
                                        <span>
                                            <span class="block font-medium text-[#111111]">{{ $permission->name }}</span>
                                            <span class="font-mono text-[11px] text-[#73706A]">{{ $permission->code }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>

                            <div class="mt-4 flex justify-end">
                                <button
                                    type="submit"
                                    class="inline-flex h-9 items-center bg-[#B08D57] px-4 text-xs font-medium text-white transition-colors hover:bg-[#9B7A47]"
                                >
                                    Cập nhật quyền {{ $role->label }}
                                </button>
                            </div>
                        </form>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- Right Column: Create New CMS User + Audit Log --}}
        <div class="space-y-6 lg:col-span-5">
            <section class="border border-[#E4E1DC] bg-white p-6">
                <h2 class="text-base font-semibold text-[#111111]">Tạo tài khoản CMS mới</h2>
                <p class="mt-1 text-xs text-[#6B6862]">Áp dụng nguyên tắc Least Privilege: mặc định chọn Biên tập viên.</p>

                <form method="POST" action="{{ route('admin.access.users.store') }}" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="new-user-name" class="block text-sm font-medium text-[#111111]">Họ và tên *</label>
                        <input
                            id="new-user-name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            class="mt-1.5 h-10 w-full border border-[#E4E1DC] bg-white px-3 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="new-user-email" class="block text-sm font-medium text-[#111111]">Email *</label>
                        <input
                            id="new-user-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            class="mt-1.5 h-10 w-full border border-[#E4E1DC] bg-white px-3 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none"
                        >
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="new-user-phone" class="block text-sm font-medium text-[#111111]">Số điện thoại</label>
                            <input
                                id="new-user-phone"
                                type="text"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="mt-1.5 h-10 w-full border border-[#E4E1DC] bg-white px-3 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none"
                            >
                        </div>
                        <div>
                            <label for="new-user-role" class="block text-sm font-medium text-[#111111]">Vai trò *</label>
                            <select
                                id="new-user-role"
                                name="role"
                                class="mt-1.5 h-10 w-full border border-[#E4E1DC] bg-white px-3 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none"
                            >
                                <option value="editor" @selected(old('role', 'editor') === 'editor')>Biên tập viên</option>
                                <option value="admin" @selected(old('role') === 'admin')>Quản trị viên</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="new-user-password" class="block text-sm font-medium text-[#111111]">Mật khẩu khởi tạo *</label>
                        <input
                            id="new-user-password"
                            type="password"
                            name="password"
                            required
                            placeholder="Tối thiểu 8 ký tự gồm chữ hoa, thường và số"
                            class="mt-1.5 h-10 w-full border border-[#E4E1DC] bg-white px-3 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none"
                        >
                    </div>

                    <button
                        type="submit"
                        class="flex h-10 w-full items-center justify-center bg-[#B08D57] text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
                    >
                        + Tạo tài khoản
                    </button>
                </form>
            </section>

            {{-- Audit Log Card --}}
            <section class="border border-[#E4E1DC] bg-white p-6">
                <h2 class="text-base font-semibold text-[#111111]">Nhật ký thay đổi phân quyền</h2>

                @if ($auditLogs->isEmpty())
                    <p class="mt-4 text-xs text-[#73706A]">Chưa có thao tác thay đổi quyền nào được ghi nhận.</p>
                @else
                    <div class="mt-4 divide-y divide-[#E4E1DC] text-xs">
                        @foreach ($auditLogs as $log)
                            <div class="py-3">
                                <p class="font-medium text-[#111111]">{{ $log->actionLabel() }}</p>
                                <p class="mt-0.5 text-[#6B6862]">
                                    Thực hiện: {{ $log->actor?->email ?? 'Hệ thống' }}
                                    @if ($log->targetUser)
                                        · Đối tượng: {{ $log->targetUser->email }}
                                    @elseif ($log->role)
                                        · Vai trò: {{ $log->role->label }}
                                    @endif
                                </p>
                                <p class="mt-0.5 tabular-nums text-[#9A968E]">
                                    {{ $log->created_at?->format('d/m/Y · H:i') }}
                                    @if ($log->ip_address)
                                        · IP: {{ $log->ip_address }}
                                    @endif
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
