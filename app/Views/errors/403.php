<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — CyberShield</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --cs-bg-900: #020817;
            --cs-danger: #ef4444;
            --cs-text-100: #f1f5f9;
            --cs-text-400: #94a3b8;
            --cs-glass-bg: rgba(30, 41, 59, 0.7);
            --cs-glass-border: rgba(239, 68, 68, 0.15);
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
            color: var(--cs-danger);
            margin-bottom: 24px;
            animation: shake 0.5s ease-in-out infinite alternate;
        }
        @keyframes shake { from { transform: rotate(-3deg); } to { transform: rotate(3deg); } }
        h1 {
            font-size: 4.5rem;
            font-weight: 900;
            margin: 0 0 10px;
            line-height: 1;
            background: linear-gradient(135deg, #ef4444, #dc2626, #f59e0b);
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
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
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
            box-shadow: 0 4px 20px rgba(239,68,68,0.35);
            transition: all 0.2s ease;
        }
        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(239,68,68,0.5);
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon"><i class="fas fa-hand-shield"></i></div>
        <h1>403</h1>
        <h2>Access Denied</h2>
        <p>Your current security clearance level does not permit entry to this sector. Unauthorized access attempts are monitored and logged.</p>
        <a href="<?= APP_URL ?>" class="btn-home"><i class="fas fa-home"></i> Back to Dashboard</a>
    </div>
</body>
</html>
