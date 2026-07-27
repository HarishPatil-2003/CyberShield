<?php
/**
 * CyberShield — Certificate View (Print-Ready)
 */
$cert = $cert ?? [];
$certId = $cert['certificate_id'] ?? '';
$verifyUrl = url('verify/' . $certId);
?>
<style>
@media print {
    .no-print { display: none !important; }
    .cs-navbar, .cs-footer { display: none !important; }
    body { background: #fff !important; color: #000 !important; }
}

.cs-certificate-wrapper {
    max-width: 900px;
    margin: 40px auto;
    padding: 20px;
}

.cs-certificate {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
    border: 3px solid;
    border-image: linear-gradient(135deg, #6366f1, #8b5cf6, #06b6d4, #6366f1) 1;
    border-radius: 20px;
    padding: 60px;
    text-align: center;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.6);
}

.cs-certificate::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse at 20% 20%, rgba(99,102,241,0.08) 0%, transparent 50%),
        radial-gradient(ellipse at 80% 80%, rgba(139,92,246,0.06) 0%, transparent 50%);
    pointer-events: none;
}

.cs-cert-watermark {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20rem;
    color: rgba(255,255,255,0.015);
    font-weight: 900;
    pointer-events: none;
    overflow: hidden;
    line-height: 1;
}

.cs-cert-logo { font-size: 3rem; margin-bottom: 12px; }
.cs-cert-platform { font-size: 0.8rem; font-weight: 700; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 0.2em; margin-bottom: 32px; }

.cs-cert-headline {
    font-size: 0.9rem;
    font-weight: 600;
    color: rgba(255,255,255,0.4);
    text-transform: uppercase;
    letter-spacing: 0.15em;
    margin-bottom: 16px;
}

.cs-cert-name {
    font-size: 2.8rem;
    font-weight: 900;
    background: linear-gradient(135deg, #fff 0%, #c4b5fd 50%, #67e8f9 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: -0.02em;
    margin-bottom: 24px;
    line-height: 1.1;
}

.cs-cert-body {
    font-size: 1rem;
    color: rgba(255,255,255,0.6);
    line-height: 1.8;
    max-width: 600px;
    margin: 0 auto 32px;
}

.cs-cert-quiz {
    display: inline-block;
    background: rgba(99,102,241,0.15);
    border: 1px solid rgba(99,102,241,0.3);
    border-radius: 12px;
    padding: 16px 32px;
    margin: 16px 0 28px;
}

.cs-cert-quiz-title { font-size: 1.3rem; font-weight: 800; color: #fff; margin-bottom: 4px; }
.cs-cert-quiz-score { font-size: 0.85rem; color: rgba(255,255,255,0.5); }

.cs-cert-score {
    font-size: 3rem;
    font-weight: 900;
    color: #6ee7b7;
    display: inline-block;
    padding: 8px 32px;
    background: rgba(16,185,129,0.1);
    border: 1px solid rgba(16,185,129,0.2);
    border-radius: 50px;
    margin-bottom: 32px;
}

.cs-cert-meta {
    display: flex;
    justify-content: center;
    gap: 40px;
    padding-top: 28px;
    border-top: 1px solid rgba(255,255,255,0.08);
    margin-top: 28px;
}

.cs-cert-meta-item { text-align: center; }
.cs-cert-meta-value { font-size: 0.9rem; font-weight: 700; color: rgba(255,255,255,0.8); margin-bottom: 4px; }
.cs-cert-meta-label { font-size: 0.72rem; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 0.08em; }

.cs-cert-id {
    margin-top: 24px;
    font-size: 0.7rem;
    font-family: 'JetBrains Mono', monospace;
    color: rgba(255,255,255,0.25);
    letter-spacing: 0.05em;
}
</style>

<div class="container-fluid px-4 py-5">
    <!-- Actions (no-print) -->
    <div class="d-flex justify-content-center gap-3 mb-4 no-print" role="toolbar" aria-label="Certificate actions">
        <button onclick="CS.printCertificate()" class="cs-btn-primary">
            <i class="fas fa-print"></i> Print Certificate
        </button>
        <a href="<?= url('certificate/' . $certId . '/download') ?>" class="cs-btn-outline">
            <i class="fas fa-download"></i> Download
        </a>
        <a href="<?= url('profile') ?>" class="cs-btn-outline">
            <i class="fas fa-user"></i> My Profile
        </a>
    </div>

    <!-- Certificate Card -->
    <div class="cs-certificate-wrapper">
        <div class="cs-certificate" id="certificate" role="document" aria-label="Certificate of Completion">
            <!-- Watermark -->
            <div class="cs-cert-watermark" aria-hidden="true">🛡️</div>

            <!-- Header -->
            <div class="cs-cert-logo"><i class="fas fa-shield-halved" style="background:linear-gradient(135deg,#6366f1,#8b5cf6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;"></i></div>
            <div class="cs-cert-platform">CyberShield · AI Security Platform</div>

            <!-- Body -->
            <div class="cs-cert-headline">This is to certify that</div>
            <div class="cs-cert-name"><?= e($cert['full_name'] ?? $cert['username'] ?? 'Student') ?></div>
            <div class="cs-cert-body">
                has successfully completed the cybersecurity assessment and demonstrated proficiency in
            </div>

            <div class="cs-cert-quiz">
                <div class="cs-cert-quiz-title"><?= e($cert['quiz_title'] ?? 'Cybersecurity Assessment') ?></div>
                <div class="cs-cert-quiz-score"><?= e($cert['category_name'] ?? '') ?> · <?= ucfirst($cert['difficulty'] ?? 'beginner') ?></div>
            </div>

            <div>
                <div class="cs-cert-score"><?= round($cert['percentage'] ?? 0) ?>%</div>
            </div>

            <!-- Meta -->
            <div class="cs-cert-meta">
                <div class="cs-cert-meta-item">
                    <div class="cs-cert-meta-value"><?= date('F j, Y', strtotime($cert['issued_at'] ?? 'now')) ?></div>
                    <div class="cs-cert-meta-label">Date Issued</div>
                </div>
                <div class="cs-cert-meta-item">
                    <div class="cs-cert-meta-value"><?= strtoupper(substr($certId, 0, 12)) ?></div>
                    <div class="cs-cert-meta-label">Certificate ID</div>
                </div>
                <div class="cs-cert-meta-item">
                    <div class="cs-cert-meta-value"><?= setting('site_name', 'CyberShield') ?></div>
                    <div class="cs-cert-meta-label">Issued By</div>
                </div>
            </div>

            <!-- Certificate ID -->
            <div class="cs-cert-id">
                Verify at: <?= APP_URL ?>/verify/<?= e($certId) ?>
                <br>Certificate ID: <?= e($certId) ?>
            </div>
        </div>
    </div>

    <!-- Verify Section -->
    <div class="text-center mt-4 no-print">
        <div class="cs-badge-pill cs-badge-success mb-2"><i class="fas fa-check-circle me-1"></i> Verified Certificate</div>
        <p style="color:var(--cs-text-500);font-size:0.85rem;">
            Anyone can verify the authenticity of this certificate at:<br>
            <a href="<?= $verifyUrl ?>" style="color:var(--cs-primary-l);"><?= $verifyUrl ?></a>
        </p>
    </div>
</div>
