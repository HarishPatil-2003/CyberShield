<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — CyberShield</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --cs-bg-900: #020817;
            --cs-primary: #6366f1;
            --cs-primary-h: #4f46e5;
            --cs-text-100: #f1f5f9;
            --cs-text-400: #94a3b8;
            --cs-glass-bg: rgba(30, 41, 59, 0.7);
            --cs-glass-border: rgba(99, 102, 241, 0.15);
            --cs-glass-blur: blur(20px);
        }
        body {
            background: var(--cs-bg-900);
            color: var(--cs-text-100);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        .error-card {
            background: var(--cs-glass-bg);
            backdrop-filter: var(--cs-glass-blur);
            border: 1px solid var(--cs-glass-border);
            border-radius: 20px;
            padding: 48px;
            max-width: 480px;
            width: 100%;
            text-align: center;
            box-shadow: 0 16px 48px rgba(0,0,0,0.6);
        }
        .error-icon {
            font-size: 4rem;
            color: var(--cs-primary);
            margin-bottom: 24px;
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        h1 {
            font-size: 4.5rem;
            font-weight: 900;
            margin: 0 0 10px;
            line-height: 1;
            background: linear-gradient(135deg, #6366f1, #8b5cf6, #06b6d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        h2 {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0 0 16px;
        }
        p {
            color: var(--cs-text-400);
            font-size: 0.9rem;
            line-height: 1.6;
            margin: 0 0 32px;
        }
        .btn-home {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #06b6d4 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 12px 28px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 20px rgba(99,102,241,0.35);
            transition: all 0.2s ease;
        }
        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(99,102,241,0.5);
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon"><i class="fas fa-ghost"></i></div>
        <h1>404</h1>
        <h2>Intrusion Warning: Page Not Found</h2>
        <p>The system was unable to locate the requested resource. Either the link is broken, or this sector has been quarantined.</p>
        <a href="<?= APP_URL ?>" class="btn-home"><i class="fas fa-shield-alt"></i> Return to Safety</a>
    </div>
</body>
</html>
