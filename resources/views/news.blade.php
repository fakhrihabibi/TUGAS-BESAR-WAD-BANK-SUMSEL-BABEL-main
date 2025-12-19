<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita - Bank Sumsel Babel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cs.css') }}">
    <link rel="stylesheet" href="{{ asset('css/faq.css') }}"> 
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
                    <a href="/news" class="active">Berita</a>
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
        <div class="container">
            <h1 style="text-align: center; margin-top: 50px;">Berita Terbaru</h1>
            <p style="text-align: center; margin-top: 20px;">Temukan informasi terkini tentang Bank Sumsel Babel</p>
            
            {{-- Placeholder for news articles --}}
            <div style="margin-top: 50px; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                <div style="border: 1px solid #ddd; padding: 15px; border-radius: 8px;">
                    <h3>Judul Berita 1</h3>
                    <p>Ringkasan berita 1...</p>
                    <a href="#">Baca Selengkapnya</a>
                </div>
                <div style="border: 1px solid #ddd; padding: 15px; border-radius: 8px;">
                    <h3>Judul Berita 2</h3>
                    <p>Ringkasan berita 2...</p>
                    <a href="#">Baca Selengkapnya</a>
                </div>
                <div style="border: 1px solid #ddd; padding: 15px; border-radius: 8px;">
                    <h3>Judul Berita 3</h3>
                    <p>Ringkasan berita 3...</p>
                    <a href="#">Baca Selengkapnya</a>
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
            const newsContainer = document.querySelector('div[style*="grid-template-columns"]');

            fetch('/api/news')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data.length > 0) {
                        newsContainer.innerHTML = '';
                        data.data.forEach(newsItem => {
                            const newsArticle = document.createElement('div');
                            newsArticle.setAttribute('style', 'border: 1px solid #ddd; padding: 15px; border-radius: 8px;');
                            newsArticle.innerHTML = `
                                <h3>${newsItem.title}</h3>
                                <p>${newsItem.content}</p>
                                ${newsItem.image_path ? `<img src="/storage/${newsItem.image_path}" alt="News Image" style="max-width: 100%; height: auto; margin-top: 10px;">` : ''}
                                <a href="#">Baca Selengkapnya</a>
                            `;
                            newsContainer.appendChild(newsArticle);
                        });
                    } else {
                        newsContainer.innerHTML = '<p style="text-align: center;">Tidak ada berita yang tersedia saat ini.</p>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching news:', error);
                    newsContainer.innerHTML = '<p style="text-align: center; color: red;">Gagal memuat berita. Silakan coba lagi nanti.</p>';
                });
        });
    </script>
</body>
</html> 