<?php

require 'functions.php';
$id = $_GET["id"];
$k = query("SELECT * FROM transaksi WHERE id = $id") [0];

if (isset($_POST["submit"])) {
    if(ubah($_POST)> 0) {
        echo "<script>
        alert('Data Berhasil Diubah!');
        document.location.href = 'index.php';
        </script>";
    } else {
        echo "<script>
        alert('Data Gagal Diubah!');
        document.location.href = 'index.php';
        </script>";
    }
}
?>

<DOCTYPE html>
    <html>
        <head>
            <title> Ubah Data Kasir </title>
            <link rel="stylesheet" href="style.css">
        </head>
        <body>
            <h1>Ubah Data Kasir </h1>
            <form action="" method="post">
    <input type="hidden" name="id" value="<?= $k['id']; ?>">
    <ul>
        <li>
            <label>produk: </label>
            <input type="text" name="produk" value="<?= $k['produk']; ?>" required>
        </li>
        <li>
            <label>Harga: </label>
            <input type="number" name="harga" value="<?= $k['harga']; ?>" required>
        </li>
        <li>
            <label>Jumlah: </label>
            <input type="number" name="jumlah" value="<?= $k['jumlah']; ?>" required>
        </li>
        <li>
            <button type="submit" name="submit">Ubah Data</button>
        </li>
    </ul>
</form>
<a href="index.php">Home</a>

</body>
</html>