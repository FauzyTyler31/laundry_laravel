<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #0f172a; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; color: white; text-align: center; }
        .icon { font-size: 80px; margin-bottom: 20px; }
        h1 { font-size: 48px; font-weight: 800; background: linear-gradient(135deg,#6366f1,#8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        p { color: #94a3b8; font-size: 16px; margin: 12px 0 32px; }
        a { background: linear-gradient(135deg,#6366f1,#8b5cf6); color: white; text-decoration: none; padding: 12px 28px; border-radius: 12px; font-weight: 600; }
    </style>
</head>
<body>
    <div>
        <div class="icon">🚫</div>
        <h1>403</h1>
        <p>Anda tidak memiliki akses ke halaman ini.<br>Hubungi administrator jika ini adalah kesalahan.</p>
        <a href="{{ url('/dashboard') }}">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
