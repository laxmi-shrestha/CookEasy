<?php
session_start();
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['user_id'])) {
        die("User not logged in.");
    }
    $user_id = $_SESSION['user_id'];

    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $ing = trim($_POST['ui_ingredients']);
    $stp = trim($_POST['ui_steps']);

    $description = "INGREDIENTS:\n" . $ing . "\n\nSTEPS:\n" . $stp;

    $image_name = "default.jpg";
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }

        $allowed_types = ['image/jpeg', 'image/png'];
        if (in_array($_FILES['image']['type'], $allowed_types)) {
            $image_name = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", basename($_FILES['image']['name']));
            $target_path = $target_dir . $image_name;
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                $image_name = "default.jpg";
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO recipe (user_id, name, category, description, image, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("issss", $user_id, $name, $category, $description, $image_name);

    if ($stmt->execute()) {
        header("Location: my_recipes.php?msg=success");
        exit;
    } else {
        echo "DB Error: " . $stmt->error;
    }
}
?>