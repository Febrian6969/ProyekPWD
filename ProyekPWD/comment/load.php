<?php
include "../config/database.php";

$stmt = $conn->prepare("
    SELECT c.comment, u.name
    FROM comments c
    JOIN users u ON c.id_user = u.id_user
    WHERE c.id_recipe = ?
    ORDER BY c.created_at DESC
");
$stmt->bind_param("i", $_GET['recipe_id']);
$stmt->execute();

$res = $stmt->get_result();
while ($c = $res->fetch_assoc()) {
    echo "<p><b>{$c['name']}</b>: {$c['comment']}</p>";
}
