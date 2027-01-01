<?php
$error = '';
$success = '';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    $error = 'ID mahasiswa tidak valid.';
} else {
    $stmt = mysqli_prepare($conn, "SELECT nama_depan, nama_belakang, gender FROM data_mahasiswa WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$row) {
        $error = 'Data mahasiswa tidak ditemukan.';
    } else {
        $nama_depan = $row['nama_depan'];
        $nama_belakang = $row['nama_belakang'];
        $gender = $row['gender'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama_depan = isset($_POST['nama_depan']) ? trim($_POST['nama_depan']) : '';
            $nama_belakang = isset($_POST['nama_belakang']) ? trim($_POST['nama_belakang']) : '';
            $gender = isset($_POST['gender']) ? $_POST['gender'] : '';

            if ($nama_depan === '' || $nama_belakang === '' || !in_array($gender, ['L', 'P'], true)) {
                $error = 'Lengkapi semua data dengan benar.';
            } else {
                $update = mysqli_prepare(
                    $conn,
                    "UPDATE data_mahasiswa SET nama_depan = ?, nama_belakang = ?, gender = ? WHERE id = ?"
                );
                mysqli_stmt_bind_param($update, 'sssi', $nama_depan, $nama_belakang, $gender, $id);

                if (mysqli_stmt_execute($update)) {
                    $success = 'Data mahasiswa berhasil diperbarui.';
                } else {
                    $error = 'Data mahasiswa gagal diperbarui.';
                }
                mysqli_stmt_close($update);
            }
        }
    }
}
?>

<section aria-label="Edit mahasiswa">
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card card-primary card-outline mb-4">
                <?php if ($error !== '') : ?>
                    <div class="alert alert-danger m-3 mb-0"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success !== '') : ?>
                    <div class="alert alert-success m-3 mb-0"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <?php if (!$error || isset($row)) : ?>
                    <form method="POST" action="index.php?page=edit&id=<?php echo $id; ?>">
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="nama_depan" class="form-label">Nama Depan</label>
                                <input type="text" name="nama_depan" class="form-control" id="nama_depan"
                                       value="<?php echo htmlspecialchars($nama_depan); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="nama_belakang" class="form-label">Nama Belakang</label>
                                <input type="text" name="nama_belakang" class="form-control" id="nama_belakang"
                                       value="<?php echo htmlspecialchars($nama_belakang); ?>" required>
                            </div>
                            <div class="input-group mb-3">
                                <select class="form-control" name="gender" id="jk" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" <?php echo $gender === 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                                    <option value="P" <?php echo $gender === 'P' ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-footer d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="index.php?page=show&id=<?php echo $id; ?>" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                <?php else : ?>
                    <div class="card-body">
                        <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>