<?php
include "header.php";
include "sidebar.php";
?>

<div class="content">
<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

if ($page == "home") {
    include "page/home.php";
} elseif ($page == "detail") {
    include "page/detail.php";
} else {
    echo "Halaman tidak ditemukan";
}
?>
</div>

<?php
include "footer.php";
?>
