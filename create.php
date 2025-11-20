<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku Tamu</title>
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
        rel="stylesheet" 
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
        crossorigin="anonymous">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-primary text-white text-center rounded-top-4">
                        <h4 class="m-0">📖 Buku Tamu</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="gbproses.php">
                            <div class="mb-3">
                                <label for="nama" class="form-label fw-bold">Nama</label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="contoh@email.com" required>
                            </div>

                            <div class="mb-3">
                                <label for="komentar" class="form-label fw-bold">Komentar</label>
                                <textarea class="form-control" id="komentar" name="komentar" rows="4" placeholder="Tulis komentar Anda..." required></textarea>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="index.php" class="btn btn-secondary">← Kembali</a>
                                <div>
                                    <button type="reset" class="btn btn-warning text-white me-2">Reset</button>
                                    <button type="submit" name="submit" class="btn btn-success">Kirim</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center text-muted small">
                        &copy; <?php echo date('Y'); ?> Buku Tamu — by BillXz
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
