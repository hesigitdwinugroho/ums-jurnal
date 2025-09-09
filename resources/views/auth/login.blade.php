<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login e-Jurnal UMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #2d318c;
            font-family: 'Inter', Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            padding: 40px 32px;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .login-container img {
            width: 100px;
            margin-bottom: 16px;
        }
        .login-container h2 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .login-container h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .login-container p {
            font-size: 0.95rem;
            color: #6b7280;
            margin-bottom: 24px;
        }
        .form-group {
            text-align: left;
            margin-bottom: 16px;
        }
        .form-group label {
            font-size: 0.95rem;
            font-weight: 500;
            color: #374151;
            margin-bottom: 6px;
            display: block;
        }
        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 1rem;
            background: #f9fafb;
            margin-top: 4px;
        }
        .login-btn {
            width: 100%;
            padding: 12px;
            background: #475569;
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 12px;
            transition: background 0.2s;
        }
        .login-btn:hover {
            background: #334155;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <img src="/images/ums-logo.png" alt="Logo UMS">
        <h2>Jurnal Kampus</h2>
        <h3>Masuk ke e-Jurnal UMS</h3>
        <p>Silakan masukkan kredensial Anda untuk mengakses sistem.</p>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="username">Nama Pengguna</label>
                <input type="text" id="username" name="username" placeholder="Masukkan nama pengguna Anda" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" placeholder="Masukkan kata sandi Anda" required>
            </div>
            <button type="submit" class="login-btn">Masuk</button>
        </form>
    </div>
</body>
</html>
