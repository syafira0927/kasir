<?php
require 'functions.php';
$transaksi = query("SELECT * FROM transaksi");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Halaman Admin</title>
    <style>
     body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #f5ebe0, #ede0d4);
    margin: 20px;
    color: #4a3b2f;
}

h1 {
    color: #6f4e37;
    margin-bottom: 15px;
}

/* Tombol tambah */
.btn-tambah {
    display: inline-block;
    background-color: #b08968;
    color: #fff;
    padding: 10px 18px;
    text-decoration: none;
    border-radius: 12px;
    margin-bottom: 20px;
    font-weight: 600;
}

.btn-tambah:hover {
    background-color: #9c6644;
}

/* Tabel */
table {
    width: 100%;
    border-collapse: collapse;
    background-color: #ffffff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 18px rgba(111,78,55,0.2);
}

th {
    background-color: #6f4e37;
    color: #f5ebe0;
    padding: 14px;
    font-size: 14px;
    letter-spacing: 1px;
}

td {
    padding: 12px;
    border-bottom: 1px solid #ede0d4;
    text-align: center;
    font-size: 14px;
}

tr:nth-child(even) {
    background-color: #fdf8f3;
}

tr:hover {
    background-color: #f1e3d3;
}

/* Gambar produk */
img {
    border-radius: 12px;
    background-color: #f5ebe0;
    padding: 4px;
}

/* Tombol aksi */
.btn-merah {
    background-color: #9c6644;
    color: #fff;
    border: none;
    padding: 6px 14px;
    border-radius: 10px;
    cursor: pointer;
}

.btn-biru {
    background-color: #ddb892;
    color: #4a3b2f;
    border: none;
    padding: 6px 14px;
    border-radius: 10px;
    cursor: pointer;
}

.btn-merah:hover {
    background-color: #7f5539;
}

.btn-biru:hover {
    background-color: #cfa77d;
}


    </style>
</head>
<body>

<h1>Tabel Transaksi</h1>
<a href="tambah.php" class="btn-tambah">+ Tambah Data Transaksi</a>


<table>
    <tr>
        <th>No</th>
        <th>gambar</th>
        <th>Produk</th>
        <th>Harga</th>
        <th>Jumlah</th> 
        <th>Aksi</th>

        <tbody>

</tbody>
       
    </tr>
    <?php $i = 1; ?>
    <?php foreach ($transaksi as $row) : ?>
    <tr>
        <td><?= $i; ?></td>
        <td>
        <img src="img/<?= $row['gambar']; ?>" width="80">
        </td>
        <td><?= $row["produk"]; ?></td>
        <td>Rp <?= number_format($row["harga"], 0, ',', '.'); ?></td>
        <td><?= $row["jumlah"]; ?></td>
       <td>
    
    <a href="hapus.php?id=<?= $row["id"]; ?>" onclick="return confirm('Yakin?');">
        <button type="button" class="btn-merah">Hapus</button>
    </a>

    <a href="ubah.php?id=<?= $row["id"]; ?>">
        <button type="button" class="btn-biru">Ubah</button>
    </a>
</td>
    </tr>
    <?php $i++; ?>
    <?php endforeach; ?>
</table>

</body>
</html>