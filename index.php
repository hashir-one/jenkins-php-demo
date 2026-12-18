.<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CI/CD Demo — v1.0</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #0f172a, #1e3a8a); color: #f8fafc; padding: 20px;
        }
        .card {
            background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 16px;
            padding: 36px; max-width: 520px; width: 100%; box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }
        .badge {
            display: inline-block; background: #3b82f6; color: #fff;
            padding: 6px 14px; border-radius: 999px; font-size: 0.85rem; font-weight: 600; margin-bottom: 16px;
        }
        h1 { font-size: 1.9rem; margin-bottom: 10px; }
        p { color: #cbd5e1; line-height: 1.6; margin-bottom: 24px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .stat {
            background: rgba(15, 23, 42, 0.6); padding: 14px; border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .stat span { display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase; }
        .stat strong { font-size: 0.95rem; color: #e2e8f0; margin-top: 4px; display: block; }
    </style>
</head>
<body>
    <div class="card">
        <div class="badge">VERSION 2.0 — INITIAL RELEASE</div>
        <h1>Jenkins CI/CD PHP App</h1>
        <p>Deployed automatically from GitHub to AWS EC2 using Jenkins.</p>
        <div class="grid">
            <div class="stat"><span>Server Hostname</span><strong><?php echo gethostname(); ?></strong></div>
            <div class="stat"><span>PHP Version</span><strong><?php echo phpversion(); ?></strong></div>
            <div class="stat"><span>Server Time (UTC)</span><strong><?php echo date('Y-m-d H:i:s'); ?></strong></div>
            <div class="stat"><span>Pipeline Status</span><strong>Active</strong></div>
        </div>
    </div>
</body>
</html>
