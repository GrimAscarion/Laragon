document.addEventListener('DOMContentLoaded', () => {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // 1. Mobile Navigation Drawer
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
        });
    }

    // 2. Intro Video Overlay
    const introOverlay = document.getElementById('intro-overlay');
    const introVideo = document.getElementById('intro-video');
    const skipIntroBtn = document.getElementById('skip-intro-btn');

    if (introOverlay) {
        if (sessionStorage.getItem('introSudahDiputar')) {
            introOverlay.style.display = 'none';
        } else {
            document.body.style.overflow = 'hidden';

            const tutupIntro = () => {
                introOverlay.classList.add('opacity-0');
                setTimeout(() => {
                    introOverlay.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }, 600);
                sessionStorage.setItem('introSudahDiputar', 'true');
            };

            if (skipIntroBtn) {
                skipIntroBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    tutupIntro();
                });
            }

            if (introVideo) {
                introVideo.addEventListener('ended', tutupIntro);
                introVideo.addEventListener('error', () => setTimeout(tutupIntro, 800));
                introOverlay.addEventListener('click', tutupIntro);
                setTimeout(tutupIntro, 5000);
            } else {
                setTimeout(tutupIntro, 3000);
            }
        }
    }

    // 3. Filter Katalog Produk (Pencarian + Kategori DB + Tipe Motor)
    const searchInput = document.getElementById('searchInput');
    const categorySelect = document.getElementById('categorySelect');
    const productCards = document.querySelectorAll('.product-card');
    const productCount = document.getElementById('productCount');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const resetFiltersBtn = document.getElementById('resetFiltersBtn');
    const emptyCatalogState = document.getElementById('emptyCatalogState');

    if (productCards.length > 0 && (searchInput || categorySelect || filterBtns.length > 0)) {
        let currentMotorFilter = 'all';

        const applyCatalogFilter = () => {
            const searchTerm = (searchInput ? searchInput.value : '').trim().toLowerCase();
            const selectedCatId = categorySelect ? categorySelect.value : '0';
            let visibleCount = 0;

            productCards.forEach((card) => {
                const title = card.getAttribute('data-title') || '';
                const category = card.getAttribute('data-category') || '';
                const categoryId = card.getAttribute('data-category-id') || '0';
                const motor = card.getAttribute('data-motor') || '';

                const matchCat = selectedCatId === '0' || categoryId === selectedCatId;
                const matchMotor = currentMotorFilter === 'all' || motor.includes(currentMotorFilter) || title.includes(currentMotorFilter);
                const matchSearch = searchTerm === '' || title.includes(searchTerm) || category.includes(searchTerm) || motor.includes(searchTerm);

                if (matchCat && matchMotor && matchSearch) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (productCount) {
                productCount.textContent = String(visibleCount);
            }
            if (emptyCatalogState) {
                emptyCatalogState.classList.toggle('hidden', visibleCount > 0);
            }
        };

        if (searchInput) {
            searchInput.addEventListener('input', applyCatalogFilter);
        }
        if (categorySelect) {
            categorySelect.addEventListener('change', applyCatalogFilter);
        }

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                filterBtns.forEach((b) => {
                    b.classList.remove('active', 'bg-purple-600', 'text-white');
                    b.classList.add('bg-gray-100', 'text-gray-700');
                });
                btn.classList.remove('bg-gray-100', 'text-gray-700');
                btn.classList.add('active', 'bg-purple-600', 'text-white');
                currentMotorFilter = btn.getAttribute('data-filter') || 'all';
                applyCatalogFilter();
            });
        });

        if (resetFiltersBtn) {
            resetFiltersBtn.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                if (categorySelect) categorySelect.value = '0';
                currentMotorFilter = 'all';
                filterBtns.forEach((b) => {
                    const isAll = b.getAttribute('data-filter') === 'all';
                    b.classList.toggle('active', isAll);
                    b.classList.toggle('bg-purple-600', isAll);
                    b.classList.toggle('text-white', isAll);
                    b.classList.toggle('bg-gray-100', !isAll);
                    b.classList.toggle('text-gray-700', !isAll);
                });
                applyCatalogFilter();
            });
        }

        // Jalankan filter awal (misal saat membuka katalog.php?kategori=2)
        applyCatalogFilter();
    }

    // 4. Countdown Promo
    const heroCountdown = document.getElementById('hero-countdown');
    if (heroCountdown) {
        const updateHeroTimer = () => {
            const d = new Date();
            const hoursLeft = 23 - d.getHours();
            const minsLeft = 59 - d.getMinutes();
            heroCountdown.textContent = `${hoursLeft} Jam ${minsLeft} Menit`;
        };
        updateHeroTimer();
        setInterval(updateHeroTimer, 60000);
    }

    const fsHours = document.getElementById('fs-hours');
    if (fsHours) {
        const countDownDate = Date.now() + (2 * 60 * 60 * 1000) + (15 * 60 * 1000);
        setInterval(() => {
            const distance = countDownDate - Date.now();
            const fsMinutes = document.getElementById('fs-minutes');
            const fsSeconds = document.getElementById('fs-seconds');

            if (distance <= 0) {
                fsHours.textContent = '00';
                if (fsMinutes) fsMinutes.textContent = '00';
                if (fsSeconds) fsSeconds.textContent = '00';
                return;
            }
            fsHours.textContent = Math.floor((distance / (1000 * 60 * 60)) % 24).toString().padStart(2, '0');
            if (fsMinutes) fsMinutes.textContent = Math.floor((distance / (1000 * 60)) % 60).toString().padStart(2, '0');
            if (fsSeconds) fsSeconds.textContent = Math.floor((distance / 1000) % 60).toString().padStart(2, '0');
        }, 1000);
    }

    const promoTimers = document.querySelectorAll('.promo-timer');
    if (promoTimers.length > 0) {
        const updatePromoTimers = () => {
            const now = Date.now();
            promoTimers.forEach((timer) => {
                const rawEnd = timer.getAttribute('data-end') || '';
                const countDownDate = new Date(rawEnd.replace(' ', 'T')).getTime();
                const distance = countDownDate - now;

                if (Number.isNaN(distance) || distance < 0) {
                    timer.textContent = 'Kedaluwarsa';
                } else {
                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance / (1000 * 60 * 60)) % 24);
                    const minutes = Math.floor((distance / (1000 * 60)) % 60);
                    const seconds = Math.floor((distance / 1000) % 60);
                    timer.textContent = `${days}h ${hours}j ${minutes}m ${seconds}s`;
                }
            });
        };
        updatePromoTimers();
        setInterval(updatePromoTimers, 1000);
    }

    // 5. Tab Switcher untuk Halaman Profil Akun
    window.switchTab = function(tabId) {
        const targetTab = document.getElementById('tab-' + tabId);
        if (!targetTab) return;

        document.querySelectorAll('.sidebar-menu').forEach((menu) => {
            menu.classList.remove('border-purple-700', 'bg-purple-50', 'text-purple-700');
            menu.classList.add('border-transparent', 'text-gray-600');
        });

        const activeMenu = document.getElementById('menu-' + tabId);
        if (activeMenu) {
            activeMenu.classList.remove('border-transparent', 'text-gray-600');
            activeMenu.classList.add('border-purple-700', 'bg-purple-50', 'text-purple-700');
        }

        document.querySelectorAll('.tab-content').forEach((tab) => {
            tab.classList.remove('active');
        });
        targetTab.classList.add('active');

        const url = new URL(window.location.href);
        url.searchParams.set('tab', tabId);
        window.history.pushState({}, '', url);
    };

    const urlTab = new URLSearchParams(window.location.search).get('tab');
    if (urlTab && document.getElementById('tab-' + urlTab)) {
        window.switchTab(urlTab);
    }

    // 6. Salin Kode Voucher
    window.copyCode = function(inputId, buttonElement) {
        const copyText = document.getElementById(inputId);
        if (!copyText) return;

        const onSuccess = () => {
            const spanText = buttonElement.querySelector('.copy-text');
            if (spanText) {
                const orig = spanText.textContent;
                spanText.textContent = 'Tersalin!';
                buttonElement.classList.add('bg-green-50', 'text-green-700', 'border-green-200');
                setTimeout(() => {
                    spanText.textContent = orig;
                    buttonElement.classList.remove('bg-green-50', 'text-green-700', 'border-green-200');
                }, 2000);
            }
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(copyText.value).then(onSuccess).catch(() => {
                copyText.select();
                document.execCommand('copy');
                onSuccess();
            });
        } else {
            copyText.select();
            document.execCommand('copy');
            onSuccess();
        }
    };
});
