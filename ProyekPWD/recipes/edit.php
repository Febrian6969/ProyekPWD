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

/* =========================
   VALIDASI ID
========================= */
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_recipe = (int) $_GET['id'];
$id_user   = $_SESSION['user_id'];

/* =========================
   AMBIL DATA RESEP
========================= */
$stmt = $conn->prepare("
    SELECT * FROM recipes
    WHERE id_recipe = ? AND id_user = ? AND deleted_at IS NULL
");
$stmt->bind_param("ii", $id_recipe, $id_user);
$stmt->execute();
$recipe = $stmt->get_result()->fetch_assoc();

if (!$recipe) {
    echo "<p>Resep tidak ditemukan atau bukan milik Anda.</p>";
    exit;
}

/* =========================
   UPDATE DATA
========================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title        = clean($_POST['title']);
    $description  = clean($_POST['description']);
    $instructions = clean($_POST['instructions']);

    // Upload gambar (opsional)
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../uploads/recipes/" . $imageName
        );

        $stmt = $conn->prepare("
            UPDATE recipes
            SET title=?, description=?, instructions=?, image=?
            WHERE id_recipe=? AND id_user=?
        ");
        $stmt->bind_param(
            "ssssii",
            $title,
            $description,
            $instructions,
            $imageName,
            $id_recipe,
            $id_user
        );
    } else {
        $stmt = $conn->prepare("
            UPDATE recipes
            SET title=?, description=?, instructions=?
            WHERE id_recipe=? AND id_user=?
        ");
        $stmt->bind_param(
            "sssii",
            $title,
            $description,
            $instructions,
            $id_recipe,
            $id_user
        );
    }

    $stmt->execute();
    header("Location: detail.php?id=" . $id_recipe);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Resep | YummyCraft</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav>
    <div class="logo">🍲 YummyCraft</div>
    <div class="nav-action">
        <a href="detail.php?id=<?= $id_recipe ?>">Batal</a>
    </div>
</nav>

<main class="container">

    <h2>Edit Resep</h2>

    <form method="post" enctype="multipart/form-data" class="form-card">

        <label>Judul Resep</label>
        <input type="text" name="title" required
               value="<?= htmlspecialchars($recipe['title']) ?>">

        <label>Deskripsi</label>
        <textarea name="description"><?= htmlspecialchars($recipe['description']) ?></textarea>

        <label>Cara Membuat</label>
        <textarea name="instructions" rows="6"><?= htmlspecialchars($recipe['instructions']) ?></textarea>

        <label>Gambar (opsional)</label>
        <input type="file" name="image">

        <?php if ($recipe['image']): ?>
            <p>Gambar saat ini:</p>
            <img src="../uploads/recipes/<?= htmlspecialchars($recipe['image']) ?>"
                 style="max-width:200px;border-radius:10px;">
        <?php endif; ?>

        <button type="submit" class="btn primary">Simpan Perubahan</button>
    </form>

</main>

</body>
</html>
