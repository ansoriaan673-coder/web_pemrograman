
<div class="mb-4">
    <h2 class="fw-bold mb-2">Detail Mahasiswa.</h2>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="card h-100 shadow-sm">

            <?php
            $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

           $stmt = mysqli_prepare(
                $conn,
                "SELECT 
                    data_mahasiswa.*,
                    table_prodi.nama_prodi
                FROM data_mahasiswa
                LEFT JOIN table_prodi
                    ON data_mahasiswa.prodi_id = table_prodi.id
                WHERE data_mahasiswa.id = ?"
            );

            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);

            if (!$row) {
                echo "<p class='p-3'>Data Mahasiswa Tidak Ditemukan</p>";
            } else {
            ?>

                <div class="card-header fw-bold">
                    Ringkasan Data Mahasiswa
                </div>

                <ul class="list-group list-group-flush">

                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-secondary">Nama Lengkap</span>

                        <span class="fw-semibold">
                            <?php
                            echo htmlspecialchars(
                                $row['nama_depan'] . ' ' . $row['nama_belakang'],
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>
                        </span>
                    </li>

                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-secondary">Jenis Kelamin</span>

                        <span class="fw-semibold">
                            <?php
                            echo ($row['gender'] === 'L')
                                ? 'Laki-laki'
                                : (($row['gender'] === 'P') ? 'Perempuan' : '-');
                            ?>
                        </span>
                    </li>

                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-secondary">Program Studi</span>

                        <span class="fw-semibold">
                            <?php
                            echo htmlspecialchars(
                                $row['nama_prodi'] ?? '-',
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>
                        </span>
                    </li>

                </ul>

            <?php } ?>

        </div>
    </div>
</div>
