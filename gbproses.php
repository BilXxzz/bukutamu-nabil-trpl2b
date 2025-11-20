<?php
include("koneksi.php");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">

                <?php
                if (!isset($db) || $db->connect_error) {
                    echo '<div class="alert alert-danger" role="alert">
                            <strong>Gagal koneksi!</strong> Koneksi database tidak tersedia.
                          </div>';
                    exit;
                }

                if (isset($_POST['submit'])) { 
                    $nama = $_POST['nama'];
                    $email = $_POST['email'];
                    $komentar = $_POST['komentar'];

                    $sql = "INSERT INTO tamu (nama, email, komentar) VALUES (?, ?, ?)";
                    $stmt = $db->prepare($sql);

                    if ($stmt === false) {
                        echo '<div class="alert alert-danger" role="alert">
                                <strong>Error!</strong> Gagal menyiapkan statement: ' . htmlspecialchars($db->error) . '
                              </div>';
                        exit;
                    }

                    $stmt->bind_param("sss", $nama, $email, $komentar);

                    if ($stmt->execute()) {
                        echo '<div class="alert alert-success" role="alert">
                                <h5 class="mb-2">Terima kasih, <b>' . htmlspecialchars($nama) . '</b>!</h5>
                                Data Anda telah berhasil disimpan ke buku tamu.
                              </div>
                              <a href="index.php" class="btn btn-primary mt-3">Lihat Daftar Tamu</a>';
                    } else {
                        echo '<div class="alert alert-danger" role="alert">
                                <strong>Gagal!</strong> Data tidak berhasil disimpan. (' . htmlspecialchars($stmt->error) . ')
                              </div>';
                    }

                    $stmt->close();

                } else {
                    echo '<div class="alert alert-warning" role="alert">
                            Akses ditolak. Silakan isi formulir terlebih dahulu di 
                            <a href="create.php" class="alert-link">halaman create</a>.
                          </div>';
                }
                ?>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
