<?php
include "config.php";

$query = mysqli_query($conn, "SELECT * FROM kue");

echo "<h2>Daftar Kue</h2>";

while ($data = mysqli_fetch_assoc($query)) {
?>
    <div class="card">
        <img src="images/<?php echo $data['gambar']; ?>">
        <h4><?php echo $data['nama_kue']; ?></h4>
        <p>Rp <?php echo number_format($data['harga']); ?></p>
        <a href="index.php?page=detail&id=<?php echo $data['id']; ?>">
            Lihat Detail
        </a>
    </div>
<?php
}
?>
