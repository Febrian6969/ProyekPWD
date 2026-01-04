<?php
session_start();
include "../config/database.php";

/* =========================
   VALIDASI ID
========================= */
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

/* =========================
   AMBIL DATA RESEP
========================= */
$stmt = $conn->prepare("
    SELECT r.*, u.name
    FROM recipes r
    JOIN users u ON r.id_user = u.id_user
    WHERE r.id_recipe = ? AND r.deleted_at IS NULL
");
$stmt->bind_param("i", $id);
$stmt->execute();

$recipe = $stmt->get_result()->fetch_assoc();

if (!$recipe) {
    echo "<p>Resep tidak ditemukan.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($recipe['title']) ?> | YummyCraft</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav>
    <div class="logo">🍲 YummyCraft</div>
    <div class="nav-action">
        <a href="index.php">Kembali</a>
    </div>
</nav>

<main>

    <!-- JUDUL -->
    <h2><?= htmlspecialchars($recipe['title']) ?></h2>
    <p>Oleh <b><?= htmlspecialchars($recipe['name']) ?></b></p>

    <!-- GAMBAR -->
    <?php if ($recipe['image']): ?>
        <img src="../uploads/recipes/<?= htmlspecialchars($recipe['image']) ?>"
             style="max-width:100%;border-radius:12px;margin:15px 0;">
    <?php endif; ?>

    <!-- DESKRIPSI -->
    <?php if ($recipe['description']): ?>
        <p><?= nl2br(htmlspecialchars($recipe['description'])) ?></p>
    <?php endif; ?>

    <!-- INSTRUKSI -->
    <?php if ($recipe['instructions']): ?>
        <h3>Cara Membuat</h3>
        <p><?= nl2br(htmlspecialchars($recipe['instructions'])) ?></p>
    <?php endif; ?>

    <!-- AKSI USER -->
    <?php if (isset($_SESSION['user_id'])): ?>
        <button onclick="toggleFav(<?= $id ?>)">⭐ Favorit</button>

        <h3>Komentar</h3>
        <textarea id="comment" placeholder="Tulis komentar..."></textarea>
        <button onclick="sendComment(<?= $id ?>)">Kirim</button>
    <?php else: ?>
        <p><i>Login untuk memberi komentar atau favorit</i></p>
    <?php endif; ?>

    <!-- DAFTAR KOMENTAR -->
    <div id="comments"></div>

</main>

<script src="../assets/js/comment.js"></script>
<script src="../assets/js/favorite.js"></script>

<script>
    loadComment(<?= $id ?>);
</script>

</body>
</html>
