
<?php
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama_depan = isset($_POST['nama_depan']) ? trim($_POST['nama_depan']) : '';
    $nama_belakang = isset($_POST['nama_belakang']) ? trim($_POST['nama_belakang']) : '';
    $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
    $prodi_id = isset($_POST['prodi_id']) ? (int) $_POST['prodi_id'] : 0;

    if (
        $nama_depan === '' ||
        $nama_belakang === '' ||
        !in_array($gender, ['L', 'P'], true) ||
        $prodi_id <= 0
    ) {

        $error = 'Lengkapi semua data dengan benar.';

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO data_mahasiswa
            (nama_depan, nama_belakang, gender, prodi_id)
            VALUES (?, ?, ?, ?)"
        );

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                'sssi',
                $nama_depan,
                $nama_belakang,
                $gender,
                $prodi_id
            );

            if (mysqli_stmt_execute($stmt)) {
                $success = 'Data mahasiswa berhasil ditambahkan.';
            } else {
                $error = 'Data mahasiswa gagal ditambahkan: ' .
                    mysqli_stmt_error($stmt);
            }

            mysqli_stmt_close($stmt);

        } else {
            $error = 'Query database gagal diproses: ' .
                mysqli_error($conn);
        }
    }
}
?>

<section aria-label="Fitur utama">
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card card-primary card-outline mb-4">

                <?php if ($error !== '') : ?>
                    <div class="alert alert-danger m-3 mb-0">
                        <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <?php if ($success !== '') : ?>
                    <div class="alert alert-success m-3 mb-0">
                        <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="index.php?page=create">

                    <div class="card-body">

                        <div class="mb-3">
                            <label for="nama_depan" class="form-label">
                                Nama Depan
                            </label>

                            <input
                                type="text"
                                name="nama_depan"
                                class="form-control"
                                id="nama_depan"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="nama_belakang" class="form-label">
                                Nama Belakang
                            </label>

                            <input
                                type="text"
                                name="nama_belakang"
                                class="form-control"
                                id="nama_belakang"
                                required
                            >
                        </div>

                        <div class="input-group mb-3">
                            <select
                                class="form-control"
                                name="gender"
                                id="jk"
                                required
                            >
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="prodi_id" class="form-label">
                                Program Studi
                            </label>

                            <select
                                class="form-control"
                                name="prodi_id"
                                id="prodi_id"
                                required
                            >
                                <option value="">Pilih Program Studi</option>

                                <?php
                                $prodi_query = mysqli_query(
                                    $conn,
                                    "SELECT * FROM table_prodi ORDER BY nama_prodi ASC"
                                );

                                while ($prodi = mysqli_fetch_assoc($prodi_query)) :
                                ?>

                                    <option value="<?php echo $prodi['id']; ?>">
                                        <?php echo htmlspecialchars(
                                            $prodi['nama_prodi'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>
                                    </option>

                                <?php endwhile; ?>

                            </select>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button
                            type="submit"
                            name="submit"
                            class="btn btn-primary"
                        >
                            Tambah
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</section>
