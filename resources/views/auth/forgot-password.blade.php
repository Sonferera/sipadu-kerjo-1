<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SIPADU</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f3f4f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); width: 100%; max-width: 400px; text-align: center; }
        .logo { width: 80px; margin-bottom: 1rem; }
        h2 { margin-top: 0; color: #333; }
        p { color: #666; font-size: 0.9rem; margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 1rem; text-align: left; }
        label { display: block; margin-bottom: 0.5rem; color: #374151; font-weight: 500; font-size: 0.9rem; }
        input { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; box-sizing: border-box; }
        input:focus { outline: none; border-color: #2563eb; ring: 2px solid #2563eb; }
        .btn { background-color: #2563eb; color: white; border: none; padding: 0.75rem; width: 100%; border-radius: 0.375rem; cursor: pointer; font-weight: 600; margin-top: 1rem; }
        .btn:hover { background-color: #1d4ed8; }
        .alert { padding: 0.75rem; border-radius: 0.375rem; margin-bottom: 1rem; font-size: 0.9rem; text-align: left; }
        .alert-success { background-color: #d1fae5; color: #065f46; }
        .alert-danger { background-color: #fee2e2; color: #b91c1c; }
        .back-link { display: block; margin-top: 1.5rem; color: #6b7280; text-decoration: none; font-size: 0.9rem; }
        .back-link:hover { color: #111; }
    </style>
</head>
<body>

    <div class="card">
        <img src="{{ asset('img/logogk.png') }}" alt="Logo" class="logo">
        
        <h2>Lupa Password?</h2>
        <p>Masukkan email Anda yang terdaftar. Kami akan mengirimkan link untuk mereset password Anda.</p>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" autocomplete="off">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
            </div>

            <button type="submit" class="btn">
                Kirim Link Reset
            </button>
        </form>

        <a href="{{ route('login') }}" class="back-link">
            &larr; Kembali ke Login
        </a>
    </div>

</body>
</html>