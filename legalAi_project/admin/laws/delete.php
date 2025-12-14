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

// التحقق من وجود القانون
$law = $pdo->prepare("SELECT * FROM laws WHERE id = ?");
$law->execute([$id]);
$law_exists = $law->fetch();

if (!$law_exists) {
    header('Location: index.php?error=القانون غير موجود');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM laws WHERE id = ?");
if ($stmt->execute([$id])) {
    header('Location: index.php?success=تم حذف القانون بنجاح');
} else {
    header('Location: index.php?error=حدث خطأ أثناء حذف القانون');
}
exit;