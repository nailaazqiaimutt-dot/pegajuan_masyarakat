
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Pengajuan Masyarakat</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            background: linear-gradient(135deg, #dbeafe, #f8fafc);
        }

        .container {
            width: 100%;
            max-width: 480px;
            padding: 35px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0,0,0,.08);
        }

        h2 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-size: 14px;
            font-weight: bold;
            color: #334155;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #2563eb;
        }

        textarea {
            resize: vertical;
            min-height: 75px;
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }

        .login {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #64748b;
        }

        a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Daftar Akun</h2>
    <p class="subtitle">
        Buat akun untuk menggunakan layanan Pengajuan Masyarakat
    </p>

    @if ($errors->any())
        <div class="error">
            Periksa kembali data yang Anda masukkan.
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text" name="name"
            value="{{ old('name') }}" required>
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Username</label>
        <input type="text" name="username"
            value="{{ old('username') }}" required>
        @error('username')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Nomor HP</label>
        <input type="text" name="no_hp"
            value="{{ old('no_hp') }}">

        <label>Alamat</label>
        <textarea name="alamat">{{ old('alamat') }}</textarea>

        <label>Password</label>
        <input type="password" name="password" required>
        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">Daftar Sekarang</button>
    </form>

    <div class="login">
        Sudah memiliki akun?
        <a href="{{ route('login') }}">Masuk di sini</a>
    </div>
</div>

</body>
</html>
