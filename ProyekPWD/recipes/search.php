<?php
include "../config/database.php";

/* =========================
   AMBIL QUERY SEARCH
========================= */
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

/* =========================
   PREPARE QUERY
========================= */
$like = "%{$q}%";

$stmt = $conn->prepare("
    SELECT id_recipe, title, image
    FROM recipes
    WHERE title LIKE ?
      AND deleted_at IS NULL
    ORDER BY created_at DESC
");

$stmt->bind_param("s", $like);
$stmt->execute();

$result = $stmt->get_result();

/* =========================
   OUTPUT JSON
========================= */
echo json_encode(
    $result->fetch_all(MYSQLI_ASSOC)
);
