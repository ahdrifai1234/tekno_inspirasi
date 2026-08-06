<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin Panel - TeknoInspirasi'); ?></title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Summernote Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        /* Styling Sidebar */
        #sidebar {
            width: 260px;
            min-height: 100vh;
            background: #212529;
            color: #fff;
            transition: all 0.3s ease;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }
        #sidebar .sidebar-brand {
            padding: 20px;
            font-size: 1.2rem;
            font-weight: bold;
            background: #1a1e21;
            letter-spacing: 0.5px;
        }
        #sidebar .nav-link {
            color: #adb5bd;
            padding: 12px 20px;
            margin: 4px 10px;
            border-radius: 6px;
            transition: all 0.2s;
        }
        #sidebar .nav-link:hover, 
        #sidebar .nav-link.active {
            color: #fff;
            background-color: #0d6efd;
        }
        /* Wrapper Konten Utama */
        #content-wrapper {
            margin-left: 260px;
            width: calc(100% - 260px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }
        /* Topbar Atas */
        .admin-topbar {
            height: 60px;
            background: #fff;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }
        /* Kelas untuk Toggle Sidebar */
        body.sidebar-toggled #sidebar {
            margin-left: -260px;
        }
        body.sidebar-toggled #content-wrapper {
            margin-left: 0;
            width: 100%;
        }
        /* Responsif otomatis di HP */
        @media (max-width: 991.98px) {
            #sidebar {
                margin-left: -260px;
            }
            body.sidebar-toggled #sidebar {
                margin-left: 0;
            }
            #content-wrapper {
                margin-left: 0;
                width: 100%;
            }
            body.sidebar-toggled #content-wrapper {
                margin-left: 0;
                width: 100%;
            }
        }
        /* Summernote Styling */
        .note-editor.note-frame {
            border: 1px solid #ced4da !important;
            border-radius: 0.375rem !important;
        }
    </style>
</head>
<body>

    <!-- SIDEBAR KIRI -->
    <nav id="sidebar">
        <div class="sidebar-brand d-flex align-items-center text-white">
            <i class="fas fa-shield-alt text-primary me-2"></i> Tekno<span class="text-primary">Admin</span>
        </div>
        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a class="nav-link <?= (uri_string() == 'admin/dashboard') ? 'active' : ''; ?>" href="/admin/dashboard">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (strpos(uri_string(), 'admin/artikel') !== false) ? 'active' : ''; ?>" href="/admin/artikel">
                    <i class="fas fa-newspaper me-2"></i> Kelola Artikel
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (strpos(uri_string(), 'admin/kategori') !== false) ? 'active' : ''; ?>" href="/admin/kategori">
                    <i class="fas fa-tags me-2"></i> Kategori
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (strpos(uri_string(), '/tentang') !== false) ? 'active' : ''; ?>" href="/tentang">
                    <i class="fas fa-info-circle me-2"></i> Tentang
                </a>
            </li>
        </ul>
    </nav>

    <!-- WRAPPER KONTEN UTAMA DI KANAN -->
    <div id="content-wrapper">
        
        <!-- Topbar Atas dengan Tombol Toggle -->
        <div class="admin-topbar shadow-sm">
            <!-- Tombol Toggle Sidebar -->
            <button class="btn btn-light border btn-sm" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Informasi User & Logout -->
            <div class="d-flex align-items-center">
                <span class="me-3 text-secondary small fw-semibold"><i class="fas fa-user-circle me-1"></i> Administrator</span>
                <a href="/logout" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            </div>
        </div>

        <!-- Bagian Konten yang Berubah-ubah -->
        <main class="flex-grow-1 p-4">
            <?= $this->renderSection('content'); ?>
        </main>

        <!-- Footer Admin -->
        <footer class="bg-white text-center text-muted py-3 border-top mt-auto">
            <small>&copy; <?= date('Y'); ?> <strong>TeknoInspirasi</strong> Panel Administrator.</small>
        </footer>

    </div>

    <!-- Script Pendukung & Fungsi Toggle Sidebar -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Summernote Lite -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    
    <script>
        // Skrip untuk mengontrol buka-tutup sidebar
        document.getElementById('sidebarToggle').addEventListener('click', function () {
            document.body.classList.toggle('sidebar-toggled');
        });
    </script>
    <!-- Script jQuery & Summernote -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <script>
        $('#summernote').summernote({
            placeholder: 'Tulis isi artikel teknologi di sini...',
            tabsize: 2,
            height: 300
        });
    </script>
</body>
</html>