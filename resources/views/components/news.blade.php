<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita - Bank Sumselbabel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cs.css') }}">
    <link rel="stylesheet" href="{{ asset('css/news-admin.css') }}">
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

    <main class="main-content">
        <div class="container">
            <!-- Page Header -->
            <div class="page-header">
                <h1>Kelola Berita</h1>
                <button class="btn btn-primary" onclick="showCreateForm()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    Tambah Berita
                </button>
            </div>

            <!-- Success Message -->
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            <!-- News Filter -->
            <div class="filter-section">
                <div class="search-filter">
                    <input type="text" placeholder="Cari berita..." id="searchNews">
                </div>
                <div class="category-filter">
                    <select id="categoryFilter">
                        <option value="">Semua Kategori</option>
                        <option value="pengumuman">Pengumuman</option>
                        <option value="promo">Promo</option>
                        <option value="berita">Berita</option>
                    </select>
                </div>
            </div>

            <!-- News Table -->
            <div class="table-container">
                <table class="news-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="newsTableBody">
                        <!-- Sample Data -->
                        <tr>
                            <td>1</td>
                            <td><div class="news-image"><img src="/placeholder.svg?height=50&width=80" alt="Berita 1"></div></td>
                            <td>Promo Kartu Kredit BSB Prioritas</td>
                            <td><span class="badge badge-promo">Promo</span></td>
                            <td><span class="status published">Dipublikasi</span></td>
                            <td>12 Jun 2024</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view" onclick="viewNews(1)" title="Lihat">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    </button>
                                    <button class="btn-action btn-edit" onclick="editNews(1)" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    </button>
                                    <button class="btn-action btn-delete" onclick="deleteNews(1)" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td><div class="news-image"><img src="/placeholder.svg?height=50&width=80" alt="Berita 2"></div></td>
                            <td>Mobile Banking Bank Sumsel Babel</td>
                            <td><span class="badge badge-berita">Berita</span></td>
                            <td><span class="status draft">Draft</span></td>
                            <td>11 Jun 2024</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view" onclick="viewNews(2)" title="Lihat">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    </button>
                                    <button class="btn-action btn-edit" onclick="editNews(2)" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    </button>
                                    <button class="btn-action btn-delete" onclick="deleteNews(2)" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal for Create/Edit News -->
    <div id="newsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Tambah Berita</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <form id="newsForm" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Judul Berita *</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Kategori *</label>
                        <select id="category" name="category" required>
                            <option value="">Pilih Kategori</option>
                            <option value="pengumuman">Pengumuman</option>
                            <option value="promo">Promo</option>
                            <option value="berita">Berita</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <div class="toggle-switch">
                            <input type="checkbox" id="status" name="is_published">
                            <label for="status" class="toggle-label"></label>
                            <span class="toggle-text">Draft</span>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="image">Gambar Berita *</label>
                    <div class="file-upload">
                        <input type="file" id="image" name="image" accept="image/*" required>
                        <label for="image" class="file-label">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                            Pilih Gambar
                        </label>
                        <div id="imagePreview" class="image-preview"></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="content">Konten Berita *</label>
                    <textarea id="content" name="content" rows="8" required></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal for View News -->
    <div id="viewModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Detail Berita</h2>
                <button class="close-btn" onclick="closeViewModal()">&times;</button>
            </div>
            <div id="viewContent" class="view-content">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>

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
        // Modal Functions
        function showCreateForm() {
            document.getElementById('modalTitle').textContent = 'Tambah Berita';
            document.getElementById('newsForm').reset();
            document.getElementById('imagePreview').innerHTML = '';
            document.getElementById('newsModal').style.display = 'block';
        }

        function editNews(id) {
            document.getElementById('modalTitle').textContent = 'Edit Berita';
            // Load news data here
            document.getElementById('newsModal').style.display = 'block';
        }

        function viewNews(id) {
            // Load news content
            document.getElementById('viewContent').innerHTML = `
                <div class="news-detail">
                    <img src="/placeholder.svg?height=200&width=400" alt="News Image" class="detail-image">
                    <h3>Promo Kartu Kredit BSB Prioritas</h3>
                    <div class="news-meta">
                        <span class="badge badge-promo">Promo</span>
                        <span class="date">12 Jun 2024</span>
                    </div>
                    <div class="content">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    </div>
                </div>
            `;
            document.getElementById('viewModal').style.display = 'block';
        }

        function deleteNews(id) {
            if (confirm('Apakah Anda yakin ingin menghapus berita ini?')) {
                // Delete news logic here
                alert('Berita berhasil dihapus');
            }
        }

        function closeModal() {
            document.getElementById('newsModal').style.display = 'none';
        }

        function closeViewModal() {
            document.getElementById('viewModal').style.display = 'none';
        }

        // Image Preview
        document.getElementById('image').addEventListener('change', function(e) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';
            
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'preview-img';
                    preview.appendChild(img);
                }
                reader.readAsDataURL(this.files[0]);
            }
        });

        // Toggle Status
        document.getElementById('status').addEventListener('change', function() {
            const toggleText = document.querySelector('.toggle-text');
            toggleText.textContent = this.checked ? 'Dipublikasi' : 'Draft';
        });

        // Close modal when clicking outside
        window.onclick = function(event) {
            const newsModal = document.getElementById('newsModal');
            const viewModal = document.getElementById('viewModal');
            if (event.target == newsModal) {
                newsModal.style.display = 'none';
            }
            if (event.target == viewModal) {
                viewModal.style.display = 'none';
            }
        }
    </script>
</body>
</html>