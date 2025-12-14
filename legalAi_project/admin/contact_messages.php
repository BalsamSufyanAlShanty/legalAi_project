<?php
session_start();
require_once '../includes/db_connect.php';

// التحقق من صلاحية الإدمن
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
// جلب الرسائل من قاعدة البيانات
$messages = $pdo->query("SELECT * FROM contact_messages ORDER BY id DESC")->fetchAll();

$page_title = "رسائل تواصل معنا";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary-dark: #1a2b48;
            --gold: #c5a059;
        }
        body { font-family: 'Tajawal', sans-serif; background: #f8f9fa; }
        .page-title { color: var(--primary-dark); font-weight: bold; }

        .table th { background: var(--primary-dark); color: white; }
        .badge-date { background: var(--gold); color: var(--primary-dark); }
        .btn-delete { background: #dc3545; color: white; }
        .btn-delete:hover { background: #b02a37; }
    </style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            <i class="fas fa-arrow-right me-2"></i>رجوع للوحة التحكم
        </a>
        <span class="text-white"><?php echo $_SESSION['user']['name']; ?></span>
    </div>
</nav>

<div class="container mt-4">

    <h2 class="page-title mb-4"><i class="fas fa-envelope me-2"></i>رسائل تواصل معنا</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">

            <?php if (empty($messages)): ?>
                <div class="text-center py-4">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">لا توجد رسائل حتى الآن.</p>
                </div>

            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped text-center">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>الاسم</th>
                                <th>البريد</th>
                                <th>الهاتف</th>
                                <th>الرسالة</th>
                                <th>التاريخ</th>
                                <th>إجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $index => $msg): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($msg['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                <td><?php echo htmlspecialchars($msg['phone']); ?></td>
                                <td style="max-width: 250px">
                                    <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                                </td>
                                <td>
                                    <span class="badge badge-date">
                                        <?php echo $msg['created_at']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="delete_message.php?id=<?php echo $msg['id']; ?>"
                                       class="btn btn-sm btn-delete"
                                       onclick="return confirm('هل أنت متأكد من حذف هذه الرسالة؟');">
                                        <i class="fas fa-trash"></i> حذف
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>
