<?php
session_start();
require_once "../config/database.php";
require_once "../config/security.php";

// =========================
// CEK LOGIN
// =========================
if (!isLogin()) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

// =========================
// AMBIL DATA DARI FORM
// =========================
$title       = isset($_POST['title']) ? trim($_POST['title']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$id_category = isset($_POST['id_category']) ? (int) $_POST['id_category'] : 0;
$user_id     = $_SESSION['user_id'];

if ($title === '' || $id_category <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Data tidak valid"]);
    exit;
}

// =========================
// HANDLE UPLOAD GAMBAR
// =========================
$imageName = null;
if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $allowed = ['jpg','jpeg','png','gif'];
    if(!in_array(strtolower($ext), $allowed)){
        http_response_code(400);
        echo json_encode(["error" => "Format gambar tidak diperbolehkan"]);
        exit;
    }
    $imageName = uniqid('recipe_') . '.' . $ext;
    $uploadPath = '../uploads/recipes/' . $imageName;
    if(!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)){
        http_response_code(500);
        echo json_encode(["error" => "Gagal meng-upload gambar"]);
        exit;
    }
}

// =========================
// SIMPAN RESEP
// =========================
$stmt = $conn->prepare("
    INSERT INTO recipes (title, description, image, id_category, user_id, created_at)
    VALUES (?, ?, ?, ?, ?, NOW())
");
$stmt->bind_param("sssii", $title, $description, $imageName, $id_category, $user_id);

if($stmt->execute()){
    $recipe_id = $stmt->insert_id;

    // =========================
    // SIMPAN BAHAN
    // =========================
    if(isset($_POST['ingredients']) && is_array($_POST['ingredients'])){
        $stmtIng = $conn->prepare("INSERT INTO ingredients (recipe_id, ingredient) VALUES (?, ?)");
        foreach($_POST['ingredients'] as $ing){
            $ing = trim($ing);
            if($ing !== ''){
                $stmtIng->bind_param("is", $recipe_id, $ing);
                $stmtIng->execute();
            }
        }
        $stmtIng->close();
    }

    // =========================
    // SIMPAN LANGKAH
    // =========================
    if(isset($_POST['steps']) && is_array($_POST['steps'])){
        $stmtStep = $conn->prepare("INSERT INTO steps (recipe_id, step_number, step_text) VALUES (?, ?, ?)");
        $stepNumber = 1;
        foreach($_POST['steps'] as $step){
            $step = trim($step);
            if($step !== ''){
                $stmtStep->bind_param("iis", $recipe_id, $stepNumber, $step);
                $stmtStep->execute();
                $stepNumber++;
            }
        }
        $stmtStep->close();
    }

    // =========================
    // BERHASIL
    // =========================
    header("Location: ../index.php");
    exit;

} else {
    http_response_code(500);
    echo json_encode(["error" => "Gagal menyimpan resep"]);
    exit;
}
