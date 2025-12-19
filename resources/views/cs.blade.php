<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Sumsel Babel - CS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cs.css') }}">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <a href="/dashboard"><img src="{{ asset('images/logo2.png') }}" alt="Bank Sumsel Babel Logo"></a>
                </div>
                <div class="nav-links">
                    <a href="/dashboard">Beranda</a>
                    <a href="/cs" class="active">Layanan</a>
                    <a href="/faq">FAQ</a>
                    <a href="/news">Berita</a>
                    <a href="/profile">Profil</a>
                </div>
                <div class="nav-right"></div>
                    <div class="nav-search">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Cari layanan">
                    </div>
                    <a href="#"><i class="fas fa-bell"></i></a>
                </div>
            </div>
        </nav>
    </header>

    <main class="cs-main">
        <div class="chat-container">
            <div class="chat-messages">
                <div class="message-row sent">
                    <div class="message-bubble">Saya mau komplain</div>
                    <div class="avatar"></div>
                </div>
                <div class="message-row received">
                    <div class="avatar"></div>
                    <div class="message-bubble">Baik, dipersilahkan</div>
                </div>
            </div>
            <div class="chat-input-area">
                <input type="text" class="chat-input" placeholder="Ketik pesan">
                <button class="send-button"></button>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content-cs">
            <div class="footer-logo-cs">
                <img src="{{ asset('images/logo.png') }}" alt="Bank Sumsel Babel">
            </div>
            <div class="footer-social-cs">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </footer>
</body>
</html> 