<?php
session_start();
require_once '../includes/db_connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $error = "الرجاء تعبئة جميع الحقول.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "الرجاء إدخال بريد إلكتروني صالح.";
    } elseif ($password !== $confirm) {
        $error = "كلمتا المرور غير متطابقتين.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "البريد الإلكتروني مستخدم بالفعل.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user';

            $insert = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            if ($insert->execute([$name, $email, $hashed, $role])) {
                // تسجيل الدخول تلقائياً بعد التسجيل
                $user_id = $pdo->lastInsertId();
                $_SESSION['user'] = [
                    'id' => $user_id,
                    'name' => $name,
                    'role' => $role
                ];
                $_SESSION['user_id'] = $user_id;
                
                // توجيه إلى الصفحة الرئيسية
                header("Location: ../index.php?register=success");
                exit;
            } else {
                $error = "حدث خطأ أثناء إنشاء الحساب.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8" />
<title>تسجيل حساب جديد</title>
<style>
    body {
        background-color: #f4f5f7;
        font-family: 'Tahoma', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .container {
        background: white;
        padding: 35px 40px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 33, 71, 0.3);
        max-width: 450px;
        width: 100%;
    }
    h2 {
        text-align: center;
        color: #002147;
        margin-bottom: 25px;
    }
    label {
        display: block;
        margin: 12px 0 6px;
        font-weight: bold;
        color: #333;
    }
    input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        transition: border-color 0.3s ease;
    }
    input:focus {
        border-color: #caa436;
        outline: none;
    }
    button {
        width: 100%;
        background-color: #002147;
        color: #f8d24e;
        padding: 12px;
        font-size: 16px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        margin-top: 20px;
        transition: background-color 0.3s ease, transform 0.2s;
    }
    button:hover {
        background-color: #001630;
        transform: scale(1.03);
    }
    .error {
        text-align: center;
        color: #e53e3e;
        margin-bottom: 15px;
        font-weight: bold;
    }
    .success {
        text-align: center;
        color: green;
        margin-bottom: 15px;
        font-weight: bold;
    }
    .login-link {
        text-align: center;
        margin-top: 15px;
        color: #333;
    }
    .login-link a {
        color: #caa436;
        font-weight: bold;
        text-decoration: none;
    }
    .login-link a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="container">
    <h2>إنشاء حساب جديد</h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="name">الاسم الكامل</label>
        <input type="text" id="name" name="name" required>

        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" required>

        <label for="password">كلمة المرور</label>
        <input type="password" id="password" name="password" required>

        <label for="confirm_password">تأكيد كلمة المرور</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <button type="submit">تسجيل</button>
    </form>

    <div class="login-link">
        لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a>
    </div>
</div>

</body>
</html>

