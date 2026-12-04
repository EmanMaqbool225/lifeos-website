<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

if (empty($_SESSION['los_user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Authentication required.']);
    exit;
}
$uid = (int)$_SESSION['los_user_id'];

$raw = json_decode(file_get_contents('php://input'), true);
$input = is_array($raw) ? $raw : $_POST;

$csrf = $input['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
if (!los_verify_csrf($csrf)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid CSRF token.']);
    exit;
}

$action = $input['action'] ?? '';

if ($action === 'create_task') {
    $titleEn = trim($input['title_en'] ?? '');
    $titleAr = trim($input['title_ar'] ?? $titleEn);
    $catId   = !empty($input['category_id']) ? (int)$input['category_id'] : null;
    $projId  = !empty($input['project_id']) ? (int)$input['project_id'] : null;
    $prio    = in_array($input['priority'] ?? 'medium', ['low', 'medium', 'high'], true) ? $input['priority'] : 'medium';
    $scope   = in_array($input['plan_scope'] ?? 'daily', ['daily', 'weekly'], true) ? $input['plan_scope'] : 'daily';
    $dueDate = trim($input['due_date'] ?? date('Y-m-d'));
    $dueTime = trim($input['due_time'] ?? '10:00 AM');

    if ($titleEn === '') {
        echo json_encode(['success' => false, 'message' => los_t('Task title required.', 'عنوان المهمة مطلوب.')]);
        exit;
    }

    $pdo->prepare("INSERT INTO tasks (user_id, category_id, project_id, title_en, title_ar, priority, plan_scope, due_date, due_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
        ->execute([$uid, $catId, $projId, $titleEn, $titleAr, $prio, $scope, $dueDate, $dueTime]);
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'toggle_task') {
    $tid = (int)($input['id'] ?? 0);
    if ($tid > 0) {
        $pdo->prepare("UPDATE tasks SET is_completed = 1 - is_completed WHERE id = ? AND user_id = ?")->execute([$tid, $uid]);
        echo json_encode(['success' => true]);
        exit;
    }
}

if ($action === 'delete_task') {
    $tid = (int)($input['id'] ?? 0);
    if ($tid > 0) {
        $pdo->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?")->execute([$tid, $uid]);
        echo json_encode(['success' => true]);
        exit;
    }
}

if ($action === 'create_project') {
    $nameEn = trim($input['name_en'] ?? '');
    $nameAr = trim($input['name_ar'] ?? $nameEn);
    $descEn = trim($input['description_en'] ?? '');
    $due    = trim($input['due_date'] ?? date('Y-m-d', strtotime('+14 days')));
    if ($nameEn !== '') {
        $pdo->prepare("INSERT INTO projects (user_id, name_en, name_ar, description_en, description_ar, status, progress_pct, due_date) VALUES (?, ?, ?, ?, ?, 'active', 15, ?)")
            ->execute([$uid, $nameEn, $nameAr, $descEn, $descEn, $due]);
        echo json_encode(['success' => true]);
        exit;
    }
}

if ($action === 'update_project_progress') {
    $pid  = (int)($input['id'] ?? 0);
    $prog = max(0, min(100, (int)($input['progress_pct'] ?? 0)));
    $st   = $prog >= 100 ? 'completed' : 'active';
    if ($pid > 0) {
        $pdo->prepare("UPDATE projects SET progress_pct = ?, status = ? WHERE id = ? AND user_id = ?")->execute([$prog, $st, $pid, $uid]);
        echo json_encode(['success' => true]);
        exit;
    }
}

if ($action === 'create_goal') {
    $titleEn = trim($input['title_en'] ?? '');
    $titleAr = trim($input['title_ar'] ?? $titleEn);
    $catId   = !empty($input['category_id']) ? (int)$input['category_id'] : null;
    $target  = trim($input['target_label_en'] ?? '');
    $prog    = max(0, min(100, (int)($input['progress_pct'] ?? 20)));
    if ($titleEn !== '') {
        $pdo->prepare("INSERT INTO goals (user_id, category_id, title_en, title_ar, target_label_en, target_label_ar, progress_pct, target_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute([$uid, $catId, $titleEn, $titleAr, $target, $target, $prog, date('Y-m-d', strtotime('+60 days'))]);
        echo json_encode(['success' => true]);
        exit;
    }
}

if ($action === 'update_goal_progress') {
    $gid  = (int)($input['id'] ?? 0);
    $prog = max(0, min(100, (int)($input['progress_pct'] ?? 0)));
    if ($gid > 0) {
        $pdo->prepare("UPDATE goals SET progress_pct = ? WHERE id = ? AND user_id = ?")->execute([$prog, $gid, $uid]);
        echo json_encode(['success' => true]);
        exit;
    }
}

if ($action === 'create_habit') {
    $nameEn = trim($input['name_en'] ?? '');
    $nameAr = trim($input['name_ar'] ?? $nameEn);
    $color  = trim($input['accent_color'] ?? '#10b981');
    if ($nameEn !== '') {
        $pdo->prepare("INSERT INTO habits (user_id, name_en, name_ar, current_streak, best_streak, accent_color) VALUES (?, ?, ?, 1, 1, ?)")
            ->execute([$uid, $nameEn, $nameAr, $color]);
        $hid = (int)$pdo->lastInsertId();
        $pdo->prepare("INSERT IGNORE INTO habit_records (habit_id, user_id, log_date, is_done) VALUES (?, ?, ?, 1)")
            ->execute([$hid, $uid, date('Y-m-d')]);
        echo json_encode(['success' => true]);
        exit;
    }
}

if ($action === 'toggle_habit_day') {
    $hid  = (int)($input['habit_id'] ?? 0);
    $date = trim($input['log_date'] ?? date('Y-m-d'));
    if ($hid > 0) {
        $chk = $pdo->prepare("SELECT id, is_done FROM habit_records WHERE habit_id = ? AND user_id = ? AND log_date = ?");
        $chk->execute([$hid, $uid, $date]);
        $row = $chk->fetch();
        if ($row) {
            $newState = $row['is_done'] ? 0 : 1;
            $pdo->prepare("UPDATE habit_records SET is_done = ? WHERE id = ?")->execute([$newState, (int)$row['id']]);
        } else {
            $newState = 1;
            $pdo->prepare("INSERT INTO habit_records (habit_id, user_id, log_date, is_done) VALUES (?, ?, ?, 1)")->execute([$hid, $uid, $date]);
        }
        $delta = $newState === 1 ? 1 : -1;
        $pdo->prepare("UPDATE habits SET current_streak = GREATEST(0, current_streak + ?), best_streak = GREATEST(best_streak, current_streak + ?) WHERE id = ? AND user_id = ?")
            ->execute([$delta, $delta, $hid, $uid]);
        echo json_encode(['success' => true]);
        exit;
    }
}

if ($action === 'create_note') {
    $titleEn = trim($input['title_en'] ?? '');
    $titleAr = trim($input['title_ar'] ?? $titleEn);
    $bodyEn  = trim($input['body_en'] ?? '');
    $catId   = !empty($input['category_id']) ? (int)$input['category_id'] : null;
    if ($titleEn !== '') {
        $pdo->prepare("INSERT INTO notes (user_id, category_id, title_en, title_ar, body_en, body_ar) VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([$uid, $catId, $titleEn, $titleAr, $bodyEn, $bodyEn]);
        echo json_encode(['success' => true]);
        exit;
    }
}

if ($action === 'delete_note') {
    $nid = (int)($input['id'] ?? 0);
    if ($nid > 0) {
        $pdo->prepare("DELETE FROM notes WHERE id = ? AND user_id = ?")->execute([$nid, $uid]);
        echo json_encode(['success' => true]);
        exit;
    }
}

if ($action === 'log_pomodoro') {
    $mins = max(1, min(120, (int)($input['minutes'] ?? 25)));
    $pdo->prepare("UPDATE users SET focus_minutes_today = focus_minutes_today + ?, flow_score = LEAST(100, flow_score + 2) WHERE id = ?")
        ->execute([$mins, $uid]);
    $pdo->prepare("INSERT INTO notifications (user_id, title_en, title_ar) VALUES (?, ?, ?)")
        ->execute([$uid, "Completed {$mins}m Pomodoro focus session", "أتممت جلسة تركيز بومودورو لمدة {$mins} دقيقة"]);
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'mark_notifs_read') {
    $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?")->execute([$uid]);
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'update_profile') {
    $name = trim($input['full_name'] ?? '');
    $bio  = trim($input['bio'] ?? '');
    if ($name !== '') {
        $pdo->prepare("UPDATE users SET full_name = ?, bio = ? WHERE id = ?")->execute([$name, $bio, $uid]);
        $_SESSION['los_user_name'] = $name;
        echo json_encode(['success' => true]);
        exit;
    }
}

if ($action === 'save_settings') {
    $lang  = in_array($input['preferred_lang'] ?? 'en', ['en', 'ar'], true) ? $input['preferred_lang'] : 'en';
    $theme = in_array($input['theme_variant'] ?? 'obsidian', ['obsidian', 'emerald-slate'], true) ? $input['theme_variant'] : 'obsidian';
    $pWork = max(5, min(90, (int)($input['pomodoro_work_min'] ?? 25)));
    $pBrk  = max(1, min(30, (int)($input['pomodoro_break_min'] ?? 5)));

    $pdo->prepare("UPDATE users SET preferred_lang = ?, theme_variant = ? WHERE id = ?")->execute([$lang, $theme, $uid]);
    $_SESSION['los_lang'] = $lang;

    $upS = $pdo->prepare("INSERT INTO settings (user_id, setting_key, setting_value) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    $upS->execute([$uid, 'pomodoro_work_min', (string)$pWork]);
    $upS->execute([$uid, 'pomodoro_break_min', (string)$pBrk]);

    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Unknown action']);
