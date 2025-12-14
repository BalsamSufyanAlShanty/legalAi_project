<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: contact_messages.php?error=invalid_id");
    exit;
}

$id = intval($_GET['id']);

$stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
$stmt->execute([$id]);

header("Location: contact_messages.php?success=تم حذف الرسالة بنجاح");
exit;
?>
