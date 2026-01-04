<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | YummyCraft</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <div class="logo">YummyCraft</div>
    <a href="index.php">Beranda</a>
    <a href="auth/logout.php">Logout</a>
</nav>

<main>
    <h2>Dashboard Pengguna</h2>
    <p>Selamat datang di <b>YummyCraft</b></p>

    <section>
        <h3>Menu</h3>
        <ul>
            <li><a href="recipes/index.php">📖 Kelola Resep</a></li>
            <li><a href="recipes/create.php">➕ Tambah Resep</a></li>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li><a href="admin/categories.php">🗂 Kelola Kategori</a></li>
                <li><a href="admin/ingredients.php">🧂 Kelola Bahan</a></li>
            <?php endif; ?>
        </ul>
    </section>
</main>

<?php include "footer.php"; ?>
</body>
</html>
