
<?php

$pesan_terkirim = false;
$pesan_error = '';
$nama_aman = '';
$email_aman = '';
$pesan_aman = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $pesan = isset($_POST['pesan']) ? trim($_POST['pesan']) : '';

    $nama_aman = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
    $email_aman = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $pesan_aman = htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8');

    if ($nama === '' || $email === '' || $pesan === '') {

        $pesan_error = 'Harap lengkapi semua kolom sebelum mengirim pesan.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan_error = 'Alamat email tidak valid.';

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO pesan_kontak (nama, email, pesan) VALUES (?, ?, ?)"
        );

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, 'sss', $nama, $email, $pesan);

            if (mysqli_stmt_execute($stmt)) {
                $pesan_terkirim = true;

                $nama_aman = '';
                $email_aman = '';
                $pesan_aman = '';

            } else {
                $pesan_error = 'Pesan gagal disimpan ke database.';
            }

            mysqli_stmt_close($stmt);

        } else {
            $pesan_error = 'Terjadi kesalahan saat menyiapkan penyimpanan pesan.';
        }
    }
}
?>

<div class="mb-4">
    <h2 class="fw-bold mb-2">Kontak</h2>
    <p class="text-secondary">
        Silakan isi formulir di bawah ini untuk menghubungi kami.
    </p>
</div>

<?php if ($pesan_terkirim) : ?>
    <div class="alert alert-success">
        Terima kasih, pesan berhasil disimpan.
    </div>

<?php elseif ($pesan_error !== '') : ?>
    <div class="alert alert-danger">
        <?php echo htmlspecialchars($pesan_error, ENT_QUOTES, 'UTF-8'); ?>
    </div>
<?php endif; ?>

<div class="row g-4">

    <div class="col-12 col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">

                <h2 class="card-title fw-bold mb-3">Kirim Pesan</h2>

                <form method="post" action="index.php?page=kontak">

                    <div class="mb-3">
                        <label for="nama" class="form-label">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="nama"
                            name="nama"
                            value="<?php echo $nama_aman; ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Alamat Email
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            value="<?php echo $email_aman; ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="pesan" class="form-label">
                            Pesan
                        </label>

                        <textarea
                            class="form-control"
                            id="pesan"
                            name="pesan"
                            rows="4"
                            placeholder="Tulis pesan Anda di sini..."
                            required
                        ><?php echo $pesan_aman; ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Kirim Pesan
                    </button>

                </form>

            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card h-100 shadow-sm">
            <div class="card-body">

                <h2 class="card-title fw-bold mb-3">
                    Informasi Kontak
                </h2>

                <ul class="list-unstyled">
                    <li class="mb-2">
                        Website: Web Dasar
                    </li>

                    <li class="mb-2">
                        Email: info@webdasar.local
                    </li>

                    <li class="mb-2">
                        Lokasi: Madura, Jawa Timur
                    </li>
                </ul>

            </div>
        </div>
    </div>

</div>
