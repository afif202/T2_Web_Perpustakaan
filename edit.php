<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<nav class="navbar navbar-custom p-3 mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold">📚 Sistem Perpustakaan</span>
    </div>
</nav>

<div class="container">

    <h2 class="page-title mb-4">Edit Buku</h2>

    <div class="card-clean">

        <form>
            <div class="mb-3">
                <label class="form-label">Judul Buku</label>
                <input type="text" class="form-control" value="Pemrograman Fundamental">
            </div>

            <div class="mb-3">
                <label class="form-label">Penulis</label>
                <input type="text" class="form-control" value="AAAA">
            </div>

            <div class="mb-3">
                <label class="form-label">Tahun Terbit</label>
                <input type="number" class="form-control" value="2015">
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" class="form-control" value="IT">
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Halaman</label>
                <input type="number" class="form-control" value="100">
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>

        </form>

    </div>

</div>

</body>
</html>
