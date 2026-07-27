<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 — CyberShield</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --cs-bg-900: #020817;
            --cs-warning: #f59e0b;
            --cs-text-100: #f1f5f9;
            --cs-text-400: #94a3b8;
            --cs-glass-bg: rgba(30, 41, 59, 0.7);
            --cs-glass-border: rgba(245, 158, 11, 0.15);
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
            color: var(--cs-warning);
            margin-bottom: 24px;
            animation: spin 10s linear infinite;
        }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        h1 {
            font-size: 4.5rem;
            font-weight: 900;
            margin: 0 0 10px;
            line-height: 1;
            background: linear-gradient(135deg, #f59e0b, #d97706, #ef4444);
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
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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
            box-shadow: 0 4px 20px rgba(245,158,11,0.35);
            transition: all 0.2s ease;
        }
        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(245,158,11,0.5);
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon"><i class="fas fa-radiation"></i></div>
        <h1>500</h1>
        <h2>System Failure</h2>
        <p>A critical internal error has occurred in our database links or server connections. Our cybersecurity team has been notified.</p>
        <a href="<?= APP_URL ?>" class="btn-home"><i class="fas fa-redo"></i> Try Reconnecting</a>
    </div>
</body>
</html>
