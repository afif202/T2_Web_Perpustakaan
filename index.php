<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4 text-center">Daftar Buku Perpustakaan</h2>

    <a href="create.php" class="btn btn-primary mb-3">+ Tambah Buku</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tahun</th>
                <th>Kategori</th>
                <th>Halaman</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Pemrograman Fundamental</td>
                <td>AAAA</td>
                <td>2015</td>
                <td>IT</td>
                <td>100</td>
                <td>
                    <a class="btn btn-warning btn-sm">Edit</a>
                    <a class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>

            <tr>
                <td>2</td>
                <td>Struktur Data</td>
                <td>BBBB</td>
                <td>2016</td>
                <td>IT</td>
                <td>120</td>
                <td>
                    <a class="btn btn-warning btn-sm">Edit</a>
                    <a class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
        </tbody>

    </table>
</div>

</body>
</html>
