<?php
session_start();
require_once "../config/database.php";
require_once "../config/security.php";

/* =========================
   CEK LOGIN
========================= */
if (!isLoggedIn()) {
    header("Location: ../auth/login.php");
    exit;
}

/* =========================
   VALIDASI INPUT
========================= */
$id_recipe  = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$title      = trim($_POST['title'] ?? '');
$description= trim($_POST['description'] ?? '');
$instructions = trim($_POST['instructions'] ?? '');
$id_category= isset($_POST['id_category']) ? (int) $_POST['id_category'] : 0;
$user_id    = $_SESSION['user_id'];

if (
    $id_recipe <= 0 ||
    $title === '' ||
    $description === '' ||
    $instructions === '' ||
    $id_category <= 0
) {
    header("Location: edit.php?id=$id_recipe&error=invalid");
    exit;
}

/* =========================
   UPDATE DATA RESEP
========================= */
$stmt = $conn->prepare("
    UPDATE recipes 
    SET title = ?, description = ?, instructions = ?, id_category = ?
    WHERE id_recipe = ? AND id_user = ?
");

$stmt->bind_param(
    "sssiii",
    $title,
    $description,
    $instructions,
    $id_category,
    $id_recipe,
    $user_id
);

$stmt->execute();

/* =========================
   REDIRECT
========================= */
header("Location: detail.php?id=$id_recipe");
exit;
