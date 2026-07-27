<?php
/**
 * CyberShield — Notifications Listing View
 */
$notifications = $notifications ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container px-4 py-5" style="max-width: 800px;">
    <div class="d-flex align-items-center justify-content-between mb-5" data-aos="fade-up">
        <div>
            <div class="cs-section-badge"><i class="fas fa-bell"></i> History</div>
            <h1 class="cs-section-heading mb-0">Notifications</h1>
        </div>
        <?php if (!empty($notifications)): ?>
        <button id="markAllReadPage" class="cs-btn-outline-sm"><i class="fas fa-check-double me-1"></i> Mark All as Read</button>
        <?php endif; ?>
    </div>

    <!-- Notification List -->
    <div class="cs-card p-0 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
        <?php if (empty($notifications)): ?>
        <div class="text-center py-5" style="color:var(--cs-text-500);">
            <i class="fas fa-bell-slash" style="font-size:2.5rem;margin-bottom:16px;display:block;opacity:0.3;"></i>
            You have no notifications yet.
        </div>
        <?php else: ?>
        <div class="d-flex flex-column" id="pageNotifList">
            <?php foreach ($notifications as $n): ?>
            <div class="p-4 border-bottom d-flex gap-3 align-items-start cs-notif-row <?= $n['is_read'] ? '' : 'unread' ?>" data-id="<?= $n['id'] ?>" data-url="<?= $n['action_url'] ?: '#' ?>" style="border-color:rgba(255,255,255,0.05)!important;cursor:pointer;transition:var(--cs-transition);background:<?= $n['is_read'] ? 'transparent' : 'rgba(99,102,241,0.03)' ?>;" onmouseover="this.style.background='rgba(99,102,241,0.06)'" onmouseout="this.style.background='<?= $n['is_read'] ? 'transparent' : 'rgba(99,102,241,0.03)' ?>'">
                <div class="cs-notif-icon flex-shrink-0" style="background:rgba(99,102,241,0.12);color:var(--cs-primary-l);width:40px;height:40px;border-radius:50%;display:grid;place-items:center;">
                    <i class="fas <?= e($n['icon'] ?: 'fa-bell') ?>"></i>
                </div>
                <div class="flex-fill">
                    <div style="font-weight:700;color:var(--cs-text-100);font-size:0.9rem;margin-bottom:4px;"><?= e($n['title']) ?></div>
                    <div style="font-size:0.82rem;color:var(--cs-text-400);line-height:1.5;"><?= e($n['message']) ?></div>
                    <div style="font-size:0.72rem;color:var(--cs-text-500);margin-top:6px;"><i class="fas fa-clock me-1"></i><?= time_ago($n['created_at']) ?></div>
                </div>
                <?php if (!$n['is_read']): ?>
                <div class="cs-notif-dot" style="width:8px;height:8px;background:var(--cs-primary);border-radius:50%;margin-top:8px;"></div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('.cs-notif-row');
    rows.forEach(row => {
        row.addEventListener('click', async function() {
            const id = this.dataset.id;
            const url = this.dataset.url;
            await CS.fetch(CS.url + '/notifications/mark-read', 'POST', { notification_id: id });
            if (url && url !== '#') {
                window.location.href = url;
            } else {
                this.style.background = 'transparent';
                this.classList.remove('unread');
                const dot = this.querySelector('.cs-notif-dot');
                if (dot) dot.remove();
            }
        });
    });

    document.getElementById('markAllReadPage')?.addEventListener('click', async function() {
        await CS.fetch(CS.url + '/notifications/mark-all-read', 'POST', { _csrf: CS.csrfToken });
        rows.forEach(row => {
            row.style.background = 'transparent';
            row.classList.remove('unread');
            const dot = row.querySelector('.cs-notif-dot');
            if (dot) dot.remove();
        });
        CS.toast('All notifications marked as read.', 'success');
        this.remove();
    });
});
</script>
