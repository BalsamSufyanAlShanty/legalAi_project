<?php
session_start();
require_once '../../includes/db_connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../../auth/login.php');
    exit;
}

// جلب جميع القوانين مع أسماء التصنيفات
$laws = $pdo->query("
    SELECT l.*, lc.name as category_name 
    FROM laws l 
    LEFT JOIN lawcategories lc ON l.law_category_id = lc.id 
    ORDER BY l.id DESC
")->fetchAll();

$page_title = "عرض القوانين";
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
        :root { --primary-dark: #1a2b48; --gold: #c5a059; }
        body { font-family: 'Tajawal', sans-serif; background: #f8f9fa; }
        .sidebar { background: var(--primary-dark); color: white; min-height: 100vh; position: fixed; width: 250px; }
        .sidebar .nav-link { color: #ddd; padding: 12px 20px; border-radius: 5px; margin: 5px 0; transition: all 0.3s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: var(--gold); color: var(--primary-dark); }
        .main-content { margin-right: 250px; padding: 20px; }
        .btn-gold { background: var(--gold); color: var(--primary-dark); font-weight: bold; }
        .btn-gold:hover { background: #b39152; }
        .table th { background: var(--primary-dark); color: white; }
        .law-content { max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    </style>
</head>
<body>
   <nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="../dashboard.php">
            <i class="fas fa-arrow-right me-2"></i>العودة للرئيسية
        </a>
        <span class="text-white"><?php echo $_SESSION['user']['name']; ?></span>
    </div>
</nav>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary-dark">
                <i class="fas fa-gavel me-2"></i>إدارة القوانين
            </h2>
            <a href="create.php" class="btn btn-gold">
                <i class="fas fa-plus me-2"></i>إضافة قانون جديد
            </a>
        </div>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <?php if(empty($laws)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-gavel fa-3x text-muted mb-3"></i>
                        <p class="text-muted">لا توجد قوانين مضافة حتى الآن</p>
                        <a href="create.php" class="btn btn-gold">إضافة أول قانون</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>العنوان</th>
                                    <th>التصنيف</th>
                                    <th>المحتوى</th>
                                    <th>تاريخ الإضافة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($laws as $index => $law): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($law['title']); ?></td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($law['category_name']); ?></span>
                                    </td>
                                    <td class="law-content" title="<?php echo htmlspecialchars($law['content']); ?>">
                                        <?php echo htmlspecialchars(substr($law['content'], 0, 100)) . '...'; ?>
                                    </td>
                                    
                                    <td>
                                        <a href="edit.php?id=<?php echo $law['id']; ?>" 
                                           class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete.php?id=<?php echo $law['id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('هل أنت متأكد من حذف هذا القانون؟')">
                                            <i class="fas fa-trash"></i>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>