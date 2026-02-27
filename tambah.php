<?php
require 'functions.php';
if (isset($_POST["submit"])) {
    if (tambah($_POST) > 0) {
        echo "<script>alert('Berhasil!'); document.location.href = 'index.php';</script>";
    } else {
        echo "<script>alert('Gagal!'); document.location.href = 'index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <style>
       body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #ede0d4, #f5ebe0);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

/* Card */
.card {
    background-color: #ffffff;
    padding: 32px;
    border-radius: 20px;
    width: 380px;
    box-shadow: 0 12px 28px rgba(111,78,55,0.25);
}

/* Judul */
.card h2 {
    text-align: center;
    color: #6f4e37;
    margin-bottom: 25px;
}

/* Form */
.card ul {
    list-style: none;
    padding: 0;
}

.card li {
    margin-bottom: 15px;
}

.card label {
    font-weight: 600;
    color: #7f5539;
    margin-bottom: 6px;
    display: block;
}

.card input {
    width: 100%;
    padding: 10px;
    border-radius: 12px;
    border: 1px solid #ddb892;
    outline: none;
}

.card input:focus {
    border-color: #b08968;
    box-shadow: 0 0 0 3px rgba(176,137,104,0.35);
}

/* Tombol simpan */
.card button {
    width: 100%;
    background-color: #6f4e37;
    color: #f5ebe0;
    border: none;
    padding: 12px;
    border-radius: 14px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
}

.card button:hover {
    background-color: #5c3a2b;
}

/* Kembali */
.back {
    display: block;
    text-align: center;
    margin-top: 18px;
    color: #7f5539;
    text-decoration: none;
}

.back:hover {
    color: #6f4e37;
}

    </style>
</head>
<body>

<div class="card">
    <h2>Input Transaksi</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <ul>
            <li>
                <label for="produk">Produk:</label>
                <input type="text" name="produk" id="produk" required>
            </li>
            <li>
                <label for="harga">Harga (Angka):</label>
                <input type="number" name="harga" id="harga" required>
            </li>
            <li>
                <label for="jumlah">Jumlah:</label>
                <input type="number" name="jumlah" id="jumlah" required>
            </li>
            <li>
                <label for="gambar">Gambar:</label>
                <input type="file" name="gambar" id="gambar">
            </li>
            <li>
                <button type="submit" name="submit">Simpan Data</button>
            </li>
            

        </ul>
        <a href="index.php" class="back">← Kembali</a>
    </form>
</div>

</body>
</html>