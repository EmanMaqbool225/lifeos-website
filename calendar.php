<?php
require_once __DIR__ . '/config/db.php';
$uid = los_require_auth();
$pageTitle = 'LifeOS — ' . los_t('Monthly Calendar', 'التقويم الشهري');

$year  = (int)date('Y');
$month = (int)date('m');
$daysInMonth = (int)date('t');
$firstWeekday = (int)date('w', strtotime("$year-$month-01"));

$tStmt = $pdo->prepare("SELECT title_en, title_ar, due_date, priority FROM tasks WHERE user_id = ? AND due_date LIKE ?");
$tStmt->execute([$uid, sprintf('%04d-%02d-%%', $year, $month)]);
$byDate = [];
foreach ($tStmt->fetchAll() as $row) {
    $byDate[$row['due_date']][] = $row;
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="los-content">
  <div class="los-page-head">
    <div>
      <span class="los-kicker">TEMPORAL SCHEDULE</span>
      <h1><?= date('F Y') ?> — <?= los_t('LifeOS Calendar', 'تقويم المهام والمواعيد') ?></h1>
    </div>
    <a href="tasks.php" class="los-btn los-btn-primary los-btn-sm">+ <?= los_t('Schedule Task', 'جدولة مهمة') ?></a>
  </div>

  <div class="los-card">
    <div class="los-cal-grid">
      <?php foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $wd): ?>
        <div class="los-cal-head"><?= $wd ?></div>
      <?php endforeach; ?>
      <?php for ($b = 0; $b < $firstWeekday; $b++): ?>
        <div class="los-cal-cell empty"></div>
      <?php endfor; ?>
      <?php for ($d = 1; $d <= $daysInMonth; $d++):
        $iso = sprintf('%04d-%02d-%02d', $year, $month, $d);
        $isToday = ($iso === date('Y-m-d'));
      ?>
        <div class="los-cal-cell <?= $isToday ? 'today' : '' ?>">
          <strong dir="ltr"><?= $d ?></strong>
          <?php if (!empty($byDate[$iso])): ?>
            <?php foreach ($byDate[$iso] as $ev): ?>
              <div class="los-cal-ev prio-<?= los_e($ev['priority']) ?>">
                <?= los_e(mb_substr($LOS_LANG === 'ar' ? ($ev['title_ar'] ?: $ev['title_en']) : $ev['title_en'], 0, 22)) ?>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      <?php endfor; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
