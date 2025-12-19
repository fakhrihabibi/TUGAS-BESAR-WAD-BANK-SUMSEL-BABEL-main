<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Sumsel Babel - Profil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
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
                    <a href="/cs">Layanan</a>
                    <a href="/faq">FAQ</a>
                    <a href="/news">Berita</a>
                    <a href="/profile" class="active">Profil</a>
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

    <main class="profile-page-main">
        <div class="profile-container">
            <div class="profile-header-title">
                <h2>Data Diri</h2>
            </div>

            <div class="profile-logout-top-right">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button">Logout</button>
                </form>
            </div>

            @if (session('status') == 'profile_created' || session('status') == 'profile_updated')
                <div id="success-modal" class="modal">
                    <div class="modal-content">
                        <span class="modal-icon success-icon"><i class="fas fa-check-circle"></i></span>
                        <h2>{{ session('status') == 'profile_created' ? 'Submit Berhasil!' : 'Update Berhasil!' }}</h2>
                        <p>{{ session('message') }}</p>
                        <button class="modal-button" onclick="closeModal('success-modal')">OK</button>
                    </div>
                </div>
            @endif

            @if (session('status') == 'profile_error')
                <div id="error-modal" class="modal">
                    <div class="modal-content">
                        <span class="modal-icon error-icon"><i class="fas fa-times-circle"></i></span>
                        <h2>{{ session('error_type') == 'submit' ? 'Submit Gagal!' : 'Update Gagal!' }}</h2>
                        <p>
                            Data tidak lengkap.
                        </p>
                        <button class="modal-button" onclick="closeModal('error-modal')">OK</button>
                    </div>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                <div class="profile-content">
                    <div class="profile-left-card">
                        <div class="profile-picture-placeholder"></div>
                        <div class="profile-input-group">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $profile->nama ?? '') }}" placeholder="John Doe">
                        </div>
                        <div class="profile-input-group">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="text" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', isset($profile->tanggal_lahir) ? \Carbon\Carbon::parse($profile->tanggal_lahir)->format('d/m/Y') : '') }}" placeholder="dd/mm/yyyy">
                        </div>
                    </div>
                    <div class="profile-right-card">
                        <div class="profile-form-row">
                            <div class="profile-input-group">
                                <label for="no_ktp">No KTP</label>
                                <input type="text" id="no_ktp" name="no_ktp" value="{{ old('no_ktp', $profile->no_ktp ?? '') }}" placeholder="1234567890123456">
                            </div>
                            <div class="profile-input-group">
                                <label for="no_telepon">No Telepon</label>
                                <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $profile->no_telepon ?? '') }}" placeholder="081234567890">
                            </div>
                        </div>
                        <div class="profile-form-row">
                            <div class="profile-input-group">
                                <label for="npwp">NPWP</label>
                                <input type="text" id="npwp" name="npwp" value="{{ old('npwp', $profile->npwp ?? '') }}" placeholder="12.345.678.9-012.345">
                            </div>
                            <div class="profile-input-group">
                                <label for="alamat">Alamat</label>
                                <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $profile->alamat ?? '') }}" placeholder="Jalan Merdeka No. 123">
                            </div>
                        </div>
                        <div class="profile-form-row">
                            <div class="profile-input-group">
                                <label for="nama_ibu">Nama Ibu</label>
                                <input type="text" id="nama_ibu" name="nama_ibu" value="{{ old('nama_ibu', $profile->nama_ibu ?? '') }}" placeholder="Jane Doe">
                            </div>
                            <div class="profile-input-group">
                                <label>Jenis Kelamin</label>
                                <select id="jenis_kelamin" name="jenis_kelamin" class="form-control">
                                    <option value="" {{ old('jenis_kelamin', $profile->jenis_kelamin ?? '') == '' ? 'selected' : '' }}>Pilih Jenis Kelamin</option>
                                    <option value="laki-laki" {{ (old('jenis_kelamin', $profile->jenis_kelamin ?? '') == 'laki-laki') ? 'selected' : '' }}>Laki-Laki</option>
                                    <option value="perempuan" {{ (old('jenis_kelamin', $profile->jenis_kelamin ?? '') == 'perempuan') ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="profile-actions">
                            <button type="submit" class="update-button">
                                {{ isset($profile) && $profile->id ? 'Update' : 'Submit' }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            
        </div>
    </main>

    <footer>
        <div class="footer-content-profile">
            <div class="footer-logo-profile">
                <img src="{{ asset('images/logo.png') }}" alt="Bank Sumsel Babel">
            </div>
            <div class="footer-social-profile">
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
            const form = document.querySelector('form');
            const successModal = document.getElementById('success-modal');
            const errorModal = document.getElementById('error-modal');

            if (form) {
                form.addEventListener('submit', function() {
                });
            }

            if (successModal && (("{{ session('status') }}" === "profile_created") || ("{{ session('status') }}" === "profile_updated"))) {
                openModal('success-modal');
                successModal.addEventListener('click', function(event) {
                    if (event.target === successModal) {
                        closeModal('success-modal');
                    }
                });
            }

            if (errorModal && "{{ session('status') }}" === "profile_error") {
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
