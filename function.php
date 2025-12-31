<?php
// koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "data_produk");

function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while( $row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;
}

// fungsi untuk menambahkan data
function tambah_data($produk){
    global $conn;

    $nama_produk = $produk['nama_produk'];
    $deskripsi = $produk['deskripsi'];
    $harga = $produk['harga'];
    $stok = $produk['stok'];
    $gambar = $produk['gambar'];
    $kategori = $produk['kategori'];

    $query = "INSERT INTO produk (nama_produk, deskripsi, harga, stok, gambar, kategori)
              VALUES ('$nama_produk', '$deskripsi', '$harga', '$stok', '$gambar', '$kategori')
             ";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// fungsi untuk menghapus data di database
function hapus_data($id_produk){
    global $conn;

    $query = "DELETE FROM produk WHERE id_produk = $id_produk";

    $result = mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// fungsi untuk mengedit data
function edit_data($produk){
    global $conn;

    $id_produk = $produk['id_produk'];
    $nama_produk = $produk['nama_produk'];
    $deskripsi = $produk['deskripsi'];
    $harga = $produk['harga'];
    $stok = $produk['stok'];
    $gambar = $produk['gambar'];
    $kategori = $produk['kategori'];


    $query = "UPDATE produk SET
                nama_produk = '$nama_produk',
                deskripsi = '$deskripsi',
                harga = '$harga',
                stok = '$stok',
                gambar = '$gambar',
                kategori = '$kategori'             
              WHERE id_produk = $id_produk
             ";

    
    $result = mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
     
}

// function untuk mencari data
function search_data($keyword){
    global $conn;

    $query = "SELECT * FROM produk
			  WHERE
                nama_produk LIKE '%$keyword%' OR
			    deskripsi LIKE '%$keyword%' OR
                harga LIKE '%$keyword%' OR
                stok LIKE '%$keyword%' OR
                tanggal_input LIKE '%$keyword%' OR                         
                kategori LIKE '%$keyword%'
                ORDER BY tanggal_input DESC
			";
	return query($query);
}
?>
