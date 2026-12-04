<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/db.php';
}
$currentPage = basename($_SERVER['PHP_SELF']);
$user = los_current_user($pdo);
$isLoggedIn = $user !== null;
$csrfToken = los_csrf();

$notifs = [];
if ($isLoggedIn) {
    $nStmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC LIMIT 5");
    $nStmt->execute([(int)$user['id']]);
    $notifs = $nStmt->fetchAll();
}

$switchLang = $LOS_LANG === 'ar' ? 'en' : 'ar';
$switchLabel = $LOS_LANG === 'ar' ? 'English' : 'العربية';
$qParams = $_GET;
$qParams['lang'] = $switchLang;
$langSwitchUrl = $currentPage . '?' . http_build_query($qParams);
?>
<!DOCTYPE html>
<html lang="<?= los_e($LOS_LANG) ?>" dir="<?= los_e($LOS_DIR) ?>" data-theme="<?= los_e($user['theme_variant'] ?? 'obsidian') ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="<?= los_e($csrfToken) ?>" />
  <title><?= los_e($pageTitle ?? 'LifeOS — Your Personal Life Operating System') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body class="los-body">
  <div class="los-shell">
    <!-- Left Navigation Rail (Matching Reference Left Rail Aesthetic) -->
    <aside class="los-rail" id="losRail">
      <a href="index.php" class="los-rail-brand">
        <span class="los-orb">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/>
          </svg>
        </span>
        <strong>LifeOS</strong>
      </a>

      <nav class="los-rail-nav">
        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>"><?= los_t('Home', 'الرئيسية') ?></a>
        <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>"><?= los_t('Dashboard', 'لوحة التحكم') ?></a>
        <a href="tasks.php" class="<?= $currentPage === 'tasks.php' ? 'active' : '' ?>"><?= los_t('Tasks', 'المهام') ?></a>
        <a href="calendar.php" class="<?= $currentPage === 'calendar.php' ? 'active' : '' ?>"><?= los_t('Calendar', 'التقويم') ?></a>
        <a href="projects.php" class="<?= $currentPage === 'projects.php' ? 'active' : '' ?>"><?= los_t('Projects', 'المشاريع') ?></a>
        <a href="goals.php" class="<?= $currentPage === 'goals.php' ? 'active' : '' ?>"><?= los_t('Goals & Vision', 'الأهداف والرؤية') ?></a>
        <a href="habits.php" class="<?= $currentPage === 'habits.php' ? 'active' : '' ?>"><?= los_t('Habit Grid', 'شبكة العادات') ?></a>
        <a href="analytics.php" class="<?= $currentPage === 'analytics.php' ? 'active' : '' ?>"><?= los_t('Analytics', 'التحليلات') ?></a>
        <a href="notes.php" class="<?= $currentPage === 'notes.php' ? 'active' : '' ?>"><?= los_t('Notes', 'الملاحظات') ?></a>
        <a href="profile.php" class="<?= $currentPage === 'profile.php' ? 'active' : '' ?>"><?= los_t('Profile', 'الملف الشخصي') ?></a>
        <a href="settings.php" class="<?= $currentPage === 'settings.php' ? 'active' : '' ?>"><?= los_t('Settings', 'الإعدادات') ?></a>
      </nav>
    </aside>

    <!-- Main Workspace Column -->
    <div class="los-main">
      <header class="los-topbar">
        <div class="los-topbar-left">
          <button type="button" class="los-mobile-toggle" id="losSidebarBtn" aria-label="Menu">
            <span></span><span></span><span></span>
          </button>
          <span class="los-clock-chip" id="losLiveClock" dir="ltr">--:--</span>
        </div>

        <div class="los-topbar-right">
          <a href="<?= los_e($langSwitchUrl) ?>" class="los-pill-btn"><?= $switchLabel ?></a>

          <?php if ($isLoggedIn): ?>
            <div class="los-notif-box">
              <button type="button" class="los-pill-btn" id="losNotifBtn">
                <span><?= los_t('Alerts', 'التنبيهات') ?> (<?= count($notifs) ?>)</span>
              </button>
              <div class="los-notif-panel" id="losNotifPanel" hidden>
                <div style="display:flex; justify-content:space-between; margin-bottom:0.5rem;">
                  <strong style="font-size:0.82rem;"><?= los_t('Notifications', 'الإشعارات') ?></strong>
                  <button type="button" id="losMarkNotifsBtn" style="background:none;border:none;color:var(--los-emerald);cursor:pointer;font-size:0.76rem;"><?= los_t('Clear', 'تحديد') ?></button>
                </div>
                <?php foreach ($notifs as $nf): ?>
                  <div class="los-notif-row"><?= los_e($LOS_LANG === 'ar' ? $nf['title_ar'] : $nf['title_en']) ?></div>
                <?php endforeach; ?>
              </div>
            </div>

            <a href="profile.php" class="los-user-chip">
              <span class="los-dot"></span>
              <span><?= los_e($user['full_name']) ?></span>
            </a>
            <a href="api/auth.php?action=logout" class="los-btn los-btn-outline los-btn-xs"><?= los_t('Logout', 'خروج') ?></a>
          <?php else: ?>
            <button type="button" class="los-btn los-btn-emerald los-btn-xs" id="losDemoLoginBtn"><?= los_t('Demo Workspace', 'دخول تجريبي') ?></button>
            <a href="login.php" class="los-btn los-btn-outline los-btn-xs"><?= los_t('Login', 'دخول') ?></a>
            <a href="register.php" class="los-btn los-btn-primary los-btn-xs"><?= los_t('Register', 'تسجيل') ?></a>
          <?php endif; ?>
        </div>
      </header>
