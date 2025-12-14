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
$category = $pdo->prepare("SELECT * FROM lawcategories WHERE id = ?");
$category->execute([$id]);
$category = $category->fetch();

if (!$category) {
    header('Location: index.php?error=التصنيف غير موجود');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    
    $stmt = $pdo->prepare("UPDATE lawcategories SET name = ? WHERE id = ?");
    if ($stmt->execute([$name, $id])) {
        header('Location: index.php?success=تم تعديل التصنيف بنجاح');
        exit;
    } else {
        header('Location: index.php?error=حدث خطأ أثناء تعديل التصنيف');
        exit;
    }
}

$page_title = "تعديل التصنيف";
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
        /* نفس الستايلات السابقة */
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
                <i class="fas fa-edit me-2"></i>تعديل التصنيف
            </h2>
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-2"></i>العودة للقائمة
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">اسم التصنيف</label>
                                <input type="text" name="name" class="form-control" required 
                                       value="<?php echo htmlspecialchars($category['name']); ?>"
                                       placeholder="أدخل اسم التصنيف القانوني">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <button type="submit" class="btn btn-gold">
                            <i class="fas fa-save me-2"></i>حفظ التعديلات
                        </button>
                        <a href="index.php" class="btn btn-secondary">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>