<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Sumsel Babel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="logo-section">
            <img src="{{ asset('images/logo.png') }}" alt="Bank Sumsel Babel Logo">
        </div>
        <div class="form-section">
            <div class="form-container">
                <h1>Sign in</h1>
                <form class="signin-form" method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="input-field">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Masukkan email" required>
                        @error('email')
                            <p style="color: red; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="input-field password-field">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Masukkan password" required>
                        @error('password')
                            <p style="color: red; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="submit-btn">Sign in</button>
                    <p class="signin-link">Belum punya akun? <a href="{{ route('register') }}">Sign up</a></p>
                    <div class="alternative-signin">
                        <button type="button" class="alt-signin-btn">
                            <img src="{{ asset('images/google.png') }}" alt="Google">
                        </button>
                        <a href="{{ route('login.karyawan') }}" class="alt-signin-btn guest-btn">
                            <i class="fas fa-user"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html> 