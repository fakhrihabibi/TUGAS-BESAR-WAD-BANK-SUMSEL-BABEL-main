<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Sumsel Babel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="logo-section">
            <img src="{{ asset('images/logo.png') }}" alt="Bank Sumsel Babel Logo">
        </div>
        <div class="form-section">
            <div class="form-container">
                <h1>Sign up</h1>
                <form class="signup-form" method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="input-field">
                        <label>Nama</label>
                        <input type="text" name="name" placeholder="Masukkan nama lengkap" required>
                    </div>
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
                    </div>
                    <button type="submit" class="submit-btn">Sign up</button>
                    <p class="signup-link">Punya Akun? <a href="{{ route('login') }}">Sign in</a></p>
                    <div class="alternative-signup">
                        <button type="button" class="alt-signup-btn">
                            <img src="{{ asset('images/google.png') }}" alt="Google">
                        </button>
                        <a href="{{ route('login.karyawan') }}" class="alt-signup-btn guest-btn">
                            <i class="fas fa-user"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>