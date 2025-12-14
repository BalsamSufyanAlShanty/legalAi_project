<?php
// ai/chat.php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/AIController.php';
require_once '../includes/ai_config.php';

header('Content-Type: application/json');

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'يجب تسجيل الدخول']);
    exit;
}

// الحصول على البيانات
$input = json_decode(file_get_contents('php://input'), true);
$question = $input['question'] ?? '';
$category = $input['category'] ?? 'عام';

if (empty($question)) {
    echo json_encode(['success' => false, 'error' => 'السؤال مطلوب']);
    exit;
}

try {
    $aiConfig = include '../includes/ai_config.php';
    
    // 🔥 تحقق من وجود API Key
    if (empty($aiConfig['openai']['api_key']) || $aiConfig['openai']['api_key'] === 'your-openai-api-key-here') {
        throw new Exception('لم يتم تعيين مفتاح API');
    }
    
    $ai = new AIController($aiConfig['openai']['api_key']);
    $answer = $ai->generateLegalResponse($question, $category);

    echo json_encode([
        'success' => true,
        'answer' => $answer
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'حدث خطأ في المعالجة: ' . $e->getMessage()
    ]);
}
// حفظ الاستشارة في قاعدة البيانات
try {
    $stmt = $pdo->prepare("
        INSERT INTO user_consultations (user_id, question, answer) 
        VALUES (:user_id, :question, :answer)
    ");

    $stmt->execute([
        ':user_id' => $_SESSION['user_id'],  // يجب أن يكون المستخدم مسجل دخول
        ':question' => $question,
        ':answer' => $answer
    ]);

} catch (Exception $e) {
    error_log("DB Insert Error: " . $e->getMessage());
}

?>