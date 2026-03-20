<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - SIPADU</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f3f4f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); width: 100%; max-width: 400px; text-align: center; }
        .logo { width: 80px; margin-bottom: 1rem; }
        h2 { margin-top: 0; color: #333; margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 1rem; text-align: left; }
        label { display: block; margin-bottom: 0.5rem; color: #374151; font-weight: 500; font-size: 0.9rem; }
        input { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; box-sizing: border-box; }
        input:focus { outline: none; border-color: #2563eb; ring: 2px solid #2563eb; }
        .btn { background-color: #2563eb; color: white; border: none; padding: 0.75rem; width: 100%; border-radius: 0.375rem; cursor: pointer; font-weight: 600; margin-top: 1rem; }
        .btn:hover { background-color: #1d4ed8; }
        .alert-danger { background-color: #fee2e2; color: #b91c1c; padding: 0.75rem; border-radius: 0.375rem; margin-bottom: 1rem; font-size: 0.9rem; text-align: left; }
    </style>
</head>
<body>

    <div class="card">
        <img src="{{ asset('img/logogk.png') }}" alt="Logo" class="logo">
        
        <h2>Buat Password Baru</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin:0; padding-left: 1rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update.proses') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ $email }}" required readonly style="background-color: #f3f4f6; cursor: not-allowed;">
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>
                <input type="password" id="password" name="password" required autofocus placeholder="Minimal 6 karakter">
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi password baru">
            </div>

            <button type="submit" class="btn">
                Ubah Password
            </button>
        </form>
    </div>

</body>
</html>