<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Bank Sumsel Babel</title>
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
                    <a href="/faq" class="active">FAQ</a>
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
        <div class="container">
            <header class="header">
                <h1>Frequently Asked Questions</h1>
                <p>Find answers to commonly asked questions about our services</p>
            </header>

            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Bagaimana cara membuka rekening di Bank Sumsel Babel?</h3>
                        <span class="toggle-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Untuk membuka rekening di Bank Sumsel Babel, Anda perlu:</p>
                        <ul>
                            <li>KTP asli yang masih berlaku</li>
                            <li>NPWP (jika ada)</li>
                            <li>Setoran awal minimal sesuai jenis tabungan</li>
                            <li>Mengunjungi kantor cabang terdekat</li>
                        </ul>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Apa saja layanan perbankan digital yang tersedia?</h3>
                        <span class="toggle-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Bank Sumsel Babel menyediakan berbagai layanan digital:</p>
                        <ul>
                            <li>Mobile Banking</li>
                            <li>Internet Banking</li>
                            <li>SMS Banking</li>
                            <li>ATM 24 jam</li>
                        </ul>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Bagaimana cara mengajukan kredit?</h3>
                        <span class="toggle-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Proses pengajuan kredit dapat dilakukan dengan:</p>
                        <ul>
                            <li>Menyiapkan dokumen pendukung (KTP, slip gaji, dll)</li>
                            <li>Mengisi formulir pengajuan kredit</li>
                            <li>Melakukan konsultasi dengan petugas bank</li>
                            <li>Menunggu proses verifikasi dan persetujuan</li>
                        </ul>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Apa yang harus dilakukan jika kartu ATM hilang?</h3>
                        <span class="toggle-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Jika kartu ATM Anda hilang:</p>
                        <ul>
                            <li>Segera hubungi call center 24 jam untuk pemblokiran</li>
                            <li>Kunjungi kantor cabang terdekat</li>
                            <li>Buat surat kehilangan dari kepolisian</li>
                            <li>Ajukan penggantian kartu ATM</li>
                        </ul>
                    </div>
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
            const faqContainer = document.querySelector('.faq-container');

            fetch('/api/faqs')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data.length > 0) {
                        faqContainer.innerHTML = ''; 
                        data.data.forEach(faq => {
                            const faqItem = document.createElement('div');
                            faqItem.classList.add('faq-item');
                            faqItem.innerHTML = `
                                <div class="faq-question">
                                    <h3>${faq.question}</h3>
                                    <span class="toggle-icon">+</span>
                                </div>
                                <div class="faq-answer">
                                    <p>${faq.answer}</p>
                                </div>
                            `;
                            faqContainer.appendChild(faqItem);
                        });
                        initFaqAccordion();
                    } else {
                        faqContainer.innerHTML = '<p>Tidak ada FAQ yang tersedia saat ini.</p>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching FAQs:', error);
                    faqContainer.innerHTML = '<p>Gagal memuat FAQ. Silakan coba lagi nanti.</p>';
                });

            function initFaqAccordion() {
                const faqItems = document.querySelectorAll('.faq-item');
                faqItems.forEach(item => {
                    const question = item.querySelector('.faq-question');
                    const answer = item.querySelector('.faq-answer');
                    const toggleIcon = item.querySelector('.toggle-icon');

                    question.addEventListener('click', () => {
                        const isActive = item.classList.contains('active');

                        faqItems.forEach(otherItem => {
                            if (otherItem !== item) {
                                otherItem.classList.remove('active');
                                otherItem.querySelector('.faq-answer').style.maxHeight = null;
                                otherItem.querySelector('.toggle-icon').textContent = '+';
                            }
                        });

                        item.classList.toggle('active');
                        if (!isActive) {
                            answer.style.maxHeight = answer.scrollHeight + 'px';
                            toggleIcon.textContent = '-';
                        } else {
                            answer.style.maxHeight = null;
                            toggleIcon.textContent = '+';
                        }
                    });
                });
            }
        });
    </script>
</body>
</html>