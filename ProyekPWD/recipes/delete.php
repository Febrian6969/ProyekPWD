<?php
include "../auth/auth_check.php";
include "../config/database.php";

/* =========================
   VALIDASI PARAMETER
========================= */
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_recipe = (int) $_GET['id'];
$id_user   = $_SESSION['user_id'];

/* =========================
   SOFT DELETE
========================= */
$stmt = $conn->prepare(
    "UPDATE recipes
     SET deleted_at = NOW()
     WHERE id_recipe = ? AND id_user = ?"
);
$stmt->bind_param("ii", $id_recipe, $id_user);
$stmt->execute();

/* =========================
   REDIRECT
========================= */
header("Location: index.php");
exit;
