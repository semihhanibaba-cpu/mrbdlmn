/* HB Tedarik - Main JavaScript */
'use strict';

document.addEventListener('DOMContentLoaded', function() {

    // ---- Hamburger Menü ----
    const hamburger = document.getElementById('hamburger');
    const navMenu   = document.getElementById('navMenu');

    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function() {
            const isOpen = navMenu.classList.toggle('open');
            hamburger.classList.toggle('open', isOpen);
            hamburger.setAttribute('aria-expanded', isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';
        });

        // Mobilde dropdown toggle
        document.querySelectorAll('.has-dropdown > .nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                if (window.innerWidth < 768) {
                    e.preventDefault();
                    this.closest('.has-dropdown').classList.toggle('expanded');
                }
            });
        });

        // Menü dışına tıklama
        document.addEventListener('click', function(e) {
            if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {
                navMenu.classList.remove('open');
                hamburger.classList.remove('open');
                hamburger.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }
        });
    }

    // ---- Header Scroll ----
    const header = document.getElementById('mainHeader');
    if (header) {
        window.addEventListener('scroll', function() {
            header.classList.toggle('scrolled', window.scrollY > 50);
        }, { passive: true });
    }

    // ---- Yukarı Çık Butonu ----
    const scrollTopBtn = document.getElementById('scrollTop');
    if (scrollTopBtn) {
        window.addEventListener('scroll', function() {
            scrollTopBtn.classList.toggle('visible', window.scrollY > 400);
        }, { passive: true });

        scrollTopBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ---- Scroll Animasyonlar ----
    const animElements = document.querySelectorAll('[data-animate]');
    if (animElements.length) {
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    const delay = entry.target.getAttribute('data-delay') || 0;
                    setTimeout(function() {
                        entry.target.classList.add('animated');
                    }, parseInt(delay));
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        animElements.forEach(el => observer.observe(el));
    }

    // ---- Sayaç Animasyonu ----
    const counters = document.querySelectorAll('.counter-num[data-target]');
    if (counters.length) {
        const counterObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(el => counterObserver.observe(el));
    }

    function animateCounter(el) {
        const target = parseInt(el.getAttribute('data-target'));
        const suffix = el.getAttribute('data-suffix') || '';
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;

        const timer = setInterval(function() {
            current = Math.min(current + step, target);
            el.textContent = Math.floor(current) + suffix;
            if (current >= target) clearInterval(timer);
        }, 16);
    }

    // ---- Form Validasyon ----
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            let valid = true;
            const required = contactForm.querySelectorAll('[required]');

            required.forEach(function(field) {
                field.classList.remove('error');
                if (!field.value.trim()) {
                    field.classList.add('error');
                    valid = false;
                }
            });

            const emailField = contactForm.querySelector('[type="email"]');
            if (emailField && emailField.value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailField.value)) {
                    emailField.classList.add('error');
                    valid = false;
                }
            }

            if (!valid) {
                e.preventDefault();
                showNotification('Lütfen zorunlu alanları doldurun.', 'error');
                contactForm.querySelector('.error')?.focus();
            }
        });
    }

    // ---- Ürün Arama ----
    const searchInput = document.getElementById('productSearch');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                const q = searchInput.value.trim();
                if (q.length >= 2) {
                    window.location.href = (window.hbTedarik && window.hbTedarik.productArchiveUrl ? window.hbTedarik.productArchiveUrl : '/urunler/') + '?s=' + encodeURIComponent(q);
                }
            }, 500);
        });
    }

    // ---- Bildirim Sistemi ----
    function showNotification(message, type) {
        type = type || 'info';
        const notif = document.createElement('div');
        notif.className = 'alert alert-' + type;
        notif.style.cssText = 'position:fixed;top:80px;right:20px;z-index:9999;min-width:300px;max-width:400px;animation:fadeInUp .3s ease;';
        notif.innerHTML = '<i class="fas ' + getIcon(type) + '"></i> ' + message;
        document.body.appendChild(notif);
        setTimeout(function() {
            notif.style.opacity = '0';
            notif.style.transition = 'opacity .3s';
            setTimeout(function() { notif.remove(); }, 300);
        }, 4000);
    }

    function getIcon(type) {
        const icons = { success: 'fa-check-circle', error: 'fa-exclamation-circle', info: 'fa-info-circle', warning: 'fa-exclamation-triangle' };
        return icons[type] || 'fa-info-circle';
    }

    // ---- Admin Sidebar Toggle (Mobil) ----
    const adminToggle = document.getElementById('adminSidebarToggle');
    const adminSidebar = document.querySelector('.admin-sidebar');
    if (adminToggle && adminSidebar) {
        adminToggle.addEventListener('click', function() {
            adminSidebar.classList.toggle('open');
        });
    }

    // ---- Silme Onayı ----
    document.querySelectorAll('[data-confirm]').forEach(function(el) {
        el.addEventListener('click', function(e) {
            if (!confirm(this.getAttribute('data-confirm') || 'Silmek istediğinizden emin misiniz?')) {
                e.preventDefault();
            }
        });
    });

    // ---- Resim Önizleme ----
    document.querySelectorAll('.img-preview-input').forEach(function(input) {
        input.addEventListener('change', function() {
            const preview = document.getElementById(this.dataset.preview);
            if (preview && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) { preview.src = e.target.result; };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    // ---- CSS Error Style ----
    const style = document.createElement('style');
    style.textContent = '.form-control.error { border-color: #ef4444; box-shadow: 0 0 0 3px rgba(239,68,68,.12); }';
    document.head.appendChild(style);
});








