<?php
header("Content-Type: application/json");

include "../config/database.php";

$q      = isset($_GET['q']) ? trim($_GET['q']) : '';
$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
$limit  = isset($_GET['limit']) ? (int)$_GET['limit'] : 8;

$sql = "SELECT id_recipe, title, image
        FROM recipes
        WHERE title LIKE ?
        ORDER BY id_recipe DESC
        LIMIT ?, ?";

$stmt = $conn->prepare($sql);
$search = "%$q%";
$stmt->bind_param("sii", $search, $offset, $limit);

$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        "id_recipe" => $row['id_recipe'],
        "title"     => $row['title'],
        "image"     => $row['image']
    ];
}

echo json_encode($data);
