<?php
include("koneksi.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Jalankan query hapus
    $query = mysqli_query($db, "DELETE FROM tamu WHERE id='$id'");

    if ($query) {
        echo "<script>
                alert('Data berhasil dihapus!');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data!');
                window.location='index.php';
              </script>";
    }
} else {
    echo "<script>
            alert('ID tidak ditemukan!');
            window.location='index.php';
          </script>";
}
?>
