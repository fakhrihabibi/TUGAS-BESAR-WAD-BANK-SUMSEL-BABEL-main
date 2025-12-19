<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Karyawan | Bank Sumsel Babel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login_karyawan.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="login-karyawan-container">
        <a href="{{ route('login') }}" class="back-arrow"><i class="fas fa-chevron-left"></i></a>
        
        <img src="{{ asset('images/logo2.png') }}" alt="Bank Sumsel Babel Logo" class="logo">
        <p>Gunakan ID Karyawan Anda</p>
        <form action="{{ route('login.karyawan') }}" method="POST">
            @csrf
            <div class="input-group">
                <label for="employee_id">ID Karyawan</label>
                <input type="text" id="employee_id" name="employee_id" placeholder="ID Karyawan" required>
                @error('employee_id')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            <div class="input-group">
                <label for="pin">PIN</label>
                <input type="password" id="pin" name="pin" placeholder="PIN" required>
                @error('pin')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="submit-btn">Submit</button>
        </form>
    </div>
</body>
</html> 