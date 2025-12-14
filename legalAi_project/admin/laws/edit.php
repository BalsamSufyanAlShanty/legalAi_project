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

// جلب بيانات القانون الحالية
$law = $pdo->prepare("SELECT * FROM laws WHERE id = ?");
$law->execute([$id]);
$law = $law->fetch();

if (!$law) {
    header('Location: index.php?error=القانون غير موجود');
    exit;
}

// جلب التصنيفات للقائمة المنسدلة
$categories = $pdo->query("SELECT * FROM lawcategories ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $law_category_id = intval($_POST['law_category_id']);
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    // التحقق من البيانات
    if (empty($title) || empty($content)) {
        $error = "جميع الحقول مطلوبة";
    } else {
        $stmt = $pdo->prepare("UPDATE laws SET law_category_id = ?, title = ?, content = ? WHERE id = ?");
        if ($stmt->execute([$law_category_id, $title, $content, $id])) {
            header('Location: index.php?success=تم تعديل القانون بنجاح');
            exit;
        } else {
            $error = "حدث خطأ أثناء تعديل القانون!";
        }
    }
}

$page_title = "تعديل القانون";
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
                <i class="fas fa-edit me-2"></i>تعديل القانون
            </h2>
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-2"></i>العودة للقائمة
            </a>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">التصنيف القانوني <span class="text-danger">*</span></label>
                            <select name="law_category_id" class="form-select" required>
                                <option value="">اختر التصنيف</option>
                                <?php foreach($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                        <?php echo ($law['law_category_id'] == $category['id'] || (isset($_POST['law_category_id']) && $_POST['law_category_id'] == $category['id'])) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">عنوان القانون <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required 
                                   value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : htmlspecialchars($law['title']); ?>"
                                   placeholder="أدخل عنوان القانون">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">نص القانون <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="10" required 
                                  placeholder="أدخل النص الكامل للقانون"><?php echo isset($_POST['content']) ? htmlspecialchars($_POST['content']) : htmlspecialchars($law['content']); ?></textarea>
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