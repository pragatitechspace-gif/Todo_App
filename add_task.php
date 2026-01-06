<?php session_start();
require 'db.php';
if (!isset($_SESSION['user_id']) || empty($_POST['task'])) {
    exit;
}
$task = $_POST['task'];
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("INSERT INTO tasks (user_id, task, completed) VALUES (?, ?, 0)");
$stmt->execute([$user_id, $task]);
