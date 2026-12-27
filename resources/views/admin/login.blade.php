<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Portal Fakultas Teknik</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #161024; color: #f5f3ff; display: grid; place-items: center; min-height: 100vh; margin: 0; }
        .card { width: 100%; max-width: 380px; background: #23183b; border: 1px solid #4c2d82; border-radius: 14px; padding: 24px; }
        h1 { margin: 0 0 6px; font-size: 20px; }
        p { margin: 0 0 18px; color: #c4b5fd; font-size: 13px; }
        label { display: block; font-size: 13px; margin-bottom: 6px; color: #ddd6fe; }
        input[type="email"], input[type="password"] { width: 100%; box-sizing: border-box; padding: 10px 12px; border-radius: 8px; border: 1px solid #5b3a99; background: #161024; color: #fff; margin-bottom: 14px; }
        button { width: 100%; padding: 11px; border: 0; border-radius: 8px; background: #7c3aed; color: #fff; font-weight: 600; cursor: pointer; }
        button:hover { background: #6d28d9; }
        .err { background: rgba(239, 68, 68, 0.15); border: 1px solid #ef4444; color: #fecaca; padding: 10px 12px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; }
        .back { display: inline-block; margin-top: 14px; color: #c4b5fd; font-size: 13px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Login Admin FT</h1>
        <p>Masuk untuk mengelola jadwal praktikum laboratorium.</p>

        @if ($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', 'admin@ft.ac.id') }}" required autofocus>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <button type="submit">Masuk</button>
        </form>

        <a class="back" href="{{ route('portal.index') }}">Kembali ke Portal Publik</a>
    </div>
</body>
</html>