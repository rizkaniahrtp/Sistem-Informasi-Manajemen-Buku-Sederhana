<?php

    session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }

    require("function.php");

    $jumlahDataPerHalaman = 5;
    $halamanAktif = ( isset($_GET["halaman"]) ) ? $_GET["halaman"] : 1;
    $awalData = ( $jumlahDataPerHalaman * $halamanAktif ) - $jumlahDataPerHalaman;

    $keyword = "";
    
    if(isset($_GET['keyword']) && $_GET['keyword'] != ''){
        $keyword = $_GET['keyword'];

        $jumlahData = count(search_kategori($keyword));
        $jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);

        $query = "SELECT * FROM kategori
            WHERE id_kategori LIKE '%$keyword%' OR
            nama_kategori LIKE '%$keyword%' OR
            tanggal_input LIKE '%$keyword%'
            ORDER BY tanggal_input DESC
            LIMIT $awalData, $jumlahDataPerHalaman
		";
        $kategori = query($query);
    } else{        
        $jumlahData = count(query("SELECT * FROM kategori"));
        $jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
        $kategori = query("SELECT * FROM kategori ORDER BY tanggal_input DESC LIMIT $awalData, $jumlahDataPerHalaman");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta ch arset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Manajemen Buku Sederhana</title>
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
                <a class="nav-link text-black" aria-current="page" href="index_buku.php">Data Buku</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active text-black fw-bold" href="index_kategori.php">Data Kategori</a>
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
   
    <!-- CONTENT SECTION START -->
    <section class="mt-4">
        <div class="container">
            <h1>Data Kategori</h1>

            <div class="d-flex justify-content-between align-items-center">
                <a href="tambah_kategori.php">
                    <button class="mb-3 btn-sm btn-info">Tambah Data</button>
                </a>

                <form class="mb-3" action="" method="GET">
                    <div class="input-group">
                        <input type="text" class="form-control" name="keyword" placeholder="Cari..." autocomplete="off">
                        <button class="btn btn-info" type="submit" name="tombol_search">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
            
            <table class="table table-striped table-hover align-middle text-center">
              <tr>
                <th>No.</th>
                <th>ID Kategori</th>
                <th>Nama Kategori</th>
                <th>Tanggal Input</th>
                <th>Aksi</th>
              </tr>
              <?php $no=1; ?>
            <?php foreach($kategori as $ktgr): ?>
              <tr>
                <td> <?= $no; ?> </td>
                <td> <?= $ktgr['id_kategori']?></td>
                <td> <?= $ktgr['nama_kategori'] ?> </td>
                <td> <?= date('d-m-Y', strtotime($ktgr['tanggal_input']))?></td>
                <td>
                    <a href="edit_kategori.php?id_kategori=<?= $ktgr['id_kategori']; ?>">
                      <button class="btn-sm btn btn-success">Edit</button>
                    </a>
                    <a href="hapus_kategori.php?id_kategori=<?= $ktgr['id_kategori'] ?>">
                        <button class="btn-sm btn btn-danger">Hapus</button>
                    </a>
                </td>
            </tr>
            <?php $no++; ?>
            <?php endforeach; ?>
            </table>

            <!-- PAGINATION SECTION START -->
            <nav aria-label="Page navigation example" class="d-flex justify-content-center">
                <ul class="pagination">
                <!-- Tombol Previous -->
                     <?php if ($halamanAktif > 1) : ?>
                         <li class="page-item">
                            <a class="page-link" href="?halaman=<?= $halamanAktif - 1; ?>">&laquo;</a>
                        </li>
                    <?php endif; ?>

                    <!-- Daftar halaman -->
                    <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
                        <?php if ($i == $halamanAktif) : ?>
                            <li class="page-item active">
                                <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                            </li>
                        <?php else : ?>
                            <li class="page-item">
                                <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                            </li>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <!-- Tombol Next -->
                    <?php if ($halamanAktif < $jumlahHalaman) : ?>
                        <li class="page-item">
                            <a class="page-link" href="?halaman=<?= $halamanAktif + 1; ?>">&raquo;</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <!-- PAGINATION SECTION END -->

        </div>
    </section>
    <!-- CONTENT SECTION END -->


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>