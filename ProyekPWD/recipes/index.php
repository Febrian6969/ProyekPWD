<?php
session_start();
include "../config/database.php";
include "../config/security.php";

/* =========================
   CEK LOGIN
========================= */
if (!isLogin()) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['user_id'];

/* =========================
   AMBIL DATA RESEP USER
========================= */
$stmt = $conn->prepare("
    SELECT r.*, c.category_name
    FROM recipes r
    LEFT JOIN categories c ON r.id_category = c.id_category
    WHERE r.id_user = ? AND r.deleted_at IS NULL
    ORDER BY r.created_at DESC
");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Resep Saya | YummyCraft</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav>
    <div class="logo">🍲 YummyCraft</div>
    <div class="nav-action">
        <a href="../dashboard.php">Dashboard</a>
        <a href="create.php" class="btn primary">Tambah Resep</a>
    </div>
</nav>

<main class="container">

    <h2>Resep Saya</h2>

    <?php if ($result->num_rows === 0): ?>
        <p>Belum ada resep yang Anda buat.</p>
    <?php else: ?>
        <div class="recipe-grid">
            <?php while ($r = $result->fetch_assoc()): ?>
                <div class="recipe-card">

                    <img src="../uploads/recipes/<?= $r['image'] ?: 'default.jpg' ?>" alt="Resep">

                    <h4><?= htmlspecialchars($r['title']) ?></h4>

                    <small>Kategori: <?= $r['category_name'] ?? '-' ?></small>

                    <div class="card-actions">
                        <a href="detail.php?id=<?= $r['id_recipe'] ?>" class="btn">Detail</a>
                        <a href="edit.php?id=<?= $r['id_recipe'] ?>" class="btn outline">Edit</a>
                        <a href="delete.php?id=<?= $r['id_recipe'] ?>"
                           class="btn danger"
                           onclick="return confirm('Hapus resep ini?')">
                           Hapus
                        </a>
                    </div>

                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

</main>

</body>
</html>
