<?php
require_once __DIR__ . '/config/db.php';
$uid = los_require_auth();
$user = los_current_user($pdo);
$pageTitle = 'LifeOS — ' . los_t('Dashboard', 'لوحة التحكم');

$todayTasks = $pdo->query("SELECT t.*, c.color_hex FROM tasks t LEFT JOIN categories c ON t.category_id = c.id WHERE t.user_id = $uid ORDER BY t.is_completed ASC, FIELD(t.priority,'high','medium','low') LIMIT 5")->fetchAll();
$goals = $pdo->query("SELECT * FROM goals WHERE user_id = $uid ORDER BY id ASC LIMIT 4")->fetchAll();
$habits = $pdo->query("SELECT * FROM habits WHERE user_id = $uid ORDER BY id ASC LIMIT 5")->fetchAll();

// Last 7 days dates for Habit Grid
$days7 = [];
for ($i = 6; $i >= 0; $i--) {
    $days7[] = date('Y-m-d', strtotime("-{$i} days"));
}
$recStmt = $pdo->prepare("SELECT habit_id, log_date, is_done FROM habit_records WHERE user_id = ? AND log_date >= ?");
$recStmt->execute([$uid, $days7[0]]);
$recMap = [];
foreach ($recStmt->fetchAll() as $r) {
    $recMap[$r['habit_id']][$r['log_date']] = (int)$r['is_done'];
}

$focusHrs = floor(((int)$user['focus_minutes_today']) / 60);
$focusMin = ((int)$user['focus_minutes_today']) % 60;
$flowScore = (int)$user['flow_score'];

require_once __DIR__ . '/includes/header.php';
?>

<main class="los-content">
  <!-- Top Greeting & Quick Focus Bar (Matching Reference Top Aesthetic) -->
  <div class="los-greeting-banner">
    <div>
      <span class="los-kicker"><?= los_t('PERSONAL OPERATING SYSTEM', 'نظام التشغيل الشخصي') ?></span>
      <h1><?= los_t('Hello, ', 'مرحباً، ') ?><?= los_e($user['full_name']) ?></h1>
      <p style="margin:0;"><?= los_t('Stay aligned with your top priorities, habit streaks, and quarterly vision.', 'حافظ على تركيزك مع أهم أولوياتك وسلسلة عاداتك ورؤيتك الفصلية.') ?></p>
    </div>

    <!-- Built-in Pomodoro Focus Timer Widget -->
    <div class="los-pomo-widget">
      <div>
        <small style="color:var(--los-emerald); font-weight:700;"><?= los_t('POMODORO DEEP WORK', 'مؤقت بومودورو') ?></small>
        <div class="los-pomo-time" id="pomoDisplay" dir="ltr">25:00</div>
      </div>
      <div style="display:flex; gap:0.4rem;">
        <button type="button" class="los-btn los-btn-primary los-btn-xs" id="pomoStartBtn"><?= los_t('Start', 'ابدأ') ?></button>
        <button type="button" class="los-btn los-btn-outline los-btn-xs" id="pomoResetBtn"><?= los_t('Reset', 'إعادة') ?></button>
        <button type="button" class="los-btn los-btn-emerald los-btn-xs" id="pomoCompleteBtn"><?= los_t('+25m Log', 'تسجيل') ?></button>
      </div>
    </div>
  </div>

  <!-- Row 1: Focus Gauge Card + 7-Day Habit Grid Card (Matching Reference Left/Center Cards) -->
  <div class="los-grid-2" style="margin-top:1.35rem;">
    <!-- Focus Ring Card -->
    <section class="los-card">
      <div class="los-card-head">
        <h3><?= los_t('Focus', 'مؤشر التركيز') ?></h3>
        <a href="analytics.php" class="los-link-sm"><?= los_t('Analytics', 'التحليلات') ?></a>
      </div>
      <div class="los-focus-flex">
        <div class="los-ring-wrap">
          <svg viewBox="0 0 120 120" class="los-ring-svg">
            <defs>
              <linearGradient id="losRingGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#10b981"/>
                <stop offset="50%" stop-color="#38bdf8"/>
                <stop offset="100%" stop-color="#a78bfa"/>
              </linearGradient>
            </defs>
            <circle cx="60" cy="60" r="48" class="los-ring-bg"/>
            <circle cx="60" cy="60" r="48" class="los-ring-fg" stroke="url(#losRingGrad)"
                    stroke-dasharray="301.6"
                    stroke-dashoffset="<?= 301.6 * (1 - ($flowScore / 100)) ?>"/>
          </svg>
          <div class="los-ring-center">
            <strong><?= $flowScore ?>%</strong>
          </div>
        </div>
        <div class="los-focus-stats">
          <div>
            <small><?= los_t('Deep Work', 'العمل العميق') ?></small>
            <strong dir="ltr"><?= $focusHrs ?>h <?= $focusMin ?>m</strong>
          </div>
          <div>
            <small><?= los_t('Flow State', 'حالة التدفق') ?></small>
            <strong style="color:var(--los-emerald);"><?= $flowScore >= 80 ? los_t('High', 'مرتفع') : los_t('Steady', 'مستقر') ?></strong>
          </div>
        </div>
      </div>
    </section>

    <!-- 7-Day Habit Grid Matrix Card (Matching Reference Habit Grid) -->
    <section class="los-card">
      <div class="los-card-head">
        <h3><?= los_t('Habit Grid', 'شبكة العادات') ?></h3>
        <a href="habits.php" class="los-link-sm"><?= los_t('Manage Habits', 'إدارة العادات') ?></a>
      </div>
      <div class="los-habit-matrix">
        <div class="los-hm-header">
          <span></span>
          <?php foreach ($days7 as $dStr): ?>
            <span dir="ltr"><?= date('D', strtotime($dStr)) ?></span>
          <?php endforeach; ?>
        </div>
        <?php foreach ($habits as $hb):
          $hName = $LOS_LANG === 'ar' ? ($hb['name_ar'] ?: $hb['name_en']) : $hb['name_en'];
        ?>
          <div class="los-hm-row">
            <span class="los-hm-label"><?= los_e($hName) ?></span>
            <?php foreach ($days7 as $dStr):
              $isDone = !empty($recMap[$hb['id']][$dStr]);
            ?>
              <button type="button"
                      class="los-hm-dot <?= $isDone ? 'done' : '' ?>"
                      style="--dot-col: <?= los_e($hb['accent_color']) ?>;"
                      data-habit-id="<?= (int)$hb['id'] ?>"
                      data-date="<?= $dStr ?>"
                      title="<?= $dStr ?>"></button>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </div>

  <!-- Row 2: Today's Priorities + Vision Board Progress (Matching Reference Right-Side Cards) -->
  <div class="los-grid-2" style="margin-top:1.35rem;">
    <!-- Today's Priorities -->
    <section class="los-card">
      <div class="los-card-head">
        <h3><?= los_t("Today's Priorities", 'أولويات اليوم') ?></h3>
        <a href="tasks.php" class="los-link-sm">+ <?= los_t('Add Task', 'إضافة مهمة') ?></a>
      </div>
      <div class="los-prio-list">
        <?php foreach ($todayTasks as $tk):
          $tName = $LOS_LANG === 'ar' ? ($tk['title_ar'] ?: $tk['title_en']) : $tk['title_en'];
        ?>
          <div class="los-prio-item <?= $tk['is_completed'] ? 'completed' : '' ?>">
            <label class="los-check-wrap">
              <input type="checkbox" class="los-task-cb" data-id="<?= (int)$tk['id'] ?>" <?= $tk['is_completed'] ? 'checked' : '' ?> />
              <span><?= los_e($tName) ?></span>
            </label>
            <span class="los-prio-pill prio-<?= los_e($tk['priority']) ?>"><?= strtoupper(los_e($tk['priority'])) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Vision Board Progress -->
    <section class="los-card">
      <div class="los-card-head">
        <h3><?= los_t('Vision Board Progress', 'تقدم لوحة الرؤية والأهداف') ?></h3>
        <a href="goals.php" class="los-link-sm"><?= los_t('All Goals', 'كل الأهداف') ?></a>
      </div>
      <div class="los-vision-grid-2">
        <?php foreach ($goals as $gl):
          $gTitle = $LOS_LANG === 'ar' ? ($gl['title_ar'] ?: $gl['title_en']) : $gl['title_en'];
          $gSub   = $LOS_LANG === 'ar' ? ($gl['target_label_ar'] ?: $gl['target_label_en']) : $gl['target_label_en'];
        ?>
          <div class="los-vision-tile">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.35rem;">
              <strong style="font-size:0.86rem;"><?= los_e($gTitle) ?></strong>
              <span style="color:var(--los-emerald); font-weight:700; font-size:0.8rem;"><?= (int)$gl['progress_pct'] ?>%</span>
            </div>
            <div class="los-bar-track">
              <div class="los-bar-fill" style="width:<?= (int)$gl['progress_pct'] ?>%;"></div>
            </div>
            <small style="color:var(--los-muted); font-size:0.74rem; display:block; margin-top:0.35rem;"><?= los_e($gSub) ?></small>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </div>

  <!-- Row 3: Flow & Rhythm Wave Graph (Matching Reference Bottom Wave Graph) -->
  <section class="los-card" style="margin-top:1.35rem;">
    <div class="los-card-head">
      <h3><?= los_t('Flow & Productivity Rhythm', 'منحنى التدفق والإنتاجية الأسبوعي') ?></h3>
      <span class="los-pill-emerald">PEAK FLOW • 87%</span>
    </div>
    <canvas id="dashFlowWaveCanvas" width="1100" height="190"></canvas>
  </section>
</main>

<script src="assets/js/charts.js"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
