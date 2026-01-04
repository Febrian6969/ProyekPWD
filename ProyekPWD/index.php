<?php 
session_start();
include "config/database.php"; // koneksi database
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YummyCraft - Temukan Resep Favoritmu</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="index-page">

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">
        <img src="assets/img/logo.png" alt="YummyCraft">
        <span>YummyCraft</span>
    </div>

    <div class="nav-action">
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="recipes/create.php" class="btn primary">Tulis Resep</a>
            <a href="dashboard.php" class="btn">Dashboard</a>
            <a href="auth/logout.php" class="btn outline">Logout</a>
        <?php else: ?>
            <a href="auth/login.php" class="btn">Masuk</a>
            <a href="auth/register.php" class="btn primary">Daftar</a>
        <?php endif; ?>
    </div>
</nav>

<main class="container">

    <!-- HERO / SEARCH -->
    <section class="hero">
        <h1>Selamat Datang di YummyCraft!</h1>
        <p>Temukan & bagikan resep favoritmu dengan mudah 🍳</p>
        <input type="text" id="search" placeholder="Cari Resep">
    </section>

    <!-- KATEGORI -->
    <section class="section category-section">
        <h3 class="section-title">Telusuri Berdasarkan</h3>
        <div class="category-grid">
            <?php
            $cats = $conn->query("SELECT * FROM categories");
            while ($c = $cats->fetch_assoc()):
            ?>
            <div class="category-card">
                <img src="assets/img/category/default.jpg" alt="<?= htmlspecialchars($c['category_name']) ?>">
                <span><?= htmlspecialchars($c['category_name']) ?></span>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- RESEP TERBARU
    <section class="section recipe-section">
        <h3 class="section-title">Resep Terbaru</h3>
        <div id="recipe-list" class="recipe-grid"></div>
        <div class="center">
            <button class="btn primary" id="load-more">Lihat lebih banyak</button>
        </div>
    </section> -->
    <!-- RESEP TERBARU -->
<section class="section recipe-section">
    <h3 class="section-title">Resep Terbaru</h3>
    <div id="recipe-list" class="recipe-grid">
        <!-- Contoh resep Nasi Goreng statis -->
        <div class="recipe-card">
            <img src="uploads/recipes/nasi-goreng.jpg" alt="Nasi Goreng">
            <h4><a href="#">Nasi Goreng</a></h4>
        </div>
        <div class="recipe-card">
            <img src="uploads/recipes/default.jpg" alt="Mie Goreng">
            <h4><a href="#">Mie Goreng</a></h4>
        </div>
    </div>

    <div class="center">
        <button class="btn primary" id="load-more">Lihat lebih banyak</button>
    </div>
</section>


    

</main>

<?php include "footer.php"; ?>

<script>
const recipeList = document.getElementById("recipe-list");
const search = document.getElementById("search");
const loadMoreBtn = document.getElementById("load-more");
let offset = 0;
const limit = 8;

// Load awal
loadRecipes();

// Event search
search.addEventListener("keyup", function () {
    offset = 0;
    fetchRecipes(this.value);
});

// Load lebih banyak
loadMoreBtn.addEventListener("click", function() {
    offset += limit;
    fetchRecipes(search.value, true);
});

function loadRecipes() {
    fetchRecipes('', false);
}

function fetchRecipes(query = '', append = false) {
    fetch(`recipes/load_all.php?q=${encodeURIComponent(query)}&offset=${offset}&limit=${limit}`)
        .then(res => res.json())
        .then(data => render(data, append));
}

function render(data, append = false) {
    let html = append ? recipeList.innerHTML : '';
    data.forEach(r => {
        let img = r.image ? r.image : "default.jpg"; // fallback default
        html += `
            <div class="recipe-card">
                <img src="uploads/recipes/${img}" alt="${r.title}">
                <h4><a href="recipes/detail.php?id=${r.id_recipe}">${r.title}</a></h4>
            </div>
        `;
    });
    recipeList.innerHTML = html;
}
</script>

</body>
</html>
