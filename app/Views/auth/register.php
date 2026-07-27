<div class="cs-auth-card-inner">
    <h1 class="cs-auth-title">Create Account</h1>
    <p class="cs-auth-sub">Join CyberShield and start your cybersecurity journey.</p>

    <form action="<?= url('register') ?>" method="POST" id="registerForm" novalidate>
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-12">
                <div class="cs-form-group">
                    <label class="cs-label" for="username">Username</label>
                    <div class="cs-input-group">
                        <i class="fas fa-user cs-input-icon"></i>
                        <input type="text" name="username" id="username" class="cs-input" placeholder="Choose a username"
                               value="<?= e($_POST['username'] ?? '') ?>" required minlength="3" maxlength="50"
                               pattern="[a-zA-Z0-9_]+" autocomplete="username">
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="cs-form-group">
                    <label class="cs-label" for="full_name">Full Name</label>
                    <div class="cs-input-group">
                        <i class="fas fa-id-card cs-input-icon"></i>
                        <input type="text" name="full_name" id="full_name" class="cs-input" placeholder="Your full name"
                               value="<?= e($_POST['full_name'] ?? '') ?>" autocomplete="name">
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="cs-form-group">
                    <label class="cs-label" for="email">Email Address</label>
                    <div class="cs-input-group">
                        <i class="fas fa-envelope cs-input-icon"></i>
                        <input type="email" name="email" id="email" class="cs-input" placeholder="your@email.com"
                               value="<?= e($_POST['email'] ?? '') ?>" required autocomplete="email">
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="cs-form-group">
                    <label class="cs-label" for="password">Password</label>
                    <div class="cs-input-group" style="position:relative;">
                        <i class="fas fa-lock cs-input-icon"></i>
                        <input type="password" name="password" id="password" class="cs-input" placeholder="Min 8 characters"
                               required minlength="8" autocomplete="new-password">
                        <button type="button" class="cs-input-pw-toggle" aria-label="Toggle password visibility" onclick="csTogglePassword('password', this)">
                            <i class="fas fa-eye" id="pwEye"></i>
                        </button>
                    </div>
                    <!-- Password Strength Meter -->
                    <div class="cs-pw-strength mt-2">
                        <div class="cs-progress" style="height:4px;">
                            <div class="cs-progress-bar" id="pwStrengthBar" style="width:0%;"></div>
                        </div>
                        <span class="text-xs" id="pwStrengthLabel" style="color:var(--cs-text-500);">Enter a password</span>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="cs-form-group mb-4">
                    <label class="cs-label" for="confirm_password">Confirm Password</label>
                    <div class="cs-input-group" style="position:relative;">
                        <i class="fas fa-lock cs-input-icon"></i>
                        <input type="password" name="confirm_password" id="confirm_password" class="cs-input" placeholder="Repeat password"
                               required autocomplete="new-password">
                        <button type="button" class="cs-input-pw-toggle" aria-label="Toggle confirm password visibility" onclick="csTogglePassword('confirm_password', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div id="pwMatchMsg" class="text-xs mt-1"></div>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-start gap-2 mb-4">
            <input type="checkbox" id="agree" class="mt-1" required style="width:16px;height:16px;accent-color:var(--cs-primary);flex-shrink:0;">
            <label for="agree" style="font-size:0.82rem;color:var(--cs-text-500);">
                I agree to CyberShield's <a href="#" class="cs-auth-link">Terms of Service</a> and <a href="#" class="cs-auth-link">Privacy Policy</a>
            </label>
        </div>

        <button type="submit" class="cs-btn-primary w-100 justify-content-center" id="registerBtn">
            <i class="fas fa-user-plus"></i> Create Account
        </button>

        <div class="text-center mt-4" style="font-size:0.875rem;color:var(--cs-text-500);">
            Already have an account? <a href="<?= url('login') ?>" class="cs-auth-link">Sign in</a>
        </div>
    </form>
</div>

<script>
function csTogglePassword(inputId, btn) {
    const inp = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        inp.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

// Password strength
document.getElementById('password')?.addEventListener('input', function() {
    const val  = this.value;
    const bar  = document.getElementById('pwStrengthBar');
    const lbl  = document.getElementById('pwStrengthLabel');
    let score  = 0;
    if (val.length >= 8)  score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { label: 'Too weak',   color: '#ef4444', pct: '25%' },
        { label: 'Weak',       color: '#f59e0b', pct: '50%' },
        { label: 'Good',       color: '#10b981', pct: '75%' },
        { label: 'Strong',     color: '#6366f1', pct: '100%' },
    ];
    const lvl = levels[Math.max(0, score - 1)] ?? levels[0];
    if (val.length === 0) { bar.style.width = '0%'; lbl.textContent = 'Enter a password'; lbl.style.color = 'var(--cs-text-500)'; return; }
    bar.style.width = lvl.pct;
    bar.style.background = lvl.color;
    lbl.textContent = lvl.label;
    lbl.style.color = lvl.color;
});

// Password match check
document.getElementById('confirm_password')?.addEventListener('input', function() {
    const pw  = document.getElementById('password').value;
    const msg = document.getElementById('pwMatchMsg');
    if (!this.value) { msg.textContent = ''; return; }
    if (this.value === pw) {
        msg.innerHTML = '<span style="color:#6ee7b7"><i class="fas fa-check-circle me-1"></i>Passwords match</span>';
    } else {
        msg.innerHTML = '<span style="color:#fca5a5"><i class="fas fa-times-circle me-1"></i>Passwords do not match</span>';
    }
});
</script>
