
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pengajuan Masyarakat</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #101c3a, #173b70, #2876ad);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            background: #fff;
            border-radius: 25px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.25);
        }

        .login-banner {
            background: linear-gradient(145deg, #10264d, #1765a5);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-banner::before,
        .login-banner::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.07);
        }

        .login-banner::before {
            width: 350px;
            height: 350px;
            right: -150px;
            top: -100px;
        }

        .login-banner::after {
            width: 250px;
            height: 250px;
            left: -100px;
            bottom: -100px;
        }

        .brand {
            position: relative;
            z-index: 1;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .banner-content {
            position: relative;
            z-index: 1;
        }

        .banner-content .tag {
            display: inline-block;
            padding: 9px 15px;
            background: rgba(255,255,255,0.14);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 30px;
            font-size: 12px;
            margin-bottom: 25px;
        }

        .banner-content h1 {
            font-size: 37px;
            line-height: 1.3;
            margin-bottom: 20px;
        }

        .banner-content p {
            color: #d5e5f8;
            font-size: 14px;
            line-height: 1.9;
        }

        .banner-footer {
            position: relative;
            z-index: 1;
            font-size: 12px;
            color: #c1d5ee;
        }

        .login-form-area {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 35px;
        }

        .form-heading .small-title {
            color: #2876ad;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .form-heading h2 {
            color: #172b4d;
            font-size: 30px;
            margin-bottom: 12px;
        }

        .form-heading p {
            color: #7b8798;
            font-size: 13px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #34445d;
            margin-bottom: 10px;
        }

        .form-group input {
            width: 100%;
            height: 52px;
            border: 1px solid #dce3ec;
            border-radius: 11px;
            padding: 0 16px;
            font-family: inherit;
            font-size: 13px;
            color: #26364d;
            outline: none;
            transition: 0.25s;
            background: #fbfcfe;
        }

        .form-group input:focus {
            border-color: #2876ad;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(40,118,173,0.10);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 65px;
        }

        .show-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #2876ad;
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
        }

        .alert-error {
            background: #fff1f1;
            color: #c0392b;
            border: 1px solid #ffd3d3;
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .login-button {
            width: 100%;
            height: 53px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(135deg, #1765a5, #287fbd);
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.25s;
            box-shadow: 0 8px 18px rgba(23,101,165,0.2);
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 22px rgba(23,101,165,0.3);
        }

        .form-note {
            text-align: center;
            margin-top: 28px;
            color: #9aa4b2;
            font-size: 11px;
            line-height: 1.7;
        }

        @media (max-width: 760px) {
            body {
                padding: 15px;
            }

            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .login-banner {
                min-height: 220px;
                padding: 30px;
            }

            .banner-content {
                margin-top: 35px;
            }

            .banner-content h1 {
                font-size: 25px;
            }

            .banner-content p,
            .banner-footer {
                display: none;
            }

            .login-form-area {
                padding: 40px 28px;
            }

            .form-heading h2 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-banner">

        <div class="brand">
            PENGAJUAN<span style="color:#71c4ff;">.</span>
        </div>

        <div class="banner-content">
            <span class="tag">SISTEM INFORMASI PELAYANAN</span>

            <h1>Pengajuan Masyarakat</h1>

            <p>
                Selamat datang di sistem informasi pengajuan masyarakat.
                Kelola, pantau, dan proses pengajuan secara lebih mudah,
                cepat, dan terorganisir.
            </p>
        </div>

        <div class="banner-footer">
            © {{ date('Y') }} Pengajuan Masyarakat. All rights reserved.
        </div>

    </div>

    <div class="login-form-area">

        <div class="form-heading">
            <div class="small-title">Selamat Datang</div>
            <h2>Masuk Akun</h2>
            <p>Silakan masukkan username dan password untuk melanjutkan.</p>
        </div>

        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword()"
                    >
                        LIHAT
                    </button>
                </div>
            </div>

            <button type="submit" class="login-button">
                Masuk ke Dashboard
            </button>

        </form>

        <div class="form-note">
            Gunakan akun yang telah terdaftar untuk mengakses sistem.
            <br>
            Sistem Informasi Pengajuan Masyarakat
        </div>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const button = document.querySelector('.show-password');

        if (password.type === 'password') {
            password.type = 'text';
            button.textContent = 'SEMBUNYI';
        } else {
            password.type = 'password';
            button.textContent = 'LIHAT';
        }
    }
</script>

</body>
</html>
