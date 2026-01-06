<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['id']) || !isset($_POST['completed'])) {
    exit;
}

$id = $_POST['id'];
$completed = $_POST['completed'] ? 1 : 0;
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("UPDATE tasks SET completed = ? WHERE id = ? AND user_id = ?");
$stmt->execute([$completed, $id, $user_id]);
?>
