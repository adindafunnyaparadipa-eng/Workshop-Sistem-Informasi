<?php
include "config.php";

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM kue WHERE id=$id");
$data = mysqli_fetch_assoc($query);
?>

<h2><?php echo $data['nama_kue']; ?></h2>
<img src="images/<?php echo $data['gambar']; ?>" width="300">

<p>Harga: Rp <?php echo number_format($data['harga']); ?></p>
<p><?php echo $data['deskripsi']; ?></p>

<a href="index.php">← Kembali</a>
