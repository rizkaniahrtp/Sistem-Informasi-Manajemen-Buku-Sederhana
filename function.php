<?php
$conn = mysqli_connect("localhost", "root", "", "simbs");

function query($query){
    global $conn;

	$result = mysqli_query($conn, $query);
	$rows = [];
	while( $row = mysqli_fetch_assoc($result) ) {
		$rows[] = $row;
	}
	return $rows;
}

// ============================================FUNCTION HALAMAN BUKU START============================================

// fungsi untuk menambahkan data buku ke database
function tambah_buku($data){
    global $conn;

    $judul = $data['judul'];
    $penulis = $data['penulis'];
    $penerbit = $data['penerbit'];
    $tahun_terbit = $data['tahun_terbit'];
    $deskripsi = $data['deskripsi'];
    $kategori = $data['id_kategori'];

    $gambar = upload_gambar($judul, $penulis);
    if( !$gambar ) {
        return false;
    }

    $query = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, deskripsi, id_kategori, gambar)
                  VALUES ('$judul', '$penulis', '$penerbit', '$tahun_terbit', '$deskripsi', '$kategori', '$gambar')
                 ";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}

// fungsi untuk menghapus data buku dari database
function hapus_buku($id_buku){
    global $conn;

    $query = "DELETE FROM buku WHERE id_buku = $id_buku";

    $result = mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}


// fungsi untuk mengedit data buku dari database
function edit_buku($data){
    global $conn;

    $id_buku = $data['id_buku'];
    $judul = $data['judul'];
    $penulis = $data['penulis'];  
    $penerbit = $data['penerbit'];
    $tahun_terbit = $data['tahun_terbit'];
    $deskripsi = $data['deskripsi'];
    $kategori = $data['id_kategori'];
    $gambar = upload_gambar($judul, $penulis);
    if( !$gambar ) {
        return false;
    }

    $query = "UPDATE buku SET
                judul = '$judul',
                penulis = '$penulis',
                penerbit = '$penerbit',
                tahun_terbit = '$tahun_terbit',
                deskripsi = '$deskripsi',
                id_kategori = '$kategori',
                gambar = '$gambar'
              WHERE id_buku = $id_buku
             ";

     $result = mysqli_query($conn, $query);
     
     return mysqli_affected_rows($conn); 
}

// fungsi untuk mencari data buku
function search_buku($keyword){
    global $conn;

    $query = "SELECT buku.*, kategori.nama_kategori 
            FROM buku INNER JOIN kategori ON buku.id_kategori = kategori.id_kategori
			WHERE
		    buku.judul LIKE '%$keyword%' OR
		    buku.penulis LIKE '%$keyword%' OR
			buku.penerbit LIKE '%$keyword%' OR
			buku.tahun_terbit LIKE '%$keyword%' OR
            buku.deskripsi LIKE '%$keyword%' OR
            kategori.nama_kategori LIKE '%$keyword%'
			";
	return query($query);
}

// ============================================FUNCTION HALAMAN BUKU END==============================================


// ============================================FUNCTION HALAMAN KATEGORI START============================================

// fungsi untuk menambahkan data kategori ke database
function tambah_kategori($ktgr){
    global $conn;

    $nama_kategori = $ktgr['nama_kategori'];

    $query = "INSERT INTO kategori (nama_kategori)
                  VALUES ('$nama_kategori')
                 ";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}

// fungsi untuk menghapus data kategori dari database
function hapus_kategori($id_kategori){
    global $conn;

    $query = "DELETE FROM kategori WHERE id_kategori = $id_kategori";

    $result = mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}


// fungsi untuk mengedit data kategori dari database
function edit_kategori($ktgr){
    global $conn;

    $id_kategori = $ktgr['id_kategori'];
    $nama_kategori = $ktgr['nama_kategori'];

    $query = "UPDATE kategori SET
                nama_kategori = '$nama_kategori'
              WHERE id_kategori = $id_kategori
             ";

     $result = mysqli_query($conn, $query);
     
     return mysqli_affected_rows($conn); 
}

// fungsi untuk mencari data kategori
function search_kategori($keyword){
    global $conn;

    $query = "SELECT * FROM kategori
            WHERE id_kategori LIKE '%$keyword%' OR
            nama_kategori LIKE '%$keyword%' OR
            tanggal_input LIKE '%$keyword%'
            ORDER BY tanggal_input DESC
			";
	return query($query);
}

// ============================================FUNCTION HALAMAN KATEGORI END==============================================

// fungsi untuk upload gambar
function upload_gambar($judul, $penulis) {

    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    if( $error === 4 ) {
        echo "<script>
                alert('pilih gambar terlebih dahulu!');
              </script>";
        return false;
    }

    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if( !in_array($ekstensiGambar, $ekstensiGambarValid) ) {
        echo "<script>
                alert('yang anda upload bukan gambar!');
              </script>";
        return false;
    }

    if( $ukuranFile > 2000000 ) {
        echo "<script>
                alert('ukuran gambar terlalu besar!');
              </script>";
        return false;
    }

    $namaFileBaru = $judul . "_" . $penulis;
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    return $namaFileBaru;
}

// function register
    function register($data_register){
    global $conn;
 
    $username = strtolower($data_register['username']);
    $email = htmlspecialchars($data_register['email']);
    $password = mysqli_real_escape_string($conn, $data_register['password']);

    $query = mysqli_query($conn, "SELECT username, email FROM user WHERE username = '$username' OR email = '$email'");

    $result = mysqli_fetch_assoc($query);
    if($result != NULL){
        return "Username atau email sudah terdaftar, gunakan yang lain";
    }

    if(strlen($data_register['password']) < 8){
        return "Password harus mengandung minimal 8 karakter";
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO user (id_user, username, email, password) VALUES('', '$username', '$email', '$password')");
    return true;
}

// function login
function login($data){
    global $conn;


    $username = $data['username'];
    $password = $data['password'];

    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);

        if(password_verify($password, $row["password"])) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            return true;
        } else {
            return "Password salah!";
        }
    } else {
        return "Username salah!"; 
    }  
}
?>