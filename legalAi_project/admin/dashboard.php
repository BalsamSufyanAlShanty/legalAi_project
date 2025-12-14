<?php
session_start();
require_once '../includes/db_connect.php';

// التحقق من صلاحية الإدمن
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

// إحصائيات سريعة
$categories_count = $pdo->query("SELECT COUNT(*) FROM lawcategories")->fetchColumn();
$laws_count = $pdo->query("SELECT COUNT(*) FROM laws")->fetchColumn();
$users_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();

$page_title = "لوحة تحكم الإدمن";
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
        
        body {
            font-family: 'Tajawal', sans-serif;
            background: #f8f9fa;
        }
        
        .navbar-custom {
            background: var(--primary-dark);
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-right: 4px solid var(--gold);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-dark);
        }
        
        .btn-gold {
            background: var(--gold);
            color: var(--primary-dark);
            font-weight: bold;
            border: none;
        }
        
        .btn-gold:hover {
            background: #b39152;
            color: var(--primary-dark);
        }
        
        .quick-action-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }
        
        .card-header-custom {
            background: var(--primary-dark);
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }
    </style>
</head>
<body>
    <!-- نافبار بدل السايدبار -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand text-gold fw-bold" href="#">
                <i class="fas fa-balance-scale me-2"></i>لوحة التحكم القانونية
            </a>
            
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white me-3" href="../index.php" target="_blank">
                <i class="fas fa-robot me-1"></i>الاستشارات القانونية
            </a>
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-2"></i><?php echo $_SESSION['user']['name']; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../auth/logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>تسجيل الخروج
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- رسائل التنبيه -->
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo htmlspecialchars($_GET['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo htmlspecialchars($_GET['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- قسم الترحيب -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="bg-primary text-white p-4 rounded">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="mb-1">مرحباً، <?php echo $_SESSION['user']['name']; ?></h2>
                            <p class="mb-0">مرحباً بك في لوحة التحكم لنظام المعلومات القانونية</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <i class="fas fa-gavel fa-4x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- الإحصائيات -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-number"><?php echo $categories_count; ?></div>
                            <div class="text-muted">التصنيفات القانونية</div>
                        </div>
                        <i class="fas fa-tags fa-3x text-gold"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-number"><?php echo $laws_count; ?></div>
                            <div class="text-muted">عدد القوانين</div>
                        </div>
                        <i class="fas fa-gavel fa-3x text-gold"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-number"><?php echo $users_count; ?></div>
                            <div class="text-muted">المستخدمين المسجلين</div>
                        </div>
                        <i class="fas fa-users fa-3x text-gold"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- الإجراءات السريعة -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card quick-action-card">
                    <div class="card-header card-header-custom">
                        <h5 class="mb-0"><i class="fas fa-tags me-2"></i>إدارة التصنيفات</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">إدارة التصنيفات القانونية وإضافة تصنيفات جديدة</p>
                        <div class="row">
                            <div class="col-6 mb-2">
                                <a href="lawcategories/create.php" class="btn btn-gold w-100 btn-sm">
                                    <i class="fas fa-plus me-1"></i>إضافة تصنيف
                                </a>
                            </div>
                            <div class="col-6 mb-2">
                                <a href="lawcategories/index.php" class="btn btn-outline-primary w-100 btn-sm">
                                    <i class="fas fa-list me-1"></i>عرض التصنيفات
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="card quick-action-card">
                    <div class="card-header card-header-custom">
                        <h5 class="mb-0"><i class="fas fa-gavel me-2"></i>إدارة القوانين</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">إدارة القوانين وإضافة قوانين جديدة</p>
                        <div class="row">
                            <div class="col-6 mb-2">
                                <a href="laws/create.php" class="btn btn-gold w-100 btn-sm">
                                    <i class="fas fa-plus me-1"></i>إضافة قانون
                                </a>
                            </div>
                            <div class="col-6 mb-2">
                                <a href="laws/index.php" class="btn btn-outline-primary w-100 btn-sm">
                                    <i class="fas fa-list me-1"></i>عرض القوانين
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- روابط سريعة إضافية -->
        <div class="row">
            <div class="col-12">
                <div class="card quick-action-card">
                    <div class="card-header card-header-custom">
                        <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>روابط سريعة</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 col-6 mb-2">
                                <a href="lawcategories/index.php" class="btn btn-outline-secondary w-100 btn-sm">
                                    <i class="fas fa-tags me-1"></i>كل التصنيفات
                                </a>
                            </div>
                            <div class="col-md-3 col-6 mb-2">
                                <a href="laws/index.php" class="btn btn-outline-secondary w-100 btn-sm">
                                    <i class="fas fa-gavel me-1"></i>كل القوانين
                                </a>
                            </div>
                            <div class="col-md-3 col-6 mb-2">
                               <a href="view_consultations.php" class="btn btn-outline-secondary w-100 btn-sm">
                                   <i class="fas fa-comments me-1"></i>استشارات المستخدمين
                               </a>
                            </div>
                            <div class="col-md-3 col-6 mb-2">
                                <a href="contact_messages.php" class="btn btn-outline-secondary w-100 btn-sm">
                                     <i class="fas fa-envelope me-1"></i>رسائل تواصل معنا
                                </a>
                            </div>
 
                            <div class="col-md-3 col-6 mb-2">
                        <a href="../index.php" class="btn btn-success w-100 btn-sm">
                            <i class="fas fa-robot me-1"></i>الاستشارات
                        </a>
                        
                    </div>
                            <div class="col-md-3 col-6 mb-2">
                                <a href="../auth/logout.php" class="btn btn-outline-danger w-100 btn-sm">
                                    <i class="fas fa-sign-out-alt me-1"></i>تسجيل خروج
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>