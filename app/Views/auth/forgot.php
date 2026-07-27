<div class="cs-auth-card-inner">
    <div class="text-center mb-4">
        <div class="cs-brand-icon mx-auto mb-3" style="width:56px;height:56px;font-size:1.4rem;"><i class="fas fa-key"></i></div>
        <h1 class="cs-auth-title">Forgot Password?</h1>
        <p class="cs-auth-sub">Enter your email and we'll send you a secure reset link.</p>
    </div>

    <form action="<?= url('forgot-password') ?>" method="POST" id="forgotForm">
        <?= csrf_field() ?>

        <div class="cs-form-group mb-4">
            <label class="cs-label" for="email">Email Address</label>
            <div class="cs-input-group">
                <i class="fas fa-envelope cs-input-icon"></i>
                <input type="email" name="email" id="email" class="cs-input" placeholder="your@email.com"
                       required autocomplete="email">
            </div>
        </div>

        <button type="submit" class="cs-btn-primary w-100 justify-content-center">
            <i class="fas fa-paper-plane"></i> Send Reset Link
        </button>

        <div class="text-center mt-4" style="font-size:0.875rem;color:var(--cs-text-500);">
            Remembered your password? <a href="<?= url('login') ?>" class="cs-auth-link">Sign in</a>
        </div>
    </form>
</div>
