<?php
session_start();
require_once '../../includes/db_connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../../auth/login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = intval($_GET['id']);

// التحقق من وجود قوانين مرتبطة بالتصنيف
$laws_count = $pdo->prepare("SELECT COUNT(*) FROM laws WHERE law_category_id = ?");
$laws_count->execute([$id]);
$count = $laws_count->fetchColumn();

if ($count > 0) {
    header('Location: index.php?error=لا يمكن حذف التصنيف لأنه يحتوي على قوانين');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM lawcategories WHERE id = ?");
if ($stmt->execute([$id])) {
    header('Location: index.php?success=تم حذف التصنيف بنجاح');
} else {
    header('Location: index.php?error=حدث خطأ أثناء حذف التصنيف');
}
exit;