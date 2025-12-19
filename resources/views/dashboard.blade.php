<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | Bank Sumsel Babel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <a href="/dashboard"><img src="{{ asset('images/logo2.png') }}" alt="Bank Sumsel Babel Logo"></a>
                </div>
                <div class="nav-links">
                    <a href="/dashboard" class="active">Beranda</a>
                    <a href="/cs">Layanan</a>
                    <a href="/faq">FAQ</a>
                    <a href="/news">Berita</a>
                    <a href="/profile">Profil</a>
                </div>
                <div class="nav-right">
                    <div class="nav-search">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Cari layanan">
                    </div>
                    <a href="#"><i class="fas fa-bell"></i></a>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="banner">
            <img src="{{ asset('images/banner.png') }}" alt="Banner">
        </section>

        <section class="online-services">
            <div class="service-cards">
                <a href="#" class="service-card" id="bukaRekeningBtn">
                    <div class="card-icon">
                        <img src="{{ asset('images/bukarekening.png') }}" alt="Buka Rekening">
                    </div>
                    <h3>Buka Rekening</h3>
                </a>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-logo">
                <img src="{{ asset('images/logo.png') }}" alt="Bank Sumsel Babel">
                <p>© 2024 PT Bank Pembangunan Daerah Sumatera Selatan dan Bangka Belitung | All Rights Reserved</p>
            </div>
            <div class="footer-info-middle">
                <div class="contact">
                    <h4>Kantor Pusat</h4>
                    <p>Jalan Gubernur H.Ahmad Bastari No. 7 Kel. Silaberanti Kec. Seberang Ulu I Jakabaring Palembang</p>
                </div>
                <div class="footer-social">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-right-block">
                <div class="contact">
                    <h4>Hubungi Kami</h4>
                </div>
                <div class="contact-details-right">
                    <p>(0711) - 5228080</p>
                    <p>(0711) - 5228111</p>
                    <p>contactcenter@banksumselbabel.com</p>
                </div>
            </div>
        </div>
    </footer>

    <div id="popupOverlay" class="popup-overlay">
        <div class="popup-content">
            <span class="close-btn" id="closeInitialPopup">&times;</span>
            <div class="popup-header">
                <h2>Kamu mau cobain yang mana nih?</h2>
            </div>
            <div class="popup-options">
                <div class="option-card">
                    <img src="{{ asset('images/mbanking.png') }}" alt="M-Banking">
                    <h3>M-Banking</h3>
                </div>
                <div class="option-card">
                    <img src="{{ asset('images/atm.png') }}" alt="ATM">
                    <h3>ATM</h3>
                </div>
            </div>
        </div>
    </div>

    <div id="serviceSelectionPopup" class="popup-overlay">
        <div class="popup-content">
            <span class="close-btn" id="closeServiceSelectionPopup"><i class="fas fa-arrow-left"></i></span>
            <div class="popup-header">
                <h2>Ajukan Sekarang</h2>
            </div>
            <div class="popup-options">
                <div class="option-card" id="yesBtn">
                    <h3>Ya</h3>
                </div>
                <div class="option-card" id="noBtn">
                    <h3>Tidak</h3>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const bukaRekeningBtn = document.getElementById('bukaRekeningBtn');
            const popupOverlay = document.getElementById('popupOverlay');
            const closeBtn = document.querySelector('.popup-content .close-btn');
            const mBankingCard = document.querySelector('.option-card:nth-child(1)');
            const atmCard = document.querySelector('.option-card:nth-child(2)');
            const serviceSelectionPopup = document.getElementById('serviceSelectionPopup');
            const closeServiceSelectionPopupBtn = document.getElementById('closeServiceSelectionPopup');
            const yesBtn = document.getElementById('yesBtn');
            const noBtn = document.getElementById('noBtn');
            let selectedService = '';

            if (bukaRekeningBtn) {
                bukaRekeningBtn.addEventListener('click', function(event) {
                    event.preventDefault(); 
                    if (popupOverlay) {
                        popupOverlay.style.display = 'flex'; 
                    }
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', function() {
                    if (popupOverlay) {
                        popupOverlay.style.display = 'none'; 
                    }
                });
            }

            if (popupOverlay) {
                popupOverlay.addEventListener('click', function(event) {
                    if (event.target === popupOverlay) { 
                        popupOverlay.style.display = 'none';
                    }
                });
            }

            if (mBankingCard) {
                mBankingCard.addEventListener('click', function() {
                    selectedService = 'M-Banking';
                    if (popupOverlay) {
                        popupOverlay.style.display = 'none'; 
                    }
                    if (serviceSelectionPopup) {
                        serviceSelectionPopup.style.display = 'flex'; 
                    }
                });
            }

            if (atmCard) {
                atmCard.addEventListener('click', function() {
                    selectedService = 'ATM';
                    if (popupOverlay) {
                        popupOverlay.style.display = 'none';
                    }
                    if (serviceSelectionPopup) {
                        serviceSelectionPopup.style.display = 'flex';
                    }
                });
            }

            if (closeServiceSelectionPopupBtn) {
                closeServiceSelectionPopupBtn.addEventListener('click', function() {
                    if (serviceSelectionPopup) {
                        serviceSelectionPopup.style.display = 'none';
                    }
                    if (popupOverlay) {
                        popupOverlay.style.display = 'flex'; 
                    }
                });
            }

            if (serviceSelectionPopup) {
                serviceSelectionPopup.addEventListener('click', function(event) {
                    if (event.target === serviceSelectionPopup) {
                        serviceSelectionPopup.style.display = 'none';
                    }
                });
            }

            if (yesBtn) {
                yesBtn.addEventListener('click', function() {
                    if (selectedService === 'M-Banking') {
                        window.location.href = '/formulir';
                    } else if (selectedService === 'ATM') {
                        window.location.href = '/pilihkartu'; 
                    }
                    if (serviceSelectionPopup) {
                        serviceSelectionPopup.style.display = 'none';
                    }
                });
            }

            if (noBtn) {
                noBtn.addEventListener('click', function() {
                    if (selectedService === 'M-Banking') {
                        window.location.href = '/dashboard'; 
                    } else if (selectedService === 'ATM') {
                        window.location.href = '/dashboard'; 
                    }
                    if (serviceSelectionPopup) {
                        serviceSelectionPopup.style.display = 'none';
                    }
                });
            }
        });
    </script>
</body>
</html> 