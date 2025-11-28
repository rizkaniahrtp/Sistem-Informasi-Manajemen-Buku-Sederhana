<?php
    session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }
    
    require("function.php");

    $id_buku = $_GET['id_buku'];

    $buku = query("SELECT * FROM buku WHERE id_buku = $id_buku")[0];
    $kategori = query("SELECT * FROM kategori");

    
    if(isset($_POST['tombol_submit'])){
        if(edit_buku($_POST) > 0){
            echo "
                <script>
                    alert('Data berhasil diubah di database!');
                    document.location.href = 'index_buku.php';
                </script>
            ";
        }else{
            echo "
                <script>
                    alert('Data gagal diubah di database!');
                    document.location.href = 'index_buku.php';
                </script>
            ";
        }

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        body {
            background-color: #f8f2e9;
            color: #4a3f35;
            font-family: 'Segoe UI';
        }
        .navbar {
            background-color: #a07843b8;
        }
        .navbar-brand {
            color: #4a3f35 !important;
            font-weight: 700;
            font-size: 20px;
        }
        .navbar .nav-link {
            color: #4a3f35 !important;
            font-weight: 600;
        }
        .dropdown-menu {
            background-color: #f5e9d4 !important;
            border: 1px solid #d2b48c;
        }
        .btn-info,
        .btn-primary {
            background-color: #a07843b8 !important;
            border-color: #c89f72 !important;
            color: #4a3f35 !important;
        }
        .btn-info:hover,
        .btn-primary:hover {
            background-color: #8e6839 !important;
            border-color: #b48960 !important;
        }
        .btn-info:focus,
        .btn-primary:focus {
            box-shadow: 0 0 4px rgba(180, 137, 96, 0.5) !important;
        }
        .table-responsive {
            background-color: #f8f2e9;
            padding: 16px;
            border-radius: 14px;
        }
        table tr th {
            background-color: #a07843b8 !important;
            color: #4a3f35 !important;
        }
        .table-hover tbody tr:hover {
            background-color: #f9eddbff !important;
        }
        .form-control {
            background-color: #f8f2e9 !important;
            border-color: #d2b48c !important;
        }
        .form-control:focus {
            border-color: #b48960 !important;
            box-shadow: 0 0 6px rgba(180, 137, 96, 0.5) !important;
        }
        .pagination .page-item .page-link {
            background-color: #f3e7d3 !important;
            border-color: #4a3f35 !important;
            color: #4a3f35 !important;
        }
        .pagination .page-item.active .page-link {
            background-color: #a07843b8 !important;
        }
        a {
            color: #8b5e3c !important;
            font-weight: 500;
        }
        a:hover {
            color: #5f3f28 !important;
        }
        select.form-select {
            background-color: #f8f2e9 !important;
            border-color: #c89f72 !important;
        }
        select.form-select:focus {
            box-shadow: 0 0 6px rgba(180, 137, 96, 0.5)  !important;
        }
    </style>
</head>
<body>

    <!-- NAVBAR SECTION START  -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand text-black fw-bold" href="#">SIMBS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                <a class="nav-link active text-black fw-bold" aria-current="page" href="index_buku.php">Data Buku</a>
                </li>
                <li class="nav-item">
                <a class="nav-link text-black" href="index_kategori.php">Data Kategori</a>
                </li>
            </ul>
            </div>

            <!-- DROPDOWN USER START-->
             <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-bold text-black" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <?= $_SESSION['username']?>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><?= $_SESSION['username']?></a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="logout.php">Logout</a>
                        </li>
                    </ul>
                </li>
            </ul>
            <!-- DROPDOWN USER END -->   

        </div>
    </nav>
    <!-- NAVBAR SECTION END  -->
   
    <div class="mt-4 container">
        <div class="row">
            <h1 class="mb-2">Edit Data Buku</h1>
            <a href="index_buku.php" class="mb-2">Kembali</a>
            <div class="col-md-6">
                <form action="" method="POST" enctype="multipart/form-data">
                    <!-- input text bayangan -->
                    <input type="hidden" class="form-control" name="id_buku" id="id_buku" value="<?= $buku['id_buku'] ?>" autocomplete="off">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul</label>
                        <input type="text" class="form-control" name="judul" id="judul" value="<?= $buku['judul'] ?>" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Penulis</label>
                        <input type="text" class="form-control" name="penulis" id="penulis" value="<?= $buku['penulis'] ?>" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Penerbit</label>
                        <input type="text" class="form-control" name="penerbit" id="penerbit" value="<?= $buku['penerbit'] ?>" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tahun terbit</label>
                        <input type="number" class="form-control" name="tahun_terbit" id="tahun_terbit" value="<?= $buku['tahun_terbit'] ?>" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" id="deskripsi" autocomplete="off" required><?= $buku['deskripsi'] ?></textarea>
                    </div>

                    <div class="mb-3">
                            <label for="id_kategori" class="form-label">Kategori</label>
                            <select name="id_kategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($kategori as $ktgr): ?>
                                    <option value="<?= $ktgr['id_kategori']; ?>"
                                        <?= ($ktgr['id_kategori'] == $buku['id_kategori']) ? 'selected' : '' ?>>
                                        <?= $ktgr['nama_kategori']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Gambar</label>
                        <input type="file" class="form-control" name="gambar" id="gambar" required>
                    </div>
                    <div class="mb-3">
                        <button type="submit" name="tombol_submit" class="btn-sm btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>