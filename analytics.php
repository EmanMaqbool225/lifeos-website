<?php
require_once __DIR__ . '/config/db.php';
$uid = los_require_auth();
$user = los_current_user($pdo);
$pageTitle = 'LifeOS — ' . los_t('Analytics & Achievements', 'التحليلات والإنجازات');

$doneTasks = (int)$pdo->query("SELECT COUNT(*) FROM tasks WHERE user_id = $uid AND is_completed = 1")->fetchColumn();
$allTasks  = (int)$pdo->query("SELECT COUNT(*) FROM tasks WHERE user_id = $uid")->fetchColumn();
$rate = $allTasks > 0 ? round(($doneTasks / $allTasks) * 100) : 0;

$achs = $pdo->query("SELECT * FROM achievements WHERE user_id = $uid ORDER BY is_unlocked DESC, id ASC")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<main class="los-content">
  <div class="los-page-head">
    <div>
      <span class="los-kicker">TELEMETRY &amp; MILESTONES</span>
      <h1><?= los_t('Productivity Statistics & Achievements', 'إحصائيات الإنتاجية والأوسمة') ?></h1>
    </div>
  </div>

  <div class="los-grid-3" style="margin-bottom:1.5rem;">
    <div class="los-card"><span><?= los_t('Task Completion Rate', 'نسبة إنجاز المهام') ?></span><strong style="font-size:2rem; color:var(--los-emerald);"><?= $rate ?>%</strong></div>
    <div class="los-card"><span><?= los_t('Daily Focus Minutes', 'دقائق التركيز اليومية') ?></span><strong style="font-size:2rem; color:#38bdf8;"><?= (int)$user['focus_minutes_today'] ?>m</strong></div>
    <div class="los-card"><span><?= los_t('Current Flow Index', 'مؤشر التدفق الحالي') ?></span><strong style="font-size:2rem; color:#a78bfa;"><?= (int)$user['flow_score'] ?>%</strong></div>
  </div>

  <section class="los-card" style="margin-bottom:1.5rem;">
    <h3 style="margin-bottom:1rem;"><?= los_t('Weekly Focus & Habit Momentum', 'منحنى التركيز وزخم العادات') ?></h3>
    <canvas id="dashFlowWaveCanvas" width="1100" height="200"></canvas>
  </section>

  <section class="los-card">
    <h3 style="margin-bottom:1rem;"><?= los_t('Achievements & Badges', 'الإنجازات والأوسمة') ?></h3>
    <div class="los-grid-4">
      <?php foreach ($achs as $ac): ?>
        <div class="los-vision-tile" style="opacity:<?= $ac['is_unlocked'] ? '1' : '0.45' ?>;">
          <span class="los-pill-emerald"><?= $ac['is_unlocked'] ? los_t('UNLOCKED', 'مفتوح') : los_t('LOCKED', 'مقفل') ?></span>
          <h4 style="margin-top:0.5rem;"><?= los_e($LOS_LANG === 'ar' ? $ac['title_ar'] : $ac['title_en']) ?></h4>
          <p style="font-size:0.82rem; margin:0;"><?= los_e($LOS_LANG === 'ar' ? $ac['description_ar'] : $ac['description_en']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<script src="assets/js/charts.js"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
