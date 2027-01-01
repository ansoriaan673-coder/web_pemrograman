<?php
include "koneksi.php";

$page = isset($_GET['page']) ? $_GET["page"] : 'home';

$halaman_allowed = array(
    'home',
    'tentang',
    'kontak',
    'show',
    'create',
    'edit',
    'hapus',
);
 
$is_valid_page = in_array($page, $halaman_allowed, true) && file_exists("pages/$page.php");
$titles = array(
    'home' => 'Beranda',
    'tentang' => 'Tentang',
    'kontak' => 'Kontak',
    'show' => 'Show',
    'create' => 'Tambah',
);

if (!$is_valid_page) {
    http_response_code(404);
    $content_file = 'pages/404.php';
    $page_title = 'Halaman Tidak Ditemukan';
} else {
    $content_file = "pages/$page.php";
    $page_title = $titles[$page];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?> | Web dasar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<header class="sticky-top">
    <nav class="navbar navbar-expand-lg bg-1 border-bottom" aria-label="Navigasi utama">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Web Dasar</a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMain"
                    aria-controls="navbarMain"
                    aria-expanded="false"
                    aria-label="Tampilkan navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                    <ul class="navbar-nav ms-auto gap-1">
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($is_valid_page && $page == 'home') ? 'active' : ''; ?>" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($is_valid_page && $page == 'tentang') ? 'active' : ''; ?>" href="index.php?page=tentang">Tentang</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($is_valid_page && $page == 'kontak') ? 'active' : ''; ?>" href="index.php?page=kontak">Kontak</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($is_valid_page && $page == 'create') ? 'active' : ''; ?>" href="index.php?page=create">Tambah</a>
                        </li>
                    </ul>
            </div>
        </div>
    </nav>
</header>
<main class="flex-grow-1 py-5 my-5">

    <div class="container">
        <?php include($content_file); ?>
    </div>

</main>

<footer class="bg-1 border-top py-4 mt-auto">
    <div class="container">
        <div class="row">
        <div class="col-12 col-md-5">
        <h2 class="h6 fw-bold mb-2">Web Dasar</h2>
        <p class="small text-secondary mb-0"> &copy; 2024 Web Dasar. Website dasar sederhana berbasis PHP dan Bootstrap dengan struktur layout yang terdiri atas beberapa halaman.</p>
        </div>

        <div class="col-6 col-md-3">
            <h2 class="h6 fw-bold mb-2"> Navigasi</h2>
            <ul class="list-unstyled d-flex flex-column gap-1 mb-0 small">
                <li><a class="footer-link" href="index.php">Home</a></li>
                <li><a class="footer-link" href="index.php?page=tentang">Tentang</a></li>
                <li><a class="footer-link" href="index.php?page=kontak">Kontak</a></li>
                <li><a class="footer-link" href="index.php?page=tambah">Tambah</a></li>
            </ul>
        </div> 

        <div class="col-6 col-md-4">
            <h2 class="h6 fw-bold mb-2"> Informasi</h2>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small text-secondary"> 
                <li>Pemograman Web Dasar</li>
                <li>Email: info@webdasar.local</li>
                <li>Madura, Indonesia</li>
            </ul>
        </div>
        </div>
    </div>
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 pt-3 small text-secondary">
            <span>&copy; <?php echo date('Y'); ?> Web Dasar. All rights reserved.</span>
            <span>Dibuat dengan PHP dan Bootstrap</span>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>