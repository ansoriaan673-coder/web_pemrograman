<section class="hero-section p-4 p-md-5 p-mb-4 bg-1 border rounded-3 shadow-sm">
    <div class="d-flex flex-wrap gap-2">
        <div>
            <h1 class="fw-bold">Data Mahasiswa</h1>

            <p class="lead text-secondary mb-0">Selamat datang di website Data Mahasiswa.</p>
        </div> 

        <div>
            <a href="index.php?page=kontak" class="btn-outline">Hubungi Kami </a>

        </div>

    </div>
</section>
<section aria-label="fitur utama">
    <div class="row g-4">
        <div class="col-12">
            <table class="table">
                <tr>
                    <th>Nama Depan</th>
                    <th>Nama Belakang</th>
                    <th>Aksi</th>
                </tr>

                <?php

                $query = mysqli_query($conn, "SELECT * FROM data_mahasiswa");
                while ($row = mysqli_fetch_assoc($query)) {
                    ?>

                    <tr> 
                        <td><?php echo htmlspecialchars($row['nama_depan']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_belakang']); ?></td>
                        <td>
                            <a href="index.php?page=show&id=<?php echo $row['id']; ?>"
                            class="btn btn-info btn-sm">
                             Show
                            </a>

                            <a href="index.php?page=edit&id=<?php echo $row['id']; ?>"
                            class="btn btn-warning btn-sm">
                             Edit
                            </a>

                            <form method="POST"
                                action="index.php?page=hapus"
                                style="display:inline;"
                                onsubmit="return confirm('Yakin ingin menghapus data ini?');">

                            <input type="hidden" name="id"
                                value="<?php echo $row['id']; ?>">

                            <button type="submit" class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                    </tr>
                    <?php
                }
                ?>
            </table>
        </div>
    </section>