<?php
require_once __DIR__ . '/config/db.php';
$uid = los_require_auth();
$pageTitle = 'LifeOS — ' . los_t('Habit Tracker & Streaks', 'تتبع العادات وسلاسل الالتزام');

$habits = $pdo->query("SELECT * FROM habits WHERE user_id = $uid ORDER BY id ASC")->fetchAll();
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

require_once __DIR__ . '/includes/header.php';
?>

<main class="los-content">
  <div class="los-page-head">
    <div>
      <span class="los-kicker">CONSISTENCY ENGINE</span>
      <h1><?= los_t('Habit Grid & Streak Tracking', 'شبكة العادات وسلاسل الالتزام') ?></h1>
    </div>
  </div>

  <div class="los-grid-2" style="align-items:start;">
    <section class="los-card">
      <h3 style="margin-bottom:1rem;"><?= los_t('Create Habit', 'إضافة عادة يومية') ?></h3>
      <form id="createHabitForm">
        <div class="los-form-group"><label><?= los_t('Habit Name (English)', 'اسم العادة (بالإنجليزية)') ?> *</label><input type="text" name="name_en" dir="ltr" required /></div>
        <div class="los-form-group"><label><?= los_t('Habit Name (Arabic)', 'اسم العادة (بالعربية)') ?></label><input type="text" name="name_ar" dir="rtl" /></div>
        <div class="los-form-group">
          <label><?= los_t('Dot Glow Color', 'لون المؤشر') ?></label>
          <select name="accent_color">
            <option value="#10b981">Emerald Green</option>
            <option value="#38bdf8">Sky Blue</option>
            <option value="#a78bfa">Soft Violet</option>
            <option value="#f59e0b">Warm Amber</option>
          </select>
        </div>
        <button type="submit" class="los-btn los-btn-primary los-btn-block"><?= los_t('Add Habit', 'إضافة العادة') ?></button>
      </form>
    </section>

    <section class="los-card">
      <h3 style="margin-bottom:1rem;"><?= los_t('7-Day Habit Completion Grid', 'شبكة الإنجاز لآخر 7 أيام') ?></h3>
      <div class="los-habit-matrix">
        <div class="los-hm-header">
          <span><?= los_t('Habit / Streak', 'العادة / السلسلة') ?></span>
          <?php foreach ($days7 as $dStr): ?>
            <span dir="ltr"><?= date('d', strtotime($dStr)) ?></span>
          <?php endforeach; ?>
        </div>
        <?php foreach ($habits as $hb): ?>
          <div class="los-hm-row">
            <div>
              <strong style="font-size:0.86rem; display:block;"><?= los_e($LOS_LANG === 'ar' ? ($hb['name_ar'] ?: $hb['name_en']) : $hb['name_en']) ?></strong>
              <small style="color:var(--los-emerald); font-size:0.74rem;"><?= (int)$hb['current_streak'] ?> <?= los_t('day streak', 'يوم متتالي') ?></small>
            </div>
            <?php foreach ($days7 as $dStr):
              $done = !empty($recMap[$hb['id']][$dStr]);
            ?>
              <button type="button" class="los-hm-dot <?= $done ? 'done' : '' ?>" style="--dot-col: <?= los_e($hb['accent_color']) ?>;" data-habit-id="<?= (int)$hb['id'] ?>" data-date="<?= $dStr ?>"></button>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
