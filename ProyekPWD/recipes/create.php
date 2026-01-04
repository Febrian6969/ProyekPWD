<?php
include "../auth/auth_check.php";
include "../config/database.php";

// Ambil kategori dari database
$categories = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Resep | YummyCraft</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav>
    <div class="logo">🍲 YummyCraft</div>
    <a href="../dashboard.php">Dashboard</a>
</nav>

<main class="recipe-form">

<form action="store.php" method="POST" enctype="multipart/form-data">

    <!-- HEADER RESEP -->
    <div class="recipe-header">

        <!-- UPLOAD GAMBAR -->
        <div class="image-upload">
            <label>
                <input type="file" name="image" hidden accept="image/*">
                <div class="image-box">
                    📷 <br> Upload Foto Masakan
                </div>
            </label>
        </div>

        <!-- INFO RESEP -->
        <div class="recipe-info">
            <input type="text" name="title" placeholder="[Wajib] Judul Resep" required>
            <textarea name="description" placeholder="[Opsional] Cerita atau deskripsi masakan"></textarea>

            <!-- PILIH KATEGORI -->
            <select name="id_category" required>
                <option value="">Pilih Kategori</option>

                <!-- Dari database -->
                <?php while($c = $categories->fetch_assoc()): ?>
                    <option value="<?= $c['id_category'] ?>">
                        <?= htmlspecialchars($c['category_name']) ?>
                    </option>
                <?php endwhile; ?>

                <!-- Opsi tambahan -->
                <option value="101">Dessert</option>
                <option value="102">Resep Ayam</option>
                <option value="103">Resep Daging</option>
                <option value="104">Resep Sayur</option>
                <option value="105">Resep Seafood</option>
                <option value="106">Resep Tradisional</option>
                <option value="107">Resep Sarapan</option>
                <option value="108">Resep Gen Z</option>
            </select>
        </div>
    </div>

    <!-- BAHAN -->
    <section class="section">
        <h3>Bahan</h3>
        <div id="ingredients">
            <input type="text" name="ingredients[]" placeholder="Contoh: 1 ekor ayam">
        </div>
        <button type="button" onclick="addIngredient()">+ Bahan</button>
    </section>

    <!-- LANGKAH -->
    <section class="section">
        <h3>Cara Membuat</h3>
        <div id="steps">
            <textarea name="steps[]" placeholder="Langkah 1"></textarea>
        </div>
        <button type="button" onclick="addStep()">+ Langkah</button>
    </section>

    <!-- SUBMIT -->
    <button class="submit-btn">Terbitkan</button>

</form>
</main>

<!-- SCRIPT DINAMIS -->
<script>
function addIngredient() {
    document.getElementById("ingredients").innerHTML +=
        `<input type="text" name="ingredients[]" placeholder="Bahan tambahan">`;
}

function addStep() {
    document.getElementById("steps").innerHTML +=
        `<textarea name="steps[]" placeholder="Langkah selanjutnya"></textarea>`;
}
</script>

<?php include "../footer.php"; ?>
</body>
</html>
