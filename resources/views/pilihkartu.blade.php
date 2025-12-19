<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kartu | Bank Sumsel Babel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cs.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pilihkartu.css') }}">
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
                    <a href="/cs">Layanan</a>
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

    <main class="pilihkartu-main">
        <div class="pilihkartu-container">
            <div class="pilihkartu-header">
                <a href="/dashboard" class="back-arrow"><i class="fas fa-arrow-left"></i></a>
                <h2>Pilih Jenis Kartu ATM</h2>
            </div>
            <div class="card-options">
                <div class="card-item">
                    <img src="{{ asset('images/kartu1.png') }}" alt="Blue Debit">
                    <h3>Blue Debit</h3>
                </div>
                <div class="card-item">
                    <img src="{{ asset('images/kartu2.png') }}" alt="Gold Debit">
                    <h3>Gold Debit</h3>
                </div>
                <div class="card-item">
                    <img src="{{ asset('images/kartu3.png') }}" alt="Platinum Debit">
                    <h3>Platinum Debit</h3>
                </div>
                <div class="card-item">
                    <img src="{{ asset('images/kartu4.png') }}" alt="Gold Debit">
                    <h3>Prioritas</h3>
                </div>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cardItems = document.querySelectorAll('.card-item');

            cardItems.forEach(function(cardItem) {
                cardItem.addEventListener('click', function() {
                    window.location.href = '/formulir';
                });
            });
        });
    </script>
</body>
</html> 