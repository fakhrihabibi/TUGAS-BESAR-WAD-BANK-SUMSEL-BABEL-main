<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Data Diri | Bank Sumsel Babel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/validasi_data_diri.css') }}">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <a href="/dashboard"><img src="{{ asset('images/logo2.png') }}" alt="Bank Sumsel Babel Logo"></a>
                </div>
            </div>
        </nav>
    </header>

    <main class="main-content">
        <aside class="sidebar">
            <div class="sidebar-profile">
                <img src="{{ asset('images/pp.png') }}" alt="User Profile Image">
                <p>{{ Auth::guard('employee')->user()->name }}</p>
            </div>
            <nav class="sidebar-menu">
                <ul>
                    <li><a href="{{ route('validasi.data.diri') }}" class="active">Validasi Data Diri</a></li>
                    <li><a href="{{ route('validasi.formulir') }}">Validasi Formulir</a></li>
                    <li><a href="{{ route('users.index') }}">Data User</a></li>
                    <li><a href="{{ route('faq.index') }}">Data FAQ</a></li>
                    <li><a href="{{ route('berita.index') }}">Data Berita</a></li>
                </ul>
            </nav>
        </aside>

        <section class="content-area">
            <h2>Validasi Data Customer</h2>
            <div class="data-table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Customer</th>
                            <th>Tanggal Input Data Diri</th>
                            <th>Tanggal Validasi Data Diri</th>
                            <th>Status</th>
                            <th>Aksi</th> 
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($user->created_at)->translatedFormat('d F Y') }}</td>
                            <td>{{ $user->validated_at ? \Carbon\Carbon::parse($user->validated_at)->translatedFormat('d F Y') : 'Belum divalidasi' }}</td>
                            <td class="status-check">
                                @if($user->validated_at)
                                    <i class="fas fa-check-circle"></i>
                                @else
                                    <i class="fas fa-clock"></i>
                                @endif
                            </td>
                            <td class="action-btn">
                                <form action="{{ route('user.delete', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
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
</body>
</html> 