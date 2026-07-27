<?php
/**
 * CyberShield — Certificate Verification View
 */
$cert = $cert ?? null;
$certId = $certId ?? '';
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container px-4 py-5" style="max-width: 720px;">
    <div class="text-center mb-5" data-aos="fade-up">
        <div class="cs-section-badge"><i class="fas fa-shield-check"></i> Security Validation</div>
        <h1 class="cs-section-heading">Certificate Verification</h1>
        <p class="cs-section-sub">Verify the authenticity of a CyberShield certificate</p>
    </div>

    <!-- Search / Verify Form -->
    <div class="cs-card p-4 mb-5" data-aos="fade-up">
        <form method="GET" action="<?= url('verify') ?>" class="d-flex gap-3 align-items-center flex-wrap">
            <div class="flex-fill" style="min-width:260px;">
                <div class="cs-input-group">
                    <i class="fas fa-search cs-input-icon"></i>
                    <input type="search" name="certId" class="cs-input" placeholder="Enter 36-character Certificate UUID..." value="<?= e($certId) ?>" required minlength="36" maxlength="36">
                </div>
            </div>
            <button type="submit" class="cs-btn-primary" style="padding:12px 28px;">
                <i class="fas fa-check-double"></i> Verify
            </button>
        </form>
    </div>

    <!-- Verification Result -->
    <?php if ($certId): ?>
        <div class="cs-card text-center p-5" data-aos="fade-up" data-aos-delay="100" style="background:<?= $cert ? 'rgba(16,185,129,0.06)' : 'rgba(239,68,68,0.06)' ?>;">
            <?php if ($cert && $cert['is_valid']): ?>
                <div style="font-size:4rem;color:var(--cs-success);margin-bottom:20px;">
                    <i class="fas fa-certificate"></i>
                </div>
                <div class="cs-badge-pill cs-badge-success mb-3" style="font-size:0.9rem;padding:6px 18px;">
                    ✓ Authentic Certificate
                </div>
                <h2 style="font-size:1.6rem;font-weight:900;color:#fff;margin-bottom:12px;">Verified Security Analyst</h2>

                <div class="p-3 rounded mb-4" style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.04);max-width:480px;margin:0 auto;text-align:left;">
                    <div class="d-flex justify-content-between mb-2">
                        <span style="color:var(--cs-text-500);font-size:0.8rem;">Recipient:</span>
                        <strong style="color:#fff;font-size:0.85rem;"><?= e($cert['full_name'] ?? $cert['username']) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span style="color:var(--cs-text-500);font-size:0.8rem;">Assessment:</span>
                        <strong style="color:#fff;font-size:0.85rem;"><?= e($cert['quiz_title']) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span style="color:var(--cs-text-500);font-size:0.8rem;">Score:</span>
                        <strong style="color:var(--cs-success);font-size:0.85rem;"><?= round($cert['percentage']) ?>% Passed</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span style="color:var(--cs-text-500);font-size:0.8rem;">Issued At:</span>
                        <strong style="color:#fff;font-size:0.85rem;"><?= date('F j, Y', strtotime($cert['issued_at'])) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span style="color:var(--cs-text-500);font-size:0.8rem;">Certificate ID:</span>
                        <strong style="font-family:var(--font-mono);font-size:0.75rem;color:var(--cs-primary-l);"><?= e($cert['certificate_id']) ?></strong>
                    </div>
                </div>

                <p style="color:var(--cs-text-400);font-size:0.85rem;max-width:500px;margin:0 auto;">
                    This certificate is a verified record of completion issued by the CyberShield security training program.
                </p>
            <?php else: ?>
                <div style="font-size:4rem;color:var(--cs-danger);margin-bottom:20px;">
                    <i class="fas fa-radiation"></i>
                </div>
                <div class="cs-badge-pill cs-badge-danger mb-3" style="font-size:0.9rem;padding:6px 18px;">
                    ⚠️ Verification Failed
                </div>
                <h2 style="font-size:1.4rem;font-weight:800;color:#fff;margin-bottom:12px;">Invalid Certificate ID</h2>
                <p style="color:var(--cs-text-400);font-size:0.9rem;max-width:480px;margin:0 auto 24px;">
                    The certificate ID you entered could not be found in our registry, or it has been revoked/flagged for tampering.
                </p>
                <div style="font-size:0.8rem;color:var(--cs-text-500);">
                    Make sure the ID exactly matches the 36-character UUID on the certificate documentation.
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
