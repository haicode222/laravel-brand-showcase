/**
 * HVL99 Admin CMS interactive behaviors
 */

function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

function slugifyVietnamese(value) {
    return String(value || '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[đĐ]/g, 'd')
        .toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .trim()
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
}

function showAdminToast(message, variant = 'success') {
    const container = document.getElementById('admin-toast-container');
    if (!container || !message) {
        return;
    }

    const toast = document.createElement('div');
    const isError = variant === 'error';
    toast.className = [
        'pointer-events-auto flex items-center justify-between gap-4 border px-4 py-3 text-sm shadow-lg transition-all duration-200',
        isError
            ? 'border-[#C0392B] bg-white text-[#C0392B]'
            : 'border-[#0E0F12] bg-[#0E0F12] text-white',
    ].join(' ');

    const left = document.createElement('div');
    left.className = 'flex items-center gap-2.5';

    const dot = document.createElement('span');
    dot.className = isError
        ? 'inline-block h-2 w-2 shrink-0 rounded-full bg-[#C0392B]'
        : 'inline-block h-2 w-2 shrink-0 rounded-full bg-[#B08D57]';

    const text = document.createElement('span');
    text.textContent = message;

    left.appendChild(dot);
    left.appendChild(text);

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'text-xs opacity-70 hover:opacity-100';
    closeBtn.setAttribute('aria-label', 'Đóng thông báo');
    closeBtn.textContent = '×';
    closeBtn.addEventListener('click', () => toast.remove());

    toast.appendChild(left);
    toast.appendChild(closeBtn);
    container.appendChild(toast);

    window.setTimeout(() => {
        toast.classList.add('opacity-0');
        window.setTimeout(() => toast.remove(), 220);
    }, 3600);
}

window.showAdminToast = showAdminToast;

function initPasswordToggles() {
    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-toggle-password');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) {
                return;
            }

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';

            const showIcon = button.querySelector('[data-eye-show]');
            const hideIcon = button.querySelector('[data-eye-hide]');
            if (showIcon && hideIcon) {
                showIcon.classList.toggle('hidden', isHidden);
                hideIcon.classList.toggle('hidden', !isHidden);
            }
        });
    });
}

function initSidebarDrawer() {
    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('admin-sidebar-backdrop');
    const openBtn = document.getElementById('admin-sidebar-open');
    const closeBtn = document.getElementById('admin-sidebar-close');

    if (!sidebar || !backdrop) {
        return;
    }

    const setOpen = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
    };

    openBtn?.addEventListener('click', () => setOpen(true));
    closeBtn?.addEventListener('click', () => setOpen(false));
    backdrop.addEventListener('click', () => setOpen(false));
}

function setToggleVisualState(button, active) {
    const knob = button.querySelector('[data-toggle-knob]');
    button.setAttribute('aria-checked', active ? 'true' : 'false');
    button.dataset.active = active ? '1' : '0';

    button.classList.toggle('bg-[#B08D57]', active);
    button.classList.toggle('bg-[#D8D4CD]', !active);

    if (knob) {
        knob.classList.toggle('translate-x-5', active);
        knob.classList.toggle('translate-x-0.5', !active);
    }
}

function initAjaxToggles() {
    document.querySelectorAll('[data-ajax-toggle]').forEach((button) => {
        button.addEventListener('click', async () => {
            if (button.disabled) {
                return;
            }

            const url = button.getAttribute('data-url');
            const stateKey = button.getAttribute('data-key') || 'is_featured';
            const previousState = button.dataset.active === '1';
            const optimisticState = !previousState;

            if (!url) {
                return;
            }

            button.disabled = true;
            setToggleVisualState(button, optimisticState);

            try {
                const response = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                    body: JSON.stringify({}),
                });

                const payload = await response.json().catch(() => ({}));

                if (!response.ok || payload.success === false) {
                    throw new Error(payload.message || 'Không thể cập nhật, vui lòng thử lại.');
                }

                const serverState = Boolean(payload[stateKey]);
                setToggleVisualState(button, serverState);
                showAdminToast(payload.message || 'Đã cập nhật trạng thái thành công.');
            } catch (error) {
                setToggleVisualState(button, previousState);
                showAdminToast(error.message || 'Không thể cập nhật, vui lòng thử lại.', 'error');
            } finally {
                button.disabled = false;
            }
        });
    });
}

function initDeleteAndWarningModals() {
    const deleteModal = document.getElementById('admin-delete-modal');
    const deleteTitle = document.getElementById('admin-delete-title');
    const deleteDesc = document.getElementById('admin-delete-desc');
    const deleteForm = document.getElementById('admin-delete-form');
    const deleteSubmitLabel = document.getElementById('admin-delete-submit-label');

    const warnModal = document.getElementById('admin-warn-modal');
    const warnTitle = document.getElementById('admin-warn-title');
    const warnDesc = document.getElementById('admin-warn-desc');
    const warnActionLink = document.getElementById('admin-warn-action-link');

    const closeModal = (modal) => {
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    };

    const openModal = (modal) => {
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    };

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modalId = btn.getAttribute('data-close-modal');
            closeModal(modalId ? document.getElementById(modalId) : btn.closest('[role="dialog"]'));
        });
    });

    [deleteModal, warnModal].forEach((modal) => {
        modal?.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal(modal);
            }
        });
    });

    document.querySelectorAll('[data-open-delete-modal]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const count = Number(trigger.getAttribute('data-products-count') || 0);
            const warnUrl = trigger.getAttribute('data-warn-url');
            const categoryName = trigger.getAttribute('data-item-name') || '';

            if (count > 0 && warnModal) {
                if (warnTitle) {
                    warnTitle.textContent = 'Không thể xóa danh mục';
                }
                if (warnDesc) {
                    warnDesc.textContent = `Danh mục “${categoryName}” đang có ${count} sản phẩm. Vui lòng chuyển hoặc xóa các sản phẩm trước khi xóa danh mục.`;
                }
                if (warnActionLink && warnUrl) {
                    warnActionLink.setAttribute('href', warnUrl);
                }
                openModal(warnModal);
                return;
            }

            if (!deleteModal || !deleteForm) {
                return;
            }

            deleteForm.setAttribute('action', trigger.getAttribute('data-action') || '');
            if (deleteTitle) {
                deleteTitle.textContent = trigger.getAttribute('data-title') || 'Xác nhận xóa?';
            }
            if (deleteDesc) {
                deleteDesc.textContent = trigger.getAttribute('data-description') || '';
            }
            if (deleteSubmitLabel) {
                deleteSubmitLabel.textContent = trigger.getAttribute('data-confirm-label') || 'Xóa';
            }
            openModal(deleteModal);
        });
    });
}

function initCategoryModal() {
    const modal = document.getElementById('category-form-modal');
    const form = document.getElementById('category-modal-form');
    if (!modal || !form) {
        return;
    }

    const modalTitle = document.getElementById('category-modal-title');
    const methodField = document.getElementById('category-method-field');
    const modalTypeField = document.getElementById('category-modal-type');
    const modalIdField = document.getElementById('category-modal-id');
    const nameInput = document.getElementById('category-name-input');
    const slugInput = document.getElementById('category-slug-input');
    const descInput = document.getElementById('category-description-input');
    const visibleCheckbox = document.getElementById('category-visible-input');
    const visibleTrack = document.getElementById('category-visible-track');
    const visibleKnob = document.getElementById('category-visible-knob');
    const templateChipList = document.getElementById('category-template-chips');
    const templateInput = document.getElementById('category-template-input');
    const templateAddBtn = document.getElementById('category-template-add-btn');

    let slugManuallyEdited = false;
    let templateKeys = [];

    const syncVisibleSwitch = () => {
        const checked = Boolean(visibleCheckbox?.checked);
        visibleTrack?.classList.toggle('bg-[#B08D57]', checked);
        visibleTrack?.classList.toggle('bg-[#D8D4CD]', !checked);
        visibleKnob?.classList.toggle('translate-x-5', checked);
        visibleKnob?.classList.toggle('translate-x-0.5', !checked);
    };

    const renderTemplateChips = () => {
        if (!templateChipList) {
            return;
        }
        templateChipList.innerHTML = '';

        templateKeys.forEach((key, index) => {
            const chip = document.createElement('span');
            chip.className = 'inline-flex items-center gap-1.5 border border-[#E4E1DC] bg-[#F6F4F0] px-2.5 py-1 text-xs font-medium text-[#111111]';

            const label = document.createElement('span');
            label.textContent = key;

            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'spec_templates[]';
            hidden.value = key;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'text-[#6B6862] hover:text-[#C0392B]';
            removeBtn.textContent = '×';
            removeBtn.setAttribute('aria-label', `Xóa mẫu ${key}`);
            removeBtn.addEventListener('click', () => {
                templateKeys.splice(index, 1);
                renderTemplateChips();
            });

            chip.appendChild(label);
            chip.appendChild(hidden);
            chip.appendChild(removeBtn);
            templateChipList.appendChild(chip);
        });
    };

    const addTemplateKey = () => {
        if (!templateInput) {
            return;
        }
        const raw = templateInput.value.trim();
        if (!raw) {
            return;
        }
        raw.split(',').forEach((part) => {
            const cleaned = part.trim();
            if (cleaned && !templateKeys.includes(cleaned)) {
                templateKeys.push(cleaned);
            }
        });
        templateInput.value = '';
        renderTemplateChips();
    };

    templateAddBtn?.addEventListener('click', addTemplateKey);
    templateInput?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            addTemplateKey();
        }
    });

    visibleCheckbox?.addEventListener('change', syncVisibleSwitch);

    nameInput?.addEventListener('input', () => {
        if (!slugManuallyEdited && slugInput) {
            slugInput.value = slugifyVietnamese(nameInput.value);
        }
    });

    slugInput?.addEventListener('input', () => {
        slugManuallyEdited = slugInput.value.trim() !== '';
    });

    const openModal = () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    document.querySelectorAll('[data-open-create-category]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const storeUrl = btn.getAttribute('data-store-url') || '';
            form.setAttribute('action', storeUrl);
            if (methodField) {
                methodField.value = 'POST';
            }
            if (modalTypeField) {
                modalTypeField.value = 'create';
            }
            if (modalIdField) {
                modalIdField.value = '';
            }
            if (modalTitle) {
                modalTitle.textContent = 'Thêm danh mục mới';
            }
            if (nameInput) {
                nameInput.value = '';
            }
            if (slugInput) {
                slugInput.value = '';
            }
            if (descInput) {
                descInput.value = '';
            }
            if (visibleCheckbox) {
                visibleCheckbox.checked = true;
            }
            slugManuallyEdited = false;
            templateKeys = [];
            renderTemplateChips();
            syncVisibleSwitch();
            openModal();
            nameInput?.focus();
        });
    });

    document.querySelectorAll('[data-open-edit-category]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const updateUrl = btn.getAttribute('data-update-url') || '';
            const categoryId = btn.getAttribute('data-id') || '';
            const name = btn.getAttribute('data-name') || '';
            const slug = btn.getAttribute('data-slug') || '';
            const description = btn.getAttribute('data-description') || '';
            const isVisible = btn.getAttribute('data-visible') === '1';
            const templatesRaw = btn.getAttribute('data-templates') || '[]';

            form.setAttribute('action', updateUrl);
            if (methodField) {
                methodField.value = 'PUT';
            }
            if (modalTypeField) {
                modalTypeField.value = 'edit';
            }
            if (modalIdField) {
                modalIdField.value = categoryId;
            }
            if (modalTitle) {
                modalTitle.textContent = 'Chỉnh sửa danh mục';
            }
            if (nameInput) {
                nameInput.value = name;
            }
            if (slugInput) {
                slugInput.value = slug;
            }
            if (descInput) {
                descInput.value = description;
            }
            if (visibleCheckbox) {
                visibleCheckbox.checked = isVisible;
            }
            slugManuallyEdited = true;

            try {
                const parsed = JSON.parse(templatesRaw);
                templateKeys = Array.isArray(parsed) ? parsed.filter(Boolean) : [];
            } catch {
                templateKeys = [];
            }

            renderTemplateChips();
            syncVisibleSwitch();
            openModal();
            nameInput?.focus();
        });
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.querySelectorAll('[data-close-category-modal]').forEach((btn) => {
        btn.addEventListener('click', closeModal);
    });

    // Re-open automatically if server validation failed on submit.
    if (modal.dataset.reopen === '1') {
        try {
            const initial = JSON.parse(modal.dataset.initialTemplates || '[]');
            templateKeys = Array.isArray(initial) ? initial.filter(Boolean) : [];
        } catch {
            templateKeys = [];
        }
        renderTemplateChips();
        syncVisibleSwitch();
        openModal();
    }
}

function initProductForm() {
    const form = document.getElementById('product-editor-form');
    if (!form) {
        return;
    }

    const nameInput = document.getElementById('product-name-input');
    const slugInput = document.getElementById('product-slug-input');
    const categorySelect = document.getElementById('product-category-select');
    const isEditMode = form.dataset.isEdit === '1';
    let slugEdited = isEditMode || Boolean(slugInput?.value.trim());

    nameInput?.addEventListener('input', () => {
        if (!slugEdited && slugInput) {
            slugInput.value = slugifyVietnamese(nameInput.value);
        }
    });

    slugInput?.addEventListener('input', () => {
        slugEdited = slugInput.value.trim() !== '';
    });

    // Thumbnail preview
    const thumbnailInput = document.getElementById('product-thumbnail-input');
    const thumbnailPreview = document.getElementById('product-thumbnail-preview');
    const thumbnailPlaceholder = document.getElementById('product-thumbnail-placeholder');

    thumbnailInput?.addEventListener('change', () => {
        const file = thumbnailInput.files?.[0];
        if (!file || !thumbnailPreview) {
            return;
        }
        const reader = new FileReader();
        reader.onload = (event) => {
            thumbnailPreview.src = String(event.target?.result || '');
            thumbnailPreview.classList.remove('hidden');
            thumbnailPlaceholder?.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    });

    // Featured toggle switch visual state
    const featuredCheckbox = document.getElementById('product-featured-input');
    const featuredTrack = document.getElementById('product-featured-track');
    const featuredKnob = document.getElementById('product-featured-knob');
    const syncFeatured = () => {
        const checked = Boolean(featuredCheckbox?.checked);
        featuredTrack?.classList.toggle('bg-[#B08D57]', checked);
        featuredTrack?.classList.toggle('bg-[#D8D4CD]', !checked);
        featuredKnob?.classList.toggle('translate-x-5', checked);
        featuredKnob?.classList.toggle('translate-x-0.5', !checked);
    };
    featuredCheckbox?.addEventListener('change', syncFeatured);
    syncFeatured();

    // Dynamic specifications builder
    const specsContainer = document.getElementById('product-specs-list');
    const addSpecBtn = document.getElementById('product-add-spec-btn');
    const applyTemplateBtn = document.getElementById('product-apply-template-btn');

    const getSpecRowCount = () => specsContainer?.querySelectorAll('[data-spec-row]').length || 0;

    const reindexSpecs = () => {
        specsContainer?.querySelectorAll('[data-spec-row]').forEach((row, index) => {
            const keyInput = row.querySelector('[data-spec-key]');
            const valInput = row.querySelector('[data-spec-value]');
            if (keyInput) {
                keyInput.name = `specifications[${index}][spec_key]`;
            }
            if (valInput) {
                valInput.name = `specifications[${index}][spec_value]`;
            }
        });
    };

    const createSpecRow = (specKey = '', specValue = '') => {
        if (!specsContainer) {
            return;
        }
        const index = getSpecRowCount();
        const row = document.createElement('div');
        row.setAttribute('data-spec-row', '');
        row.className = 'grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-center';

        row.innerHTML = `
            <div class="sm:col-span-4">
                <input
                    type="text"
                    name="specifications[${index}][spec_key]"
                    value=""
                    data-spec-key
                    placeholder="Tên thông số"
                    class="w-full border border-[#E4E1DC] bg-white px-3.5 py-2.5 text-sm text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                >
            </div>
            <div class="sm:col-span-7">
                <input
                    type="text"
                    name="specifications[${index}][spec_value]"
                    value=""
                    data-spec-value
                    placeholder="Giá trị thông số"
                    class="w-full border border-[#E4E1DC] bg-white px-3.5 py-2.5 text-sm text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                >
            </div>
            <div class="flex justify-end sm:col-span-1">
                <button
                    type="button"
                    data-remove-spec
                    class="inline-flex h-9 w-9 items-center justify-center border border-transparent text-[#6B6862] hover:border-[#E4E1DC] hover:text-[#C0392B]"
                    title="Xóa thông số"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        `;

        row.querySelector('[data-spec-key]').value = specKey;
        row.querySelector('[data-spec-value]').value = specValue;
        row.querySelector('[data-remove-spec]').addEventListener('click', () => {
            row.remove();
            reindexSpecs();
        });

        specsContainer.appendChild(row);
    };

    specsContainer?.querySelectorAll('[data-remove-spec]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('[data-spec-row]')?.remove();
            reindexSpecs();
        });
    });

    addSpecBtn?.addEventListener('click', () => createSpecRow());

    const applyCategoryTemplates = (force = false) => {
        if (!categorySelect || !specsContainer) {
            return;
        }
        const selectedOption = categorySelect.options[categorySelect.selectedIndex];
        if (!selectedOption) {
            return;
        }

        let templates = [];
        try {
            templates = JSON.parse(selectedOption.getAttribute('data-templates') || '[]');
        } catch {
            templates = [];
        }

        if (!Array.isArray(templates) || templates.length === 0) {
            return;
        }

        const existingRows = Array.from(specsContainer.querySelectorAll('[data-spec-row]'));
        const hasAnyValue = existingRows.some((row) => {
            const val = row.querySelector('[data-spec-value]')?.value.trim() || '';
            return val !== '';
        });

        if (!force && hasAnyValue) {
            return;
        }

        const existingValues = new Map();
        existingRows.forEach((row) => {
            const k = row.querySelector('[data-spec-key]')?.value.trim();
            const v = row.querySelector('[data-spec-value]')?.value.trim();
            if (k && v) {
                existingValues.set(k, v);
            }
        });

        specsContainer.innerHTML = '';
        templates.forEach((key) => {
            createSpecRow(key, existingValues.get(key) || '');
        });
    };

    categorySelect?.addEventListener('change', () => applyCategoryTemplates(false));
    applyTemplateBtn?.addEventListener('click', () => applyCategoryTemplates(true));

    // Gallery drag-and-drop reordering & multi-file accumulator
    const galleryGrid = document.getElementById('product-gallery-grid');
    const galleryInput = document.getElementById('product-gallery-input');
    const pendingDataTransfer = new DataTransfer();
    let draggedCard = null;

    const refreshGalleryBadges = () => {
        if (!galleryGrid) {
            return;
        }
        galleryGrid.querySelectorAll('[data-gallery-card]').forEach((card, index) => {
            const badge = card.querySelector('[data-order-badge]');
            if (badge) {
                badge.textContent = String(index + 1);
            }
        });
    };

    const syncPendingFilesInput = () => {
        if (!galleryInput || !galleryGrid) {
            return;
        }
        const reordered = new DataTransfer();
        galleryGrid.querySelectorAll('[data-gallery-card][data-new-index]').forEach((card) => {
            const idx = Number(card.getAttribute('data-new-index'));
            const file = pendingDataTransfer.files[idx];
            if (file) {
                reordered.items.add(file);
            }
        });
        galleryInput.files = reordered.files;
    };

    const bindCardEvents = (card) => {
        card.addEventListener('dragstart', () => {
            draggedCard = card;
            card.classList.add('opacity-50');
        });

        card.addEventListener('dragend', () => {
            card.classList.remove('opacity-50');
            draggedCard = null;
            refreshGalleryBadges();
            syncPendingFilesInput();
        });

        card.addEventListener('dragover', (event) => {
            event.preventDefault();
            if (!draggedCard || draggedCard === card || !galleryGrid) {
                return;
            }
            const rect = card.getBoundingClientRect();
            const after = event.clientX > rect.left + rect.width / 2 || event.clientY > rect.top + rect.height / 2;
            if (after) {
                card.after(draggedCard);
            } else {
                card.before(draggedCard);
            }
        });

        const removeBtn = card.querySelector('[data-remove-gallery-card]');
        removeBtn?.addEventListener('click', () => {
            card.remove();
            refreshGalleryBadges();
            syncPendingFilesInput();
        });
    };

    galleryGrid?.querySelectorAll('[data-gallery-card]').forEach(bindCardEvents);

    galleryInput?.addEventListener('change', () => {
        if (!galleryGrid || !galleryInput.files) {
            return;
        }

        Array.from(galleryInput.files).forEach((file) => {
            const fileIndex = pendingDataTransfer.items.length;
            pendingDataTransfer.items.add(file);

            const card = document.createElement('div');
            card.setAttribute('data-gallery-card', '');
            card.setAttribute('data-new-index', String(fileIndex));
            card.setAttribute('draggable', 'true');
            card.className = 'group relative aspect-square cursor-move border border-[#E4E1DC] bg-[#F6F4F0]';

            card.innerHTML = `
                <img src="" alt="" class="h-full w-full object-cover">
                <span data-order-badge class="absolute left-1.5 top-1.5 inline-flex h-5 min-w-5 items-center justify-center bg-[#111111] px-1 text-[11px] font-semibold text-white"></span>
                <button type="button" data-remove-gallery-card aria-label="Xóa ảnh" class="absolute right-1.5 top-1.5 inline-flex h-5 w-5 items-center justify-center bg-[#111111]/80 text-xs text-white hover:bg-[#C0392B]">×</button>
            `;

            const img = card.querySelector('img');
            const reader = new FileReader();
            reader.onload = (e) => {
                if (img) {
                    img.src = String(e.target?.result || '');
                }
            };
            reader.readAsDataURL(file);

            bindCardEvents(card);
            galleryGrid.appendChild(card);
        });

        refreshGalleryBadges();
        syncPendingFilesInput();
    });
}

function initProfileAvatarPreview() {
    const input = document.getElementById('profile-avatar-input');
    const previewImg = document.getElementById('profile-avatar-preview');
    const fallbackInitial = document.getElementById('profile-avatar-initial');

    input?.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file || !previewImg) {
            return;
        }
        const reader = new FileReader();
        reader.onload = (event) => {
            previewImg.src = String(event.target?.result || '');
            previewImg.classList.remove('hidden');
            fallbackInitial?.classList.remove('inline-flex');
            fallbackInitial?.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initPasswordToggles();
    initSidebarDrawer();
    initAjaxToggles();
    initDeleteAndWarningModals();
    initCategoryModal();
    initProductForm();
    initProfileAvatarPreview();
});
