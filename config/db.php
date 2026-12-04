<?php
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_strict_mode', '1');
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        ini_set('session.cookie_secure', '1');
    }
    session_start();
}

$localCfg = __DIR__ . '/config.php';
$exCfg    = __DIR__ . '/config.example.php';
if (!file_exists($localCfg) && file_exists($exCfg)) {
    copy($exCfg, $localCfg);
}
if (file_exists($localCfg)) {
    require_once $localCfg;
} else {
    define('LOS_DB_HOST', '127.0.0.1');
    define('LOS_DB_PORT', '3306');
    define('LOS_DB_NAME', 'lifeos_db');
    define('LOS_DB_USER', 'root');
    define('LOS_DB_PASS', '');
    define('LOS_APP_NAME', 'LifeOS');
}

if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'], true)) {
    $_SESSION['los_lang'] = $_GET['lang'];
}
$LOS_LANG = $_SESSION['los_lang'] ?? 'en';
$LOS_DIR  = $LOS_LANG === 'ar' ? 'rtl' : 'ltr';

function los_t(string $en, string $ar): string {
    global $LOS_LANG;
    return $LOS_LANG === 'ar' ? $ar : $en;
}

function los_csrf(): string {
    if (empty($_SESSION['los_csrf'])) {
        $_SESSION['los_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['los_csrf'];
}

function los_verify_csrf(?string $token): bool {
    if (empty($token) || empty($_SESSION['los_csrf'])) {
        return false;
    }
    return hash_equals($_SESSION['los_csrf'], $token);
}

function los_e(?string $val): string {
    return htmlspecialchars((string)$val, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

try {
    $pdoRoot = new PDO("mysql:host=" . LOS_DB_HOST . ";port=" . LOS_DB_PORT . ";charset=utf8mb4", LOS_DB_USER, LOS_DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `" . LOS_DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO("mysql:host=" . LOS_DB_HOST . ";port=" . LOS_DB_PORT . ";dbname=" . LOS_DB_NAME . ";charset=utf8mb4", LOS_DB_USER, LOS_DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    if (!$pdo->query("SHOW TABLES LIKE 'users'")->fetch()) {
        $sqlPath = __DIR__ . '/../sql/lifeos_schema.sql';
        if (file_exists($sqlPath)) {
            $rawSql = file_get_contents($sqlPath);
            $stmts = array_filter(array_map('trim', explode(';', $rawSql)));
            foreach ($stmts as $st) {
                if ($st !== '' && stripos($st, 'CREATE DATABASE') === false && stripos($st, 'USE ') === false) {
                    $pdo->exec($st);
                }
            }
        }
    }

    // Seed Demo User & Complete Personal LifeOS Ecosystem
    $demoEmail = 'sarah@lifeos.app';
    $chkU = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $chkU->execute([$demoEmail]);
    $demoUid = $chkU->fetchColumn();

    if (!$demoUid) {
        $insU = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, bio, focus_minutes_today, flow_score, preferred_lang, theme_variant) VALUES (?, ?, ?, ?, 255, 87, 'en', 'obsidian')");
        $insU->execute([
            'Sarah Jenkins',
            $demoEmail,
            password_hash('LifeOS@2026', PASSWORD_DEFAULT),
            'Product Architect & Mindful Productivity Practitioner building balanced routines and deep-work systems.'
        ]);
        $demoUid = (int)$pdo->lastInsertId();

        // Categories
        $cats = [
            ['Career & Deep Work', 'العمل والتركيز العميق', '#10b981'],
            ['Health & Wellness', 'الصحة والعافية', '#38bdf8'],
            ['Personal Growth', 'التطوير الشخصي', '#a78bfa'],
            ['Finance & Life Admin', 'المالية والتنظيم', '#f59e0b']
        ];
        $catIds = [];
        $insC = $pdo->prepare("INSERT INTO categories (user_id, name_en, name_ar, color_hex) VALUES (?, ?, ?, ?)");
        foreach ($cats as $c) {
            $insC->execute([$demoUid, $c[0], $c[1], $c[2]]);
            $catIds[$c[0]] = (int)$pdo->lastInsertId();
        }

        // Projects
        $insP = $pdo->prepare("INSERT INTO projects (user_id, name_en, name_ar, description_en, description_ar, status, progress_pct, due_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $insP->execute([$demoUid, 'Q2 Product Architecture Rollout', 'إطلاق معمارية المنتج للربع الثاني', 'Core system milestones, UI refinement, and performance benchmarks.', 'مراحل النظام الأساسية وتحسين الواجهات واختبارات الأداء.', 'active', 76, date('Y-m-d', strtotime('+18 days'))]);
        $p1 = (int)$pdo->lastInsertId();
        $insP->execute([$demoUid, 'Holistic Vitality & Fitness Reset', 'برنامج اللياقة والتوازن الصحي', 'Structured strength training, sleep optimization, and hydration habits.', 'تمارين القوة المنتظمة وتحسين النوم والترطيب اليومي.', 'active', 64, date('Y-m-d', strtotime('+30 days'))]);
        $p2 = (int)$pdo->lastInsertId();

        // Tasks (Daily & Weekly Planning)
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $nextWeek = date('Y-m-d', strtotime('+4 days'));
        $insT = $pdo->prepare("INSERT INTO tasks (user_id, category_id, project_id, title_en, title_ar, priority, plan_scope, due_date, due_time, is_completed) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $tasks = [
            [$demoUid, $catIds['Career & Deep Work'], $p1, 'Q2 Proposal Draft — High Priority Architecture', 'مسودة مقترح الربع الثاني — الهندسة المعمارية', 'high', 'daily', $today, '10:00 AM', 0],
            [$demoUid, $catIds['Career & Deep Work'], $p1, 'Team Sync & Design System Audit', 'مزامنة الفريق ومراجعة نظام التصميم', 'medium', 'daily', $today, '11:30 AM', 1],
            [$demoUid, $catIds['Personal Growth'], null, 'Review Research Paper on Cognitive Flow', 'مراجعة الورقة البحثية حول التدفق المعرفي', 'low', 'daily', $today, '03:00 PM', 0],
            [$demoUid, $catIds['Health & Wellness'], $p2, 'Evening Strength & Mobility Session (45m)', 'جلسة تمارين القوة والمرونة المسائية', 'high', 'daily', $tomorrow, '06:00 PM', 0],
            [$demoUid, $catIds['Finance & Life Admin'], null, 'Monthly Savings & Investment Portfolio Review', 'مراجعة المدخرات الشهرية والمحفظة الاستثمارية', 'medium', 'weekly', $nextWeek, '05:00 PM', 0]
        ];
        foreach ($tasks as $tk) {
            $insT->execute($tk);
        }

        // Vision Board & Life Goals
        $insG = $pdo->prepare("INSERT INTO goals (user_id, category_id, title_en, title_ar, target_label_en, target_label_ar, progress_pct, target_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $insG->execute([$demoUid, $catIds['Career & Deep Work'], 'Career — Senior Product Lead', 'المسار المهني — قيادة المنتجات', 'Lead 3 flagship system releases', 'قيادة 3 إصدارات رئيسية للنظام', 82, date('Y-m-d', strtotime('+90 days'))]);
        $insG->execute([$demoUid, $catIds['Health & Wellness'], 'Health — Marathon & Sleep Consistency', 'الصحة — الجري وانتظام النوم', '90% sleep consistency & 10km pace', 'انتظام النوم 90% وجري 10 كم', 74, date('Y-m-d', strtotime('+60 days'))]);
        $insG->execute([$demoUid, $catIds['Personal Growth'], 'Mentorship & Writing — 12 Essays', 'الإرشاد والكتابة — 12 مقالاً', 'Publish 12 technical & design essays', 'نشر 12 مقالاً تقنياً وتصميمياً', 68, date('Y-m-d', strtotime('+120 days'))]);
        $insG->execute([$demoUid, $catIds['Finance & Life Admin'], 'Financial Independence Reserve', 'احتياطي الاستقلال المالي', 'Build 12-month emergency & growth fund', 'بناء صندوق نمو وطوارئ لـ 12 شهراً', 88, date('Y-m-d', strtotime('+150 days'))]);

        // Habits & Habit Records (7-Day Streak Matrix)
        $insH = $pdo->prepare("INSERT INTO habits (user_id, name_en, name_ar, frequency_label, current_streak, best_streak, accent_color) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $habitsData = [
            ['Morning Meditation (15m)', 'تأمل صباحي (15 دقيقة)', 'Daily', 14, 21, '#10b981'],
            ['Deep Work Block (2h)', 'جلسة عمل عميق (ساعتان)', 'Weekdays', 9, 18, '#38bdf8'],
            ['Read 30 Minutes', 'قراءة 30 دقيقة', 'Daily', 19, 25, '#a78bfa'],
            ['Hydration & Nutrition Log', 'تتبع الترطيب والتغذية', 'Daily', 11, 15, '#f59e0b'],
            ['Evening Journaling', 'تدوين اليوميات المسائي', 'Daily', 7, 14, '#10b981']
        ];
        $insHR = $pdo->prepare("INSERT INTO habit_records (habit_id, user_id, log_date, is_done) VALUES (?, ?, ?, ?)");
        foreach ($habitsData as $hd) {
            $insH->execute([$demoUid, $hd[0], $hd[1], $hd[2], $hd[3], $hd[4], $hd[5]]);
            $hid = (int)$pdo->lastInsertId();
            for ($dOff = 6; $dOff >= 0; $dOff--) {
                $dt = date('Y-m-d', strtotime("-{$dOff} days"));
                $done = ($dOff % 4 === 3) ? 0 : 1;
                $insHR->execute([$hid, $demoUid, $dt, $done]);
            }
        }

        // Notes
        $insN = $pdo->prepare("INSERT INTO notes (user_id, category_id, title_en, title_ar, body_en, body_ar, is_pinned) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $insN->execute([
            $demoUid, $catIds['Career & Deep Work'],
            'Deep Work & Flow State Protocol',
            'بروتوكول العمل العميق وحالة التدفق',
            'Block 09:00–11:30 AM for architecture and writing before checking messages. Pair with 50/10 Pomodoro intervals.',
            'تخصيص الفترة من 9:00 إلى 11:30 صباحاً للتصميم المعماري والكتابة قبل فتح الرسائل مع مؤقت بومودورو.',
            1
        ]);
        $insN->execute([
            $demoUid, $catIds['Personal Growth'],
            'Weekly Reflection & Priority Reset',
            'المراجعة الأسبوعية وإعادة ضبط الأولويات',
            'Identify top 3 needle-moving outcomes every Sunday evening and align daily tasks with quarterly vision goals.',
            'تحديد أهم 3 مخرجات مؤثرة مساء كل أحد ومواءمة المهام اليومية مع أهداف الرؤية الفصلية.',
            0
        ]);

        // Achievements
        $insAch = $pdo->prepare("INSERT INTO achievements (user_id, badge_code, title_en, title_ar, description_en, description_ar, is_unlocked) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $insAch->execute([$demoUid, 'FLOW_85', 'Deep Flow Architect', 'مهندس التدفق العميق', 'Achieved 85%+ daily focus efficiency score.', 'تحقيق كفاءة تركيز يومية تتجاوز 85%.', 1]);
        $insAch->execute([$demoUid, 'STREAK_14', 'Two-Week Habit Streak', 'سلسلة التزام لأسبوعين', 'Maintained a 14-day consecutive habit streak.', 'الحفاظ على سلسلة عادات متواصلة لمدة 14 يوماً.', 1]);
        $insAch->execute([$demoUid, 'VISION_80', 'Vision Executor', 'منفذ الرؤية', 'Reached 80%+ progress on a core life goal.', 'الوصول إلى 80% إنجاز في أحد أهداف الحياة الرئيسية.', 1]);
        $insAch->execute([$demoUid, 'ZEN_MASTER', '30-Day Consistency', 'التزام 30 يوماً', 'Complete 30 consecutive days of daily planning.', 'إتمام 30 يوماً متتالياً من التخطيط اليومي.', 0]);

        // Notifications
        $insNotif = $pdo->prepare("INSERT INTO notifications (user_id, title_en, title_ar, is_read) VALUES (?, ?, ?, ?)");
        $insNotif->execute([$demoUid, 'Focus score reached 87% today — High Flow State!', 'وصل مؤشر التركيز اليوم إلى 87% — حالة تدفق عالية!', 0]);
        $insNotif->execute([$demoUid, '14-day streak milestone unlocked on Morning Meditation', 'تم تحقيق سلسلة 14 يوماً في التأمل الصباحي', 0]);

        // Settings
        $insSet = $pdo->prepare("INSERT INTO settings (user_id, setting_key, setting_value) VALUES (?, ?, ?)");
        $insSet->execute([$demoUid, 'pomodoro_work_min', '25']);
        $insSet->execute([$demoUid, 'pomodoro_break_min', '5']);
        $insSet->execute([$demoUid, 'daily_focus_target_min', '240']);
    }

} catch (PDOException $e) {
    die("Database Error: " . los_e($e->getMessage()));
}

function los_require_auth(): int {
    if (empty($_SESSION['los_user_id'])) {
        header('Location: login.php');
        exit;
    }
    return (int)$_SESSION['los_user_id'];
}

function los_current_user(PDO $pdo): ?array {
    if (empty($_SESSION['los_user_id'])) {
        return null;
    }
    $stmt = $pdo->prepare("SELECT id, full_name, email, bio, focus_minutes_today, flow_score, preferred_lang, theme_variant, created_at FROM users WHERE id = ?");
    $stmt->execute([(int)$_SESSION['los_user_id']]);
    $u = $stmt->fetch();
    return $u ?: null;
}
