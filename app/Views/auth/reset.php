<div class="cs-auth-card-inner">
    <div class="text-center mb-4">
        <div class="cs-brand-icon mx-auto mb-3" style="width:56px;height:56px;font-size:1.4rem;"><i class="fas fa-shield-alt"></i></div>
        <h1 class="cs-auth-title">Reset Password</h1>
        <p class="cs-auth-sub">Choose a new strong password for your account.</p>
    </div>

    <form action="<?= url('reset-password') ?>" method="POST" id="resetForm">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token ?? '') ?>">

        <div class="cs-form-group">
            <label class="cs-label" for="password">New Password</label>
            <div class="cs-input-group" style="position:relative;">
                <i class="fas fa-lock cs-input-icon"></i>
                <input type="password" name="password" id="password" class="cs-input" placeholder="New password (min 8 chars)" required minlength="8">
                <button type="button" class="cs-input-pw-toggle" onclick="this.closest('.cs-input-group').querySelector('input').type = this.closest('.cs-input-group').querySelector('input').type === 'password' ? 'text' : 'password';" aria-label="Toggle">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            <div class="cs-progress mt-2" style="height:4px;"><div class="cs-progress-bar" id="pwBar" style="width:0%;"></div></div>
        </div>

        <div class="cs-form-group mb-4">
            <label class="cs-label" for="confirm_password">Confirm New Password</label>
            <div class="cs-input-group" style="position:relative;">
                <i class="fas fa-lock cs-input-icon"></i>
                <input type="password" name="confirm_password" id="confirm_password" class="cs-input" placeholder="Repeat new password" required>
            </div>
        </div>

        <button type="submit" class="cs-btn-primary w-100 justify-content-center">
            <i class="fas fa-check-circle"></i> Reset Password
        </button>

        <div class="text-center mt-4" style="font-size:0.875rem;color:var(--cs-text-500);">
            <a href="<?= url('login') ?>" class="cs-auth-link">Back to Login</a>
        </div>
    </form>
</div>
<script>
document.getElementById('password')?.addEventListener('input', function() {
    let s = 0;
    if (this.value.length >= 8) s++;
    if (/[A-Z]/.test(this.value)) s++;
    if (/[0-9]/.test(this.value)) s++;
    if (/[^A-Za-z0-9]/.test(this.value)) s++;
    const pcts = ['0%','25%','50%','75%','100%'];
    const colors = ['#ef4444','#ef4444','#f59e0b','#10b981','#6366f1'];
    const bar = document.getElementById('pwBar');
    bar.style.width = pcts[s]; bar.style.background = colors[s];
});
</script>
