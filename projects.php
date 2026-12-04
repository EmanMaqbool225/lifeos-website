<?php
require_once __DIR__ . '/config/db.php';
$uid = los_require_auth();
$pageTitle = 'LifeOS — ' . los_t('Projects', 'المشاريع');
$projects = $pdo->query("SELECT * FROM projects WHERE user_id = $uid ORDER BY id DESC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="los-content">
  <div class="los-page-head">
    <div>
      <span class="los-kicker">PROJECT MILESTONES</span>
      <h1><?= los_t('Active Projects', 'المشاريع النشطة') ?> (<?= count($projects) ?>)</h1>
    </div>
  </div>

  <div class="los-grid-2" style="align-items:start;">
    <section class="los-card">
      <h3 style="margin-bottom:1rem;"><?= los_t('Create Project', 'إنشاء مشروع جديد') ?></h3>
      <form id="createLosProjectForm">
        <div class="los-form-group"><label><?= los_t('Project Name (English)', 'اسم المشروع (بالإنجليزية)') ?> *</label><input type="text" name="name_en" dir="ltr" required /></div>
        <div class="los-form-group"><label><?= los_t('Project Name (Arabic)', 'اسم المشروع (بالعربية)') ?></label><input type="text" name="name_ar" dir="rtl" /></div>
        <div class="los-form-group"><label><?= los_t('Description', 'الوصف') ?></label><textarea name="description_en" rows="2"></textarea></div>
        <div class="los-form-group"><label><?= los_t('Target Date', 'تاريخ التسليم') ?></label><input type="date" name="due_date" value="<?= date('Y-m-d', strtotime('+21 days')) ?>" /></div>
        <button type="submit" class="los-btn los-btn-primary los-btn-block"><?= los_t('Create Project', 'إنشاء المشروع') ?></button>
      </form>
    </section>

    <section style="display:flex; flex-direction:column; gap:1rem;">
      <?php foreach ($projects as $pr):
        $pName = $LOS_LANG === 'ar' ? ($pr['name_ar'] ?: $pr['name_en']) : $pr['name_en'];
      ?>
        <article class="los-card">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.4rem;">
            <span class="los-pill-emerald"><?= strtoupper(los_e($pr['status'])) ?></span>
            <small style="color:var(--los-muted);" dir="ltr">Due: <?= los_e($pr['due_date']) ?></small>
          </div>
          <h3><?= los_e($pName) ?></h3>
          <p><?= los_e($LOS_LANG === 'ar' ? ($pr['description_ar'] ?: $pr['description_en']) : $pr['description_en']) ?></p>
          <div class="los-bar-track"><div class="los-bar-fill" style="width:<?= (int)$pr['progress_pct'] ?>%;"></div></div>
          <div style="display:flex; justify-content:space-between; align-items:center; margin-top:0.75rem;">
            <strong><?= (int)$pr['progress_pct'] ?>%</strong>
            <input type="range" min="0" max="100" value="<?= (int)$pr['progress_pct'] ?>" class="los-proj-slider" data-id="<?= (int)$pr['id'] ?>" style="max-width:200px;" />
          </div>
        </article>
      <?php endforeach; ?>
    </section>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
