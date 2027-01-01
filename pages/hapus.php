
<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<div class='alert alert-danger'>Permintaan tidak valid.</div>";
    return;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {
    echo "<div class='alert alert-danger'>ID mahasiswa tidak valid.</div>";
    return;
}

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM data_mahasiswa WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);

    echo "<script>
        alert('Data mahasiswa berhasil dihapus.');
        window.location.href = 'index.php?page=home';
    </script>";

    exit;

} else {

    echo "<div class='alert alert-danger'>
        Data mahasiswa gagal dihapus.
    </div>";

}

mysqli_stmt_close($stmt);

?>
