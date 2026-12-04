<?php
require_once __DIR__ . '/../config/db.php';

if (($_GET['action'] ?? '') === 'logout') {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
    }
    session_destroy();
    header('Location: ../login.php');
    exit;
}

header('Content-Type: application/json; charset=utf-8');
$raw = json_decode(file_get_contents('php://input'), true);
$input = is_array($raw) ? $raw : $_POST;

$csrf = $input['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
if (!los_verify_csrf($csrf)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid CSRF token.']);
    exit;
}

$action = $input['action'] ?? '';

if ($action === 'demo_login') {
    $stmt = $pdo->prepare("SELECT id, full_name, preferred_lang FROM users WHERE email = ?");
    $stmt->execute(['sarah@lifeos.app']);
    $u = $stmt->fetch();
    if ($u) {
        session_regenerate_id(true);
        $_SESSION['los_user_id'] = (int)$u['id'];
        $_SESSION['los_user_name'] = $u['full_name'];
        $_SESSION['los_lang'] = $u['preferred_lang'] ?: 'en';
        echo json_encode(['success' => true, 'redirect' => 'dashboard.php']);
        exit;
    }
}

if ($action === 'login') {
    $email = filter_var(trim($input['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $pass  = (string)($input['password'] ?? '');

    if (!$email || $pass === '') {
        echo json_encode(['success' => false, 'message' => los_t('Valid email and password required.', 'يرجى إدخال بريد إلكتروني وكلمة مرور صحيحة.')]);
        exit;
    }

    $stmt = $pdo->prepare("SELECT id, full_name, password_hash, preferred_lang FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['los_user_id'] = (int)$user['id'];
        $_SESSION['los_user_name'] = $user['full_name'];
        $_SESSION['los_lang'] = $user['preferred_lang'] ?: 'en';
        echo json_encode(['success' => true, 'redirect' => 'dashboard.php']);
        exit;
    }

    echo json_encode(['success' => false, 'message' => los_t('Invalid email or password.', 'بيانات الدخول غير صحيحة.')]);
    exit;
}

if ($action === 'register') {
    $name  = trim($input['full_name'] ?? '');
    $email = filter_var(trim($input['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $pass  = (string)($input['password'] ?? '');

    if (mb_strlen($name) < 2 || !$email || strlen($pass) < 8) {
        echo json_encode(['success' => false, 'message' => los_t('Provide a valid name, email, and 8+ char password.', 'يرجى إدخال اسم وبريد إلكتروني صحيحين وكلمة مرور من 8 أحرف فأكثر.')]);
        exit;
    }

    $chk = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $chk->execute([$email]);
    if ($chk->fetch()) {
        echo json_encode(['success' => false, 'message' => los_t('Email is already registered.', 'البريد الإلكتروني مسجل مسبقاً.')]);
        exit;
    }

    $ins = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, bio) VALUES (?, ?, ?, ?)");
    $ins->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), 'Personal LifeOS workspace.']);
    $newId = (int)$pdo->lastInsertId();

    // Starter category, task, habit, achievement & settings
    $pdo->prepare("INSERT INTO categories (user_id, name_en, name_ar, color_hex) VALUES (?, 'Focus & Work', 'العمل والتركيز', '#10b981')")->execute([$newId]);
    $catId = (int)$pdo->lastInsertId();
    $pdo->prepare("INSERT INTO tasks (user_id, category_id, title_en, title_ar, priority, plan_scope, due_date, due_time) VALUES (?, ?, 'Plan Top 3 Daily Priorities', 'تحديد أهم 3 أولويات يومية', 'high', 'daily', ?, '09:00 AM')")
        ->execute([$newId, $catId, date('Y-m-d')]);
    $pdo->prepare("INSERT INTO habits (user_id, name_en, name_ar, current_streak, best_streak) VALUES (?, 'Daily Deep Focus (60m)', 'تركيز عميق يومي (60 دقيقة)', 1, 1)")->execute([$newId]);
    $pdo->prepare("INSERT INTO achievements (user_id, badge_code, title_en, title_ar, description_en, description_ar, is_unlocked) VALUES (?, 'WELCOME', 'LifeOS Initiated', 'بداية نظام الحياة', 'Initialized your personal LifeOS operating system.', 'تهيئة نظام LifeOS الشخصي بنجاح.', 1)")->execute([$newId]);
    $pdo->prepare("INSERT INTO settings (user_id, setting_key, setting_value) VALUES (?, 'pomodoro_work_min', '25'), (?, 'pomodoro_break_min', '5')")->execute([$newId, $newId]);

    session_regenerate_id(true);
    $_SESSION['los_user_id'] = $newId;
    $_SESSION['los_user_name'] = $name;

    echo json_encode(['success' => true, 'redirect' => 'dashboard.php']);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid action']);
