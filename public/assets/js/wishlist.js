/**
 * HVL99 Guest Wishlist Service (Browser LocalStorage + Batch Sync API)
 */
(function () {
    const STORAGE_KEY = 'brand_showcase_wishlist';
    const BATCH_ENDPOINT = '/api/v1/products/batch';

    function getWishlist() {
        try {
            const raw = window.localStorage.getItem(STORAGE_KEY);
            if (!raw) {
                return [];
            }
            const parsed = JSON.parse(raw);
            if (!Array.isArray(parsed)) {
                return [];
            }
            const unique = [];
            parsed.forEach((value) => {
                const id = Number(value);
                if (Number.isInteger(id) && id > 0 && !unique.includes(id)) {
                    unique.push(id);
                }
            });
            return unique;
        } catch {
            return [];
        }
    }

    function saveWishlist(ids) {
        try {
            window.localStorage.setItem(STORAGE_KEY, JSON.stringify(ids));
        } catch {
            // Ignore quota or storage restriction errors cleanly.
        }
        updateWishlistUI();
    }

    function addToWishlist(productId) {
        const id = Number(productId);
        if (!Number.isInteger(id) || id <= 0) {
            return false;
        }
        const ids = getWishlist();
        if (ids.includes(id)) {
            return false;
        }
        ids.push(id);
        saveWishlist(ids);
        return true;
    }

    function removeFromWishlist(productId) {
        const id = Number(productId);
        const ids = getWishlist().filter((item) => item !== id);
        saveWishlist(ids);
    }

    function showClientToast(message) {
        const container = document.getElementById('client-toast-container');
        if (!container || !message) {
            return;
        }

        const toast = document.createElement('div');
        toast.className = 'pointer-events-auto flex items-center justify-between gap-4 border border-[#0E0F12] bg-[#0E0F12] px-4 py-3 text-sm text-white shadow-lg transition-opacity duration-200';

        const left = document.createElement('div');
        left.className = 'flex items-center gap-2.5';

        const dot = document.createElement('span');
        dot.className = 'inline-block h-2 w-2 shrink-0 rounded-full bg-[#B08D57]';

        const text = document.createElement('span');
        text.textContent = message;

        left.appendChild(dot);
        left.appendChild(text);

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'text-xs opacity-70 hover:opacity-100';
        closeBtn.textContent = '×';
        closeBtn.setAttribute('aria-label', 'Đóng thông báo');
        closeBtn.addEventListener('click', () => toast.remove());

        toast.appendChild(left);
        toast.appendChild(closeBtn);
        container.appendChild(toast);

        window.setTimeout(() => {
            toast.classList.add('opacity-0');
            window.setTimeout(() => toast.remove(), 220);
        }, 3000);
    }

    function updateWishlistUI() {
        const ids = getWishlist();
        const count = ids.length;

        document.querySelectorAll('[data-wishlist-count]').forEach((el) => {
            el.textContent = String(count);
        });

        const subtitleCount = document.getElementById('wishlist-subtitle-count');
        if (subtitleCount) {
            subtitleCount.textContent = String(count);
        }

        document.querySelectorAll('[data-wishlist-btn]').forEach((btn) => {
            const productId = Number(btn.getAttribute('data-wishlist-btn'));
            const active = ids.includes(productId);
            const icon = btn.querySelector('[data-heart-icon]');
            const label = btn.querySelector('[data-wishlist-label]');
            const variant = btn.getAttribute('data-wishlist-variant') || 'icon';

            btn.setAttribute('aria-pressed', active ? 'true' : 'false');

            if (icon) {
                icon.setAttribute('fill', active ? 'currentColor' : 'none');
            }

            if (variant === 'detail') {
                btn.classList.toggle('bg-[#111111]', active);
                btn.classList.toggle('bg-[#B08D57]', !active);
                if (label) {
                    label.textContent = active ? 'Đã lưu yêu thích' : 'Thêm vào yêu thích';
                }
            } else {
                btn.classList.toggle('border-[#B08D57]', active);
                btn.classList.toggle('text-[#B08D57]', active);
                btn.classList.toggle('border-[#E4E1DC]', !active);
                btn.classList.toggle('text-[#111111]', !active);
            }
        });
    }

    function bindWishlistButtons() {
        document.addEventListener('click', (event) => {
            const btn = event.target.closest('[data-wishlist-btn]');
            if (!btn) {
                return;
            }

            event.preventDefault();
            const productId = Number(btn.getAttribute('data-wishlist-btn'));
            const ids = getWishlist();

            if (ids.includes(productId)) {
                removeFromWishlist(productId);
                showClientToast('Đã xóa sản phẩm khỏi mục yêu thích');
            } else {
                addToWishlist(productId);
                showClientToast('Đã thêm sản phẩm vào mục yêu thích');
            }
        });
    }

    function createExploreCardElement(catalogUrl) {
        const card = document.createElement('a');
        card.href = catalogUrl;
        card.className = 'flex aspect-square flex-col items-center justify-center border border-dashed border-[#D8D4CD] bg-white p-6 text-center transition-colors hover:border-[#B08D57]';

        card.innerHTML = `
            <span class="text-xl font-light text-[#6B6862]">+</span>
            <p class="mt-2 text-sm text-[#111111]">Khám phá thêm sản phẩm</p>
            <span class="mt-4 inline-flex border border-[#111111] px-4 py-2 text-xs font-medium text-[#111111]">
                Xem tất cả sản phẩm
            </span>
        `;

        return card;
    }

    function createWishlistCardElement(product, onRemove) {
        const article = document.createElement('article');
        article.className = 'group flex flex-col';
        article.setAttribute('data-wishlist-card-id', String(product.id));

        const imageWrap = document.createElement('div');
        imageWrap.className = 'relative aspect-square overflow-hidden border border-[#E4E1DC]/60 bg-[#F6F4F0]';

        const link = document.createElement('a');
        link.href = product.detail_url || `/products/${product.slug}`;
        link.className = 'block h-full w-full';

        const img = document.createElement('img');
        img.src = product.thumbnail_url;
        img.alt = product.name;
        img.className = 'h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]';
        link.appendChild(img);

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.setAttribute('aria-label', `Xóa ${product.name} khỏi danh sách yêu thích`);
        removeBtn.className = 'absolute right-3 top-3 inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#E4E1DC] bg-white text-sm text-[#111111] transition-colors hover:border-[#C0392B] hover:text-[#C0392B]';
        removeBtn.textContent = '×';
        removeBtn.addEventListener('click', () => onRemove(product.id, article));

        imageWrap.appendChild(link);
        imageWrap.appendChild(removeBtn);

        const body = document.createElement('div');
        body.className = 'mt-3.5';

        const ref = document.createElement('p');
        ref.className = 'text-[11px] uppercase tracking-wider text-[#73706A]';
        ref.textContent = product.reference_code || 'HVL99';

        const title = document.createElement('h3');
        title.className = 'mt-1 text-[15px] font-medium leading-snug text-[#111111] transition-colors group-hover:text-[#B08D57]';
        const titleLink = document.createElement('a');
        titleLink.href = product.detail_url || `/products/${product.slug}`;
        titleLink.textContent = product.name;
        title.appendChild(titleLink);

        const price = document.createElement('p');
        price.className = 'mt-1 text-sm font-semibold tabular-nums text-[#111111]';
        price.textContent = product.price_formatted;

        body.appendChild(ref);
        body.appendChild(title);
        body.appendChild(price);

        article.appendChild(imageWrap);
        article.appendChild(body);

        return article;
    }

    async function hydrateWishlistPage() {
        const grid = document.getElementById('wishlist-grid');
        const skeleton = document.getElementById('wishlist-skeleton');
        const emptyBox = document.getElementById('wishlist-empty');

        if (!grid) {
            return;
        }

        const catalogUrl = grid.getAttribute('data-catalog-url') || '/products';
        const ids = getWishlist();

        const renderEmpty = () => {
            skeleton?.classList.add('hidden');
            grid.innerHTML = '';
            grid.classList.remove('grid');
            grid.classList.add('hidden');
            emptyBox?.classList.remove('hidden');
        };

        if (ids.length === 0) {
            renderEmpty();
            return;
        }

        try {
            const response = await fetch(BATCH_ENDPOINT, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ ids }),
            });

            const payload = await response.json();
            const products = Array.isArray(payload?.data) ? payload.data : [];

            // Self-Healing Sync: purge deleted or hidden product IDs from localStorage.
            const validIds = products.map((p) => Number(p.id));
            if (validIds.length !== ids.length) {
                saveWishlist(validIds);
            }

            skeleton?.classList.add('hidden');

            if (products.length === 0) {
                renderEmpty();
                return;
            }

            emptyBox?.classList.add('hidden');
            grid.classList.remove('hidden');
            grid.classList.add('grid');
            grid.innerHTML = '';

            const handleRemove = (id, cardEl) => {
                removeFromWishlist(id);
                cardEl.remove();
                showClientToast('Đã xóa sản phẩm khỏi mục yêu thích');
                if (getWishlist().length === 0) {
                    renderEmpty();
                }
            };

            products.forEach((product) => {
                grid.appendChild(createWishlistCardElement(product, handleRemove));
            });

            grid.appendChild(createExploreCardElement(catalogUrl));
        } catch {
            skeleton?.classList.add('hidden');
            emptyBox?.classList.remove('hidden');
        }
    }

    window.WishlistService = {
        getWishlist,
        addToWishlist,
        removeFromWishlist,
        updateWishlistUI,
    };

    document.addEventListener('DOMContentLoaded', () => {
        updateWishlistUI();
        bindWishlistButtons();
        hydrateWishlistPage();
    });

    window.addEventListener('storage', (event) => {
        if (event.key === STORAGE_KEY) {
            updateWishlistUI();
            hydrateWishlistPage();
        }
    });
})();
