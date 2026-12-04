<?php
require_once __DIR__ . '/config/db.php';
$uid = los_require_auth();
$pageTitle = 'LifeOS — ' . los_t('Goals & Vision Board', 'الأهداف ولوحة الرؤية');
$goals = $pdo->query("SELECT * FROM goals WHERE user_id = $uid ORDER BY id ASC")->fetchAll();
$cats  = $pdo->query("SELECT * FROM categories WHERE user_id = $uid")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="los-content">
  <div class="los-page-head">
    <div>
      <span class="los-kicker">VISION BOARD</span>
      <h1><?= los_t('Life Goals & Quarterly Vision', 'أهداف الحياة ولوحة الرؤية') ?></h1>
    </div>
  </div>

  <div class="los-grid-2" style="align-items:start;">
    <section class="los-card">
      <h3 style="margin-bottom:1rem;"><?= los_t('Add Vision Goal', 'إضافة هدف جديد') ?></h3>
      <form id="createGoalForm">
        <div class="los-form-group"><label><?= los_t('Goal Title (English)', 'عنوان الهدف (بالإنجليزية)') ?> *</label><input type="text" name="title_en" dir="ltr" required /></div>
        <div class="los-form-group"><label><?= los_t('Goal Title (Arabic)', 'عنوان الهدف (بالعربية)') ?></label><input type="text" name="title_ar" dir="rtl" /></div>
        <div class="los-form-row-2">
          <div class="los-form-group">
            <label><?= los_t('Category', 'التصنيف') ?></label>
            <select name="category_id">
              <?php foreach ($cats as $c): ?>
                <option value="<?= (int)$c['id'] ?>"><?= los_e($LOS_LANG === 'ar' ? $c['name_ar'] : $c['name_en']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="los-form-group">
            <label><?= los_t('Initial Progress %', 'نسبة الإنجاز %') ?></label>
            <input type="number" name="progress_pct" value="25" min="0" max="100" />
          </div>
        </div>
        <div class="los-form-group"><label><?= los_t('Milestone Target', 'المعيار المستهدف') ?></label><input type="text" name="target_label_en" /></div>
        <button type="submit" class="los-btn los-btn-primary los-btn-block"><?= los_t('Add to Vision Board', 'إضافة للوحة الرؤية') ?></button>
      </form>
    </section>

    <section class="los-vision-grid-2">
      <?php foreach ($goals as $gl): ?>
        <article class="los-card">
          <div style="display:flex; justify-content:space-between; margin-bottom:0.4rem;">
            <strong><?= los_e($LOS_LANG === 'ar' ? ($gl['title_ar'] ?: $gl['title_en']) : $gl['title_en']) ?></strong>
            <span style="color:var(--los-emerald); font-weight:800;"><?= (int)$gl['progress_pct'] ?>%</span>
          </div>
          <p style="font-size:0.84rem;"><?= los_e($LOS_LANG === 'ar' ? ($gl['target_label_ar'] ?: $gl['target_label_en']) : $gl['target_label_en']) ?></p>
          <div class="los-bar-track"><div class="los-bar-fill" style="width:<?= (int)$gl['progress_pct'] ?>%;"></div></div>
          <input type="range" min="0" max="100" value="<?= (int)$gl['progress_pct'] ?>" class="los-goal-slider" data-id="<?= (int)$gl['id'] ?>" style="margin-top:0.75rem;" />
        </article>
      <?php endforeach; ?>
    </section>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
