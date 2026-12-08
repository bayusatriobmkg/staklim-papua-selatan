<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Informasi Akun Pengguna - Stasiun Klimatologi Papua Selatan</title>
    <style id="antiClickjack">body{display:none !important;}</style>
    <script>
        if (self === top) {
            var antiClickjack = document.getElementById("antiClickjack");
            if (antiClickjack) { antiClickjack.parentNode.removeChild(antiClickjack); }
        } else {
            top.location = self.location;
        }
    </script>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f1f5f9; color: #0f172a; margin: 0; padding: 32px 16px; display: flex; justify-content: center; align-items: center; min-height: 100vh; box-sizing: border-box; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; max-width: 480px; width: 100%; padding: 28px; box-shadow: 0 10px 25px rgba(15, 23, 42, .06); }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #e0f2fe; color: #0369a1; margin-bottom: 12px; }
        h1 { font-size: 20px; margin: 0 0 8px; }
        p { font-size: 14px; color: #475569; line-height: 1.5; margin: 0 0 20px; }
        .meta { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px; margin-bottom: 20px; font-size: 13.5px; }
        .meta div { display: flex; justify-content: space-between; padding: 4px 0; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 10px 16px; border-radius: 8px; font-size: 13.5px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; }
        .btn-primary { background: #003366; color: #fff; }
        .btn-danger { background: #fee2e2; color: #b91c1c; }
    </style>
</head>
<body>
    <main class="card">
        <span class="badge">Akses Pengguna Terautentikasi ({{ strtoupper($user->role) }})</span>
        <h1>Profil Akun Portal</h1>
        <p>Anda masuk dengan akun non-administrator. Anda dapat mengakses layanan publik portal, namun tidak memiliki hak akses ke panel pengelolaan data.</p>
        <div class="meta">
            <div><span>Nama</span><strong>{{ $user->name }}</strong></div>
            <div><span>Email</span><strong>{{ $user->email }}</strong></div>
            <div><span>Hak Akses</span><strong>{{ $user->isAdmin() ? 'Administrator' : 'Pengguna Umum (Non-Admin)' }}</strong></div>
        </div>
        <div class="actions">
            <a href="{{ route('dashboard') }}" class="btn btn-primary">Buka Portal Publik</a>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-danger">Keluar</button>
            </form>
        </div>
    </main>
</body>
</html>
