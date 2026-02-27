<?php
$conn = mysqli_connect("localhost", "root", "", "kasir");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function tambah($data) {
    global $conn;
    
    // Ambil data dari form (Pastikan kunci array huruf kecil semua)
    $produk = htmlspecialchars($data["produk"]);
    $harga = htmlspecialchars($data["harga"]);
    $jumlah = htmlspecialchars($data["jumlah"]);

    // ambil data gambar
    $namaFile = $_FILES['gambar']['name'];
    $tmpName  = $_FILES['gambar']['tmp_name'];

    // pindahkan file ke folder img
    move_uploaded_file($tmpName, 'img/' . $namaFile);

    // Query INSERT: Menyebutkan kolom dan menggunakan variabel yang sudah didefinisikan
    $query = "INSERT INTO transaksi (produk, harga, jumlah, gambar) 
              VALUES ('$produk', '$harga', '$jumlah', '$namaFile')";
    
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);


}

function hapus($id) {
    global $conn;
    mysqli_query($conn, "DELETE FROM transaksi WHERE id = $id");
    return mysqli_affected_rows($conn);
}

function ubah($data) {
    global $conn;
    $id = $data["id"];
    $produk = htmlspecialchars($data["produk"]);
    $harga = htmlspecialchars($data["harga"]);
    $jumlah = htmlspecialchars($data["jumlah"]);

    $query = "UPDATE transaksi SET
    produk = '$produk',
    harga = '$harga',
    jumlah = '$jumlah'
    WHERE id = $id";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

?>