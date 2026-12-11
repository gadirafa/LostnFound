
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register - LostnFound</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #eef5fc, #f8fbff);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .page-wrapper {
            width: 100%;
            max-width: 1050px;
        }

        /* HEADER */
        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2 {
            color: #37517e;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .header p {
            color: #7b8798;
            font-size: 13px;
            margin-top: 9px;
        }

        .header-line {
            width: 100px;
            height: 4px;
            background: #47b2e4;
            border-radius: 10px;
            margin: 15px auto 0;
        }

        /* MAIN CONTAINER */
        .container {
            position: relative;
            width: 100%;
            min-height: 590px;
            background: #fff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(55,81,126,0.14);
        }

        /* FORM */
        .form-container {
            position: absolute;
            top: 0;
            width: 50%;
            height: 100%;
            transition: all 0.6s ease-in-out;
        }

        .sign-in-container {
            left: 0;
            z-index: 2;
        }

        .sign-up-container {
            left: 0;
            opacity: 0;
            z-index: 1;
        }

        .container.right-panel-active .sign-in-container {
            transform: translateX(100%);
        }

        .container.right-panel-active .sign-up-container {
            transform: translateX(100%);
            opacity: 1;
            z-index: 5;
            animation: show 0.6s;
        }

        @keyframes show {
            0%, 49.99% {
                opacity: 0;
                z-index: 1;
            }

            50%, 100% {
                opacity: 1;
                z-index: 5;
            }
        }

        form {
            background: #fff;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 35px 55px;
            text-align: center;
        }

        form h1 {
            color: #37517e;
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        form .subtitle {
            color: #8993a3;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .input-group {
            width: 100%;
            position: relative;
            margin: 7px 0;
        }

        .input-group i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #8292a8;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 14px 15px 14px 43px;
            border: 1px solid #e2e9f1;
            border-radius: 10px;
            background: #f5f8fc;
            font-family: inherit;
            font-size: 12px;
            transition: 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #47b2e4;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(71,178,228,0.12);
        }

        /* BUTTON */
        .main-button {
            border: none;
            border-radius: 30px;
            background: linear-gradient(90deg, #47b2e4, #37517e);
            color: #fff;
            padding: 13px 42px;
            margin-top: 18px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.3s;
        }

        .main-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(55,81,126,0.2);
        }

        /* ERROR MESSAGE */
        .message {
            width: 100%;
            font-size: 12px;
            text-align: left;
            padding: 10px 13px;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .message.error {
            background: #fff0f0;
            color: #d74747;
        }

        .message.success {
            background: #eaf8f0;
            color: #198754;
        }

        .message ul {
            padding-left: 18px;
        }

        /* OVERLAY */
        .overlay-container {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            z-index: 100;
            transition: transform 0.6s ease-in-out;
        }

        .container.right-panel-active .overlay-container {
            transform: translateX(-100%);
        }

        .overlay {
            position: relative;
            left: -100%;
            width: 200%;
            height: 100%;
            background: linear-gradient(135deg, #37517e, #47b2e4);
            color: #fff;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }

        .container.right-panel-active .overlay {
            transform: translateX(50%);
        }

        .overlay-panel {
            position: absolute;
            top: 0;
            width: 50%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 45px;
            transition: transform 0.6s ease-in-out;
        }

        .overlay-panel h1 {
            font-size: 30px;
            font-weight: 800;
            color: #fff;
        }

        .overlay-panel p {
            color: rgba(255,255,255,0.9);
            font-size: 13px;
            line-height: 1.8;
            margin: 20px 0 25px;
        }

        .overlay-left {
            transform: translateX(-20%);
        }

        .container.right-panel-active .overlay-left {
            transform: translateX(0);
        }

        .overlay-right {
            right: 0;
            transform: translateX(0);
        }

        .container.right-panel-active .overlay-right {
            transform: translateX(20%);
        }

        .ghost {
            background: transparent;
            border: 1px solid #fff;
            border-radius: 30px;
            color: #fff;
            padding: 12px 35px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .ghost:hover {
            background: #fff;
            color: #37517e;
        }

        .overlay-icon {
            font-size: 55px;
            margin-bottom: 25px;
            opacity: 0.95;
        }

        /* MOBILE SWITCH */
        .mobile-switch {
            display: none;
            margin-top: 20px;
            font-size: 12px;
            color: #7b8798;
        }

        .mobile-switch a {
            color: #47b2e4;
            font-weight: 700;
            text-decoration: none;
            margin-left: 3px;
        }

        /* BACK HOME */
        .back-home {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #37517e;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .back-home:hover {
            color: #47b2e4;
        }

        /* MOBILE RESPONSIVE */
        @media (max-width: 768px) {
            body {
                padding: 18px;
                align-items: flex-start;
            }

            .page-wrapper {
                margin: auto 0;
            }

            .header h2 {
                font-size: 25px;
            }

            .header p {
                font-size: 11px;
                line-height: 1.7;
                padding: 0 10px;
            }

            .container {
                min-height: 570px;
                border-radius: 18px;
            }

            .form-container {
                position: absolute;
                width: 100%;
                height: 100%;
                left: 0;
                top: 0;
                transition: opacity 0.35s ease, transform 0.35s ease;
            }

            .sign-in-container {
                transform: translateX(0);
                opacity: 1;
                z-index: 2;
            }

            .sign-up-container {
                transform: translateX(30px);
                opacity: 0;
                z-index: 1;
                pointer-events: none;
            }

            .container.right-panel-active .sign-in-container {
                transform: translateX(-30px);
                opacity: 0;
                z-index: 1;
                pointer-events: none;
            }

            .container.right-panel-active .sign-up-container {
                transform: translateX(0);
                opacity: 1;
                z-index: 5;
                pointer-events: auto;
                animation: none;
            }

            .overlay-container {
                display: none;
            }

            form {
                padding: 35px 25px;
            }

            form h1 {
                font-size: 25px;
            }

            .mobile-switch {
                display: block;
            }

            .main-button {
                width: 100%;
                max-width: 230px;
            }
        }

        @media (max-width: 380px) {
            .container {
                min-height: 550px;
            }

            form {
                padding: 25px 19px;
            }

            form h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <!-- HEADER -->
    <div class="header">
        <h2>Lost & Found</h2>
        <p>Laporkan barang hilang dan temukan kembali barangmu dengan lebih mudah.</p>
        <div class="header-line"></div>
    </div>

    <!-- CONTAINER -->
    <div class="container" id="container">

        <!-- REGISTER -->
        <div class="form-container sign-up-container">

            <form action="{{ route('register.process') }}" method="POST" autocomplete="off">
                @csrf

                <h1>Create Account</h1>
                <p class="subtitle">Daftar dan mulai gunakan LostnFound</p>

                @if ($errors->any())
                    <div class="message error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div class="message error">{{ session('error') }}</div>
                @endif

                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="nama" placeholder="Username" value="{{ old('nama') }}" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required autocomplete="new-password">
                </div>

                <div class="input-group">
                    <i class="fas fa-phone"></i>
                    <input type="text" name="kontak" placeholder="No. WhatsApp / Nomor HP" value="{{ old('kontak') }}" required>
                </div>

                <button type="submit" class="main-button">SIGN UP</button>

                <div class="mobile-switch">
                    Sudah punya akun?
                    <a href="#" id="mobileSignIn">Login di sini</a>
                </div>

            </form>
        </div>

        <!-- LOGIN -->
        <div class="form-container sign-in-container">

            <form action="{{ route('login.process') }}" method="POST" autocomplete="off">
                @csrf

                <h1>Welcome Back</h1>
                <p class="subtitle">Masuk menggunakan akun LostnFound kamu</p>

                @if (session('success'))
                    <div class="message success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="message error">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="message error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required autocomplete="current-password">
                </div>

                <button type="submit" class="main-button">SIGN IN</button>

                <div class="mobile-switch">
                    Belum punya akun?
                    <a href="#" id="mobileSignUp">Daftar di sini</a>
                </div>

            </form>
        </div>

        <!-- DESKTOP ANIMATION OVERLAY -->
        <div class="overlay-container">

            <div class="overlay">

                <div class="overlay-panel overlay-left">
                    <i class="fas fa-user-check overlay-icon"></i>
                    <h1>Welcome Back!</h1>
                    <p>
                        Masuk ke akunmu untuk melaporkan barang hilang
                        atau mengecek barang temuan.
                    </p>
                    <button class="ghost" id="signIn" type="button">
                        SIGN IN
                    </button>
                </div>

                <div class="overlay-panel overlay-right">
                    <i class="fas fa-handshake overlay-icon"></i>
                    <h1>Hello, Friend!</h1>
                    <p>
                        Belum memiliki akun? Daftarkan dirimu dan
                        mulai gunakan layanan LostnFound.
                    </p>
                    <button class="ghost" id="signUp" type="button">
                        SIGN UP
                    </button>
                </div>

            </div>
        </div>

    </div>

    <!-- BACK HOME -->
    <a class="back-home" href="{{ route('home') }}">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Beranda
    </a>

</div>

<script>
    const container = document.getElementById('container');

    const signUpButton = document.getElementById('signUp');
    const signInButton = document.getElementById('signIn');

    const mobileSignUp = document.getElementById('mobileSignUp');
    const mobileSignIn = document.getElementById('mobileSignIn');

    // Pindah ke halaman Register
    function showRegister(event) {
        event.preventDefault();
        container.classList.add('right-panel-active');
    }

    // Pindah ke halaman Login
    function showLogin(event) {
        event.preventDefault();
        container.classList.remove('right-panel-active');
    }

    // Navigasi desktop
    signUpButton.addEventListener('click', showRegister);
    signInButton.addEventListener('click', showLogin);

    // Navigasi mobile
    mobileSignUp.addEventListener('click', showRegister);
    mobileSignIn.addEventListener('click', showLogin);
</script>

</body>
</html>
