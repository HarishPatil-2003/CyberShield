/**
 * CyberShield — Main Application JavaScript
 * Handles: AOS init, navbar scroll, notifications, search, toasts,
 *          back-to-top, AJAX forms, quiz timer sync, admin utilities
 */

'use strict';

// ─── Global Helpers ───────────────────────────────────────────────────────────

const CS = window.CS || {};

/**
 * Make a fetch request with CSRF token pre-filled.
 */
CS.fetch = async function(url, method = 'GET', data = null) {
    const opts = {
        method,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
    };
    if (data) {
        if (data instanceof FormData) {
            opts.body = data;
        } else {
            opts.headers['Content-Type'] = 'application/x-www-form-urlencoded';
            const params = new URLSearchParams({ _csrf: CS.csrfToken, ...data });
            opts.body = params.toString();
        }
    }
    const resp = await fetch(url, opts);
    return resp.json().catch(() => ({ success: false }));
};

/**
 * Show a toast notification.
 */
CS.toast = function(message, type = 'info', title = '', duration = 4000) {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const icons = { success: 'fa-check-circle', error: 'fa-times-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
    const titles = { success: 'Success', error: 'Error', warning: 'Warning', info: 'Info' };

    const toast = document.createElement('div');
    toast.className = `cs-toast cs-toast-${type}`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="cs-toast-icon"><i class="fas ${icons[type] || icons.info}"></i></div>
        <div class="cs-toast-body">
            <div class="cs-toast-title">${title || titles[type]}</div>
            <div class="cs-toast-msg">${message}</div>
        </div>
        <button class="cs-toast-close" aria-label="Close"><i class="fas fa-times"></i></button>
    `;

    toast.querySelector('.cs-toast-close').addEventListener('click', () => CS.dismissToast(toast));
    container.appendChild(toast);

    if (duration > 0) setTimeout(() => CS.dismissToast(toast), duration);
    return toast;
};

CS.dismissToast = function(toast) {
    if (!toast || !toast.parentNode) return;
    toast.classList.add('exiting');
    setTimeout(() => toast.remove(), 300);
};

// ─── AOS Animations ───────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    if (typeof AOS !== 'undefined') {
        AOS.init({ duration: 600, once: true, easing: 'ease-out-cubic', offset: 50 });
    }
});

// ─── Navbar Scroll Effect ─────────────────────────────────────────────────────
(function() {
    const nav = document.getElementById('mainNav');
    if (!nav) return;
    window.addEventListener('scroll', () => {
        nav.classList.toggle('scrolled', window.scrollY > 40);
    }, { passive: true });
})();

// ─── Back-to-Top ──────────────────────────────────────────────────────────────
(function() {
    const btn = document.getElementById('backToTop');
    if (!btn) return;
    window.addEventListener('scroll', () => btn.classList.toggle('show', window.scrollY > 500), { passive: true });
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
})();

// ─── Notification Panel ───────────────────────────────────────────────────────
(function() {
    const bell      = document.getElementById('notifBell');
    const panel     = document.getElementById('notifPanel');
    const list      = document.getElementById('notifList');
    const markAllBtn= document.getElementById('markAllRead');
    if (!bell || !panel) return;

    let loaded = false;

    bell.addEventListener('click', function(e) {
        e.stopPropagation();
        const show = panel.classList.toggle('show');
        if (show && !loaded) {
            loadNotifications();
            loaded = true;
        }
    });

    document.addEventListener('click', function(e) {
        if (!panel.contains(e.target) && e.target !== bell) {
            panel.classList.remove('show');
        }
    });

    markAllBtn?.addEventListener('click', async function() {
        await CS.fetch(CS.url + '/notifications/mark-all-read', 'POST', { _csrf: CS.csrfToken });
        document.querySelectorAll('.cs-notif-badge').forEach(b => b.remove());
        document.querySelectorAll('.cs-notif-item.unread').forEach(i => i.classList.remove('unread'));
        this.textContent = '✓ All read';
    });

    async function loadNotifications() {
        if (!list) return;
        try {
            const data = await CS.fetch(CS.url + '/api/notifications');
            if (!data.data || data.data.length === 0) {
                list.innerHTML = '<div class="cs-notif-loading" style="color:var(--cs-text-500);">No notifications yet.</div>';
                return;
            }
            list.innerHTML = data.data.map(n => `
                <div class="cs-notif-item ${n.is_read ? '' : 'unread'}" data-id="${n.id}" data-url="${n.action_url || '#'}">
                    <div class="cs-notif-icon" style="background:rgba(99,102,241,0.12);color:var(--cs-primary-l);">
                        <i class="fas ${n.icon || 'fa-bell'}"></i>
                    </div>
                    <div class="cs-notif-body">
                        <div class="cs-notif-title">${n.title}</div>
                        <div class="cs-notif-msg">${n.message}</div>
                        <div class="cs-notif-time">${n.created_at}</div>
                    </div>
                </div>
            `).join('');

            list.querySelectorAll('.cs-notif-item').forEach(item => {
                item.addEventListener('click', function() {
                    const url = this.dataset.url;
                    CS.fetch(CS.url + '/notifications/mark-read', 'POST', { notification_id: this.dataset.id });
                    if (url && url !== '#') window.location.href = url;
                });
            });
        } catch(e) {
            list.innerHTML = '<div class="cs-notif-loading">Failed to load notifications.</div>';
        }
    }
})();

// ─── Global Search ────────────────────────────────────────────────────────────
(function() {
    const input   = document.getElementById('globalSearch');
    const results = document.getElementById('searchResults');
    if (!input || !results) return;

    let debounceTimer;
    input.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const q = this.value.trim();
        if (q.length < 2) { results.classList.remove('show'); return; }

        debounceTimer = setTimeout(async () => {
            try {
                const data = await CS.fetch(CS.url + '/learn/search?q=' + encodeURIComponent(q));
                if (!data.results || data.results.length === 0) {
                    results.innerHTML = '<div class="cs-search-result-item" style="color:var(--cs-text-500);">No results found.</div>';
                } else {
                    results.innerHTML = data.results.slice(0, 8).map(r => `
                        <a href="${CS.url}/learn/${r.id}" class="cs-search-result-item" style="text-decoration:none;">
                            <i class="fas fa-lightbulb" style="color:var(--cs-primary-l);"></i>
                            <span style="color:var(--cs-text-200);">${r.title}</span>
                        </a>
                    `).join('');
                }
                results.classList.add('show');
            } catch(e) {}
        }, 300);
    });

    input.addEventListener('focus', () => { if (input.value.length >= 2) results.classList.add('show'); });
    document.addEventListener('click', e => { if (!input.contains(e.target) && !results.contains(e.target)) results.classList.remove('show'); });
    input.addEventListener('keydown', e => { if (e.key === 'Escape') results.classList.remove('show'); });
})();

// ─── Newsletter Form ──────────────────────────────────────────────────────────
(function() {
    document.querySelectorAll('.cs-newsletter-form').forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            const fd = new FormData(this);
            try {
                const data = await CS.fetch(CS.url + '/newsletter', 'POST', fd);
                CS.toast(data.message, data.success ? 'success' : 'error');
                if (data.success) this.reset();
            } catch(err) {
                CS.toast('Failed to subscribe. Try again.', 'error');
            }
        });
    });
})();

// ─── Auto Dismiss Flashes ─────────────────────────────────────────────────────
(function() {
    document.querySelectorAll('.cs-flash').forEach(flash => {
        setTimeout(() => {
            flash.style.transition = 'all 0.4s ease';
            flash.style.opacity = '0';
            flash.style.transform = 'translateY(-10px)';
            setTimeout(() => flash.remove(), 400);
        }, 6000);
    });
})();

// ─── Quiz Timer (only on quiz-take page) ─────────────────────────────────────
CS.QuizTimer = (function() {
    let remaining = 0;
    let interval  = null;
    let onExpire  = null;

    return {
        init(seconds, expireCallback) {
            remaining = seconds;
            onExpire  = expireCallback;
            this.update();
            interval  = setInterval(() => {
                remaining--;
                this.update();
                if (remaining <= 0) {
                    clearInterval(interval);
                    if (onExpire) onExpire();
                }
            }, 1000);
        },
        update() {
            const el = document.getElementById('quizTimer');
            if (!el) return;
            const m  = Math.floor(remaining / 60).toString().padStart(2, '0');
            const s  = (remaining % 60).toString().padStart(2, '0');
            el.textContent = `${m}:${s}`;
            // Warning classes
            el.classList.toggle('cs-timer-warning', remaining < 120 && remaining > 30);
            el.classList.toggle('cs-timer-danger',  remaining <= 30);
        },
        stop() { clearInterval(interval); }
    };
})();

// ─── Confirm Delete Dialogs ───────────────────────────────────────────────────
document.addEventListener('click', function(e) {
    const btn = e.target.closest('[data-confirm]');
    if (!btn) return;
    if (!confirm(btn.dataset.confirm || 'Are you sure?')) {
        e.preventDefault();
        e.stopPropagation();
    }
});

// ─── Sidebar Toggle (Admin) ───────────────────────────────────────────────────
(function() {
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar   = document.getElementById('adminSidebar');
    if (!toggleBtn || !sidebar) return;
    toggleBtn.addEventListener('click', () => sidebar.classList.toggle('collapsed'));
})();

// ─── Admin: AJAX Delete with confirmation ─────────────────────────────────────
CS.adminDelete = async function(url, rowSelector) {
    if (!confirm('Are you sure you want to delete this? This action cannot be undone.')) return;
    const data = await CS.fetch(url, 'POST', { _csrf: CS.csrfToken });
    if (data.success) {
        const row = document.querySelector(rowSelector);
        if (row) { row.style.opacity = '0'; setTimeout(() => row.remove(), 300); }
        CS.toast('Deleted successfully.', 'success');
    } else {
        CS.toast(data.message || 'Delete failed.', 'error');
    }
};

// ─── Admin: Toggle Status ─────────────────────────────────────────────────────
CS.adminToggle = async function(url, toggleEl) {
    const data = await CS.fetch(url, 'POST', { _csrf: CS.csrfToken });
    if (data.success) {
        const isActive = data.is_active === 1 || data.is_active === true;
        if (toggleEl) {
            toggleEl.textContent = isActive ? 'Active' : 'Inactive';
            toggleEl.className = 'cs-badge-pill ' + (isActive ? 'cs-badge-success' : 'cs-badge-danger');
        }
    }
};

// ─── Bookmark Toggle ──────────────────────────────────────────────────────────
document.querySelectorAll('[data-bookmark]').forEach(btn => {
    btn.addEventListener('click', async function() {
        const data = await CS.fetch(CS.url + '/learn/bookmark', 'POST', {
            content_type: this.dataset.contentType || 'tip',
            content_id:   this.dataset.bookmark,
        });
        if (data.success) {
            const icon = this.querySelector('i');
            if (data.bookmarked) {
                icon?.classList.replace('fa-bookmark', 'fa-bookmark');
                this.classList.add('bookmarked');
                CS.toast('Bookmarked!', 'success');
            } else {
                this.classList.remove('bookmarked');
                CS.toast('Bookmark removed.', 'info');
            }
        }
    });
});

// ─── Like Button ──────────────────────────────────────────────────────────────
document.querySelectorAll('[data-like]').forEach(btn => {
    btn.addEventListener('click', async function() {
        const data = await CS.fetch(CS.url + '/learn/like', 'POST', { tip_id: this.dataset.like });
        if (data.success) {
            const counter = this.querySelector('.like-count');
            if (counter) counter.textContent = data.likes;
            this.classList.toggle('liked', data.liked);
        }
    });
});

// ─── Quiz Answer Saving ───────────────────────────────────────────────────────
CS.saveAnswer = async function(attemptId, questionId, optionIds) {
    return CS.fetch(CS.url + '/quiz/save-answer', 'POST', {
        attempt_id:  attemptId,
        question_id: questionId,
        option_ids:  optionIds.join(','),
    });
};

// ─── Print Certificate ────────────────────────────────────────────────────────
CS.printCertificate = function() { window.print(); };
