<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate Verification — <?= e($cert['certificate_id']) ?></title>
    <style>
        body {
            background: #fff;
            color: #000;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 40px;
            text-align: center;
        }
        .cert-container {
            border: 10px solid #1e293b;
            padding: 60px;
            max-width: 800px;
            margin: 0 auto;
            position: relative;
        }
        .cert-title {
            font-size: 32px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 30px;
            color: #4f46e5;
        }
        .cert-sub {
            font-size: 16px;
            color: #64748b;
            margin-bottom: 20px;
        }
        .cert-name {
            font-size: 40px;
            font-weight: 900;
            margin-bottom: 20px;
            text-decoration: underline;
        }
        .cert-desc {
            font-size: 18px;
            color: #334155;
            line-height: 1.6;
            margin-bottom: 40px;
        }
        .cert-quiz {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .cert-score {
            font-size: 20px;
            color: #10b981;
            font-weight: 700;
            margin-bottom: 40px;
        }
        .cert-meta {
            margin-top: 40px;
            border-top: 2px solid #e2e8f0;
            padding-top: 20px;
            display: flex;
            justify-content: space-around;
        }
        .meta-item {
            text-align: center;
        }
        .meta-value {
            font-weight: 700;
            font-size: 16px;
        }
        .meta-label {
            font-size: 12px;
            color: #94a3b8;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <div class="cert-container">
        <div class="cert-title">Certificate of Achievement</div>
        <div class="cert-sub">This is to certify that</div>
        <div class="cert-name"><?= e($cert['full_name'] ?? $cert['username']) ?></div>
        <div class="cert-desc">has successfully completed the assessment and demonstrated proficiency in</div>
        <div class="cert-quiz"><?= e($cert['quiz_title']) ?></div>
        <div class="cert-score">Score: <?= round($cert['percentage']) ?>%</div>
        
        <div class="cert-meta">
            <div class="meta-item">
                <div class="meta-value"><?= date('F j, Y', strtotime($cert['issued_at'])) ?></div>
                <div class="meta-label">Date Issued</div>
            </div>
            <div class="meta-item">
                <div class="meta-value"><?= strtoupper(substr($cert['certificate_id'], 0, 12)) ?></div>
                <div class="meta-label">Certificate ID</div>
            </div>
            <div class="meta-item">
                <div class="meta-value">CyberShield</div>
                <div class="meta-label">Authority</div>
            </div>
        </div>
    </div>
</body>
</html>
