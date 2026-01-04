<?php
include "../config/database.php";
session_start();

$stmt = $conn->prepare(
"INSERT INTO comments (id_recipe,id_user,comment)
VALUES (?,?,?)"
);
$stmt->bind_param("iis",
$_POST['recipe_id'],$_SESSION['user_id'],$_POST['comment']);
$stmt->execute();
