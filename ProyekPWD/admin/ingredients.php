<?php
include "../config/database.php";
include "../auth/auth_check.php";

if ($_SESSION['role'] != 'admin') {
    die("Akses ditolak");
}

if ($_POST) {
    $stmt = $conn->prepare(
        "INSERT INTO ingredients (ingredient_name) VALUES (?)"
    );
    $stmt->bind_param("s", $_POST['ingredient']);
    $stmt->execute();
}

$data = $conn->query("SELECT * FROM ingredients");
?>

<form method="POST">
    <input name="ingredient" placeholder="Bahan baru" required>
    <button>Tambah</button>
</form>

<ul>
<?php while ($i = $data->fetch_assoc()): ?>
    <li><?= $i['ingredient_name'] ?></li>
<?php endwhile; ?>
</ul>
