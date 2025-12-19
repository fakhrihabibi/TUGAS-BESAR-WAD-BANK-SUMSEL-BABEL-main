<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir | Bank Sumsel Babel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cs.css') }}">
    <link rel="stylesheet" href="{{ asset('css/formulir.css') }}">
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

    <main class="formulir-main">
        <div class="formulir-container">
            <div class="formulir-header">
                <a href="javascript:history.back()" class="back-arrow"><i class="fas fa-arrow-left"></i></a>
                <h2>Isi Formulir</h2>
            </div>

            @if (session('status') == 'formulir_submitted')
                <div id="success-modal" class="modal hidden">
                    <div class="modal-content">
                        <span class="modal-icon success-icon"><i class="fas fa-check-circle"></i></span>
                        <h2>Submit Berhasil!</h2>
                        <p class="modal-message">Formulir berhasil disimpan.</p>
                        <button class="modal-button" onclick="window.location.href = '/dashboard'">OK</button>
                    </div>
                </div>
            @endif

            @if (session('status') == 'formulir_error')
                <div id="error-modal" class="modal hidden">
                    <div class="modal-content">
                        <span class="modal-icon error-icon"><i class="fas fa-times-circle"></i></span>
                        <h2>Submit Gagal!</h2>
                        <p class="modal-message">Formulir tidak lengkap.</p>
                        <button class="modal-button" onclick="closeModal('error-modal')">OK</button>
                    </div>
                </div>
            @endif

            <form class="formulir-form" method="POST" action="{{ route('formulir.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-grid items-start">
                    <div class="form-group">
                        <label for="no_ktp">No KTP</label>
                        <input type="text" id="no_ktp" name="no_ktp" placeholder="1234567890123456">
                    </div>
                    <div class="form-group">    
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" placeholder="Budi Santoso">
                    </div>
                    <div class="form-group">
                        <label for="npwp">NPWP</label>
                        <input type="text" id="npwp" name="npwp" placeholder="12.345.678.9-012.345">
                    </div>
                    <div class="form-group date-location-group">
                        <label>Tempat, Tanggal Lahir</label>
                        <div class="flex">
                            <input type="text" id="tempat_lahir" name="tempat_lahir" placeholder="Tempat" class="w-2/3">
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" placeholder="dd/mm/yyyy" class="w-1/3">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="nama_ibu">Nama Ibu Kandung</label>
                        <input type="text" id="nama_ibu" name="nama_ibu" placeholder="Siti Aminah">
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <input type="text" id="alamat" name="alamat" placeholder="Jl. Merdeka No. 10">
                    </div>
                    <div class="form-group gender-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-Laki">Laki-Laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="no_telepon">No Telepon</label>
                        <input type="text" id="no_telepon" name="no_telepon" placeholder="081234567890">
                    </div>
                    <div class="form-group signature-upload">
                        <label>Tanda Tangan</label>
                        <div class="upload-box">
                            <i class="fas fa-file-pdf"></i>
                            <p>Upload file disini</p>
                            <input type="file" id="signature_upload" name="signature_upload" accept=".pdf,.png,.jpg,.jpeg">
                        </div>
                    </div>
                    <div class="form-group submit-button-container">
                        <button type="submit" class="submit-button">Submit</button>
                    </div>
                </div>
            </form>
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
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        document.addEventListener('DOMContentLoaded', function() {
            const successModal = document.getElementById('success-modal');
            const errorModal = document.getElementById('error-modal');

            if (successModal && "{{ session('status') }}" === "formulir_submitted") {
                openModal('success-modal');
                successModal.addEventListener('click', function(event) {
                    if (event.target === successModal) {
                        closeModal('success-modal');
                    }
                });
            }

            if (errorModal && "{{ session('status') }}" === "formulir_error") {
                openModal('error-modal');
                errorModal.addEventListener('click', function(event) {
                    if (event.target === errorModal) {
                        closeModal('error-modal');
                    }
                });
            }
        });
    </script>
</body>
</html> 