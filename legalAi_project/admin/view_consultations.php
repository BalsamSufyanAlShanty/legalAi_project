<?php
session_start();
require_once '../includes/db_connect.php';

// التحقق أن المستخدم أدمن
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
// جلب كل الاستشارات مع معلومات المستخدم
$stmt = $pdo->prepare("
    SELECT uc.*, u.username 
    FROM user_consultations uc 
    JOIN users u ON uc.user_id = u.id
    ORDER BY uc.created_at DESC
");

$consultations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>عرض استشارات المستخدمين</title>
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
    <style>
        body {
            background: #f8f9fa;
            padding: 20px;
            font-family: "Tajawal", sans-serif;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }
        table {
            background: white;
        }
        .btn-danger {
            padding: 5px 10px;
            font-size: 14px;
        }
        h2 {
            font-weight: bold;
            color: #333;
        }
    </style>
</head>

<body>

<div class="container">
    <h2 class="mb-4">📋 استشارات المستخدمين</h2>

    <?php if (count($consultations) > 0): ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>المستخدم</th>
                    <th>السؤال</th>
                    <th>الإجابة</th>
                    <th>التاريخ</th>
                    <th>إجراء</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($consultations as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['username']) ?></td>
                        <td><?= nl2br(htmlspecialchars($c['question'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($c['answer'])) ?></td>
                        <td><?= $c['created_at'] ?></td>
                        <td>
                            <a href="delete_consultation.php?id=<?= $c['id'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('هل أنت متأكد من حذف هذه الاستشارة؟');">
                                حذف
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>
        <div class="alert alert-info">لا توجد استشارات مسجلة حتى الآن.</div>
    <?php endif; ?>
</div>

</body>
</html>
