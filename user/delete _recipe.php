<?php
session_start();
require_once '../config/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: my_recipes.php");
    exit();
} else{
    $recipe_id = $_GET['recipe_id'];
    $user_id = $_SESSION['user_id'];
}
    $sql = "DELETE FROM recipe WHERE id = $recipe_id AND user_id = $user_id";
    mysqli_query($conn, $sql);
    header("Location: my_recipes.php");
    exit();
