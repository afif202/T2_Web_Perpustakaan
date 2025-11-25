<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
<div class="container mt-5">

    <h2 class="mb-4 text-center">Tambah Data Buku</h2>

    <div class="card p-4 shadow-sm">

        <form action="" method="POST">

            <div class="mb-3">
                <label>Judul Buku</label>
                <input type="text" class="form-control" placeholder="Masukkan judul">
            </div>

            <div class="mb-3">
                <label>Penulis</label>
                <input type="text" class="form-control" placeholder="Masukkan penulis">
            </div>

            <div class="mb-3">
                <label>Tahun Terbit</label>
                <input type="number" class="form-control" placeholder="Contoh: 2015">
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <input type="text" class="form-control" placeholder="IT, Novel, Sains, dll">
            </div>

            <div class="mb-3">
                <label>Jumlah Halaman</label>
                <input type="number" class="form-control" placeholder="Contoh: 120">
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>

        </form>

    </div>

</div>
</body>
</html>
