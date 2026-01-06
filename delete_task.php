<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['id'])) {
    exit;
}

$id = $_POST['id'];
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
?>
