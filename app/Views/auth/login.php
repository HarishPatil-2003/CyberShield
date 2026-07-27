<div class="cs-auth-card-inner">
    <h1 class="cs-auth-title">Welcome Back</h1>
    <p class="cs-auth-sub">Sign in to continue your cybersecurity journey.</p>

    <form action="<?= url('login') ?>" method="POST" id="loginForm" novalidate>
        <?= csrf_field() ?>

        <div class="cs-form-group">
            <label class="cs-label" for="email">Email or Username</label>
            <div class="cs-input-group">
                <i class="fas fa-user cs-input-icon"></i>
                <input type="text" name="email" id="email" class="cs-input" placeholder="Enter your email or username"
                       value="<?= e($_POST['email'] ?? '') ?>" required autocomplete="username">
            </div>
        </div>

        <div class="cs-form-group">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="cs-label mb-0" for="password">Password</label>
                <a href="<?= url('forgot-password') ?>" class="cs-auth-link" style="font-size:0.78rem;">Forgot password?</a>
            </div>
            <div class="cs-input-group" style="position:relative;">
                <i class="fas fa-lock cs-input-icon"></i>
                <input type="password" name="password" id="password" class="cs-input" placeholder="Your password"
                       required autocomplete="current-password">
                <button type="button" class="cs-input-pw-toggle" aria-label="Toggle password" onclick="this.closest('.cs-input-group').querySelector('input').type = this.closest('.cs-input-group').querySelector('input').type === 'password' ? 'text' : 'password'; this.querySelector('i').classList.toggle('fa-eye'); this.querySelector('i').classList.toggle('fa-eye-slash');">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 mb-4">
            <input type="checkbox" name="remember" id="remember" value="1" style="width:16px;height:16px;accent-color:var(--cs-primary);">
            <label for="remember" style="font-size:0.85rem;color:var(--cs-text-400);cursor:pointer;">Keep me signed in for 30 days</label>
        </div>

        <button type="submit" class="cs-btn-primary w-100 justify-content-center" id="loginBtn">
            <i class="fas fa-sign-in-alt"></i> Sign In
        </button>

        <div class="text-center mt-4" style="font-size:0.875rem;color:var(--cs-text-500);">
            Don't have an account? <a href="<?= url('register') ?>" class="cs-auth-link">Create one free</a>
        </div>

        <div class="text-center mt-3" style="font-size:0.8rem;color:var(--cs-text-500);">
            <a href="<?= url('verify') ?>" class="cs-auth-link" style="opacity:0.7;">
                <i class="fas fa-certificate me-1"></i> Verify a Certificate
            </a>
        </div>
    </form>
</div>
