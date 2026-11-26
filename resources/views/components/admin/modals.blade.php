{{-- Reusable Delete Confirmation Modal (popup_delete.jpg) --}}
<div
    id="admin-delete-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="admin-delete-title"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4"
>
    <div class="w-full max-w-md border border-[#E4E1DC] bg-white p-7 shadow-2xl">
        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-full bg-[#FCECEA] text-[#C0392B]">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </div>

        <h3 id="admin-delete-title" class="text-xl font-semibold text-[#111111]">
            Xác nhận xóa?
        </h3>
        <p id="admin-delete-desc" class="mt-2.5 text-sm leading-relaxed text-[#6B6862]">
            Thao tác xóa không thể hoàn tác.
        </p>

        <form id="admin-delete-form" method="POST" action="" class="mt-7 flex items-center justify-end gap-3">
            @csrf
            @method('DELETE')
            <button
                type="button"
                data-close-modal="admin-delete-modal"
                class="border border-[#111111] bg-white px-5 py-2.5 text-sm font-medium text-[#111111] transition-colors hover:bg-[#F6F4F0]"
            >
                Hủy
            </button>
            <button
                type="submit"
                id="admin-delete-submit-label"
                class="bg-[#C0392B] px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-[#A93226]"
            >
                Xóa
            </button>
        </form>
    </div>
</div>

{{-- Reusable Restrict Constraint Warning Modal (popup_warn.jpg) --}}
<div
    id="admin-warn-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="admin-warn-title"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4"
>
    <div class="w-full max-w-md border border-[#E4E1DC] bg-white p-7 shadow-2xl">
        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-full bg-[#FDF3E3] text-[#B08D57]">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
            </svg>
        </div>

        <h3 id="admin-warn-title" class="text-xl font-semibold text-[#111111]">
            Không thể xóa danh mục
        </h3>
        <p id="admin-warn-desc" class="mt-2.5 text-sm leading-relaxed text-[#6B6862]">
            Danh mục này vẫn còn sản phẩm trực thuộc. Vui lòng chuyển hoặc xóa các sản phẩm trước khi xóa danh mục.
        </p>

        <div class="mt-7 flex items-center justify-end gap-3">
            <button
                type="button"
                data-close-modal="admin-warn-modal"
                class="border border-[#111111] bg-white px-5 py-2.5 text-sm font-medium text-[#111111] transition-colors hover:bg-[#F6F4F0]"
            >
                Đã hiểu
            </button>
            <a
                id="admin-warn-action-link"
                href="{{ route('admin.products.index') }}"
                class="bg-[#B08D57] px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
            >
                Xem sản phẩm
            </a>
        </div>
    </div>
</div>
