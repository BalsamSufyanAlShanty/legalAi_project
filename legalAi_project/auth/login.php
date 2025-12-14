<?php
session_start();
require_once '../includes/db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'role' => $user['role']
        ];

        // إضافة user_id إلى الجلسة (مهم للتحقق من تسجيل الدخول)
        $_SESSION['user_id'] = $user['id'];

        // توجيه إلى الصفحة الرئيسية بدل الداشبورد
        header("Location: ../index.php?login=success");
        exit;
    } else {
        $error = "البريد الإلكتروني أو كلمة المرور غير صحيحة.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8" />
<title>تسجيل الدخول</title>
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
        max-width: 400px;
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
    input[type="email"], input[type="password"] {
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
    .register-link {
        text-align: center;
        margin-top: 15px;
        color: #333;
    }
    .register-link a {
        color: #caa436;
        font-weight: bold;
        text-decoration: none;
    }
    .register-link a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="container">
    <h2>تسجيل الدخول</h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" required>

        <label for="password">كلمة المرور</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">دخول</button>
    </form>

    <div class="register-link">
        لا تملك حساب؟ <a href="register.php">إنشاء حساب جديد</a>
    </div>
</div>

</body>
</html>

