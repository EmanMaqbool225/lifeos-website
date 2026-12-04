<?php
require_once __DIR__ . '/config/db.php';
$uid = los_require_auth();
$pageTitle = 'LifeOS — ' . los_t('Notes & Journal', 'الملاحظات والتدوين');
$notes = $pdo->query("SELECT * FROM notes WHERE user_id = $uid ORDER BY is_pinned DESC, id DESC")->fetchAll();
$cats  = $pdo->query("SELECT * FROM categories WHERE user_id = $uid")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="los-content">
  <div class="los-page-head">
    <div>
      <span class="los-kicker">KNOWLEDGE VAULT</span>
      <h1><?= los_t('Personal Notes & Reflections', 'الملاحظات والتأملات الشخصية') ?></h1>
    </div>
  </div>

  <div class="los-grid-2" style="align-items:start;">
    <section class="los-card">
      <h3 style="margin-bottom:1rem;"><?= los_t('New Note', 'ملاحظة جديدة') ?></h3>
      <form id="createNoteForm">
        <div class="los-form-group"><label><?= los_t('Title (English)', 'العنوان (بالإنجليزية)') ?> *</label><input type="text" name="title_en" dir="ltr" required /></div>
        <div class="los-form-group"><label><?= los_t('Title (Arabic)', 'العنوان (بالعربية)') ?></label><input type="text" name="title_ar" dir="rtl" /></div>
        <div class="los-form-group">
          <label><?= los_t('Category', 'التصنيف') ?></label>
          <select name="category_id">
            <?php foreach ($cats as $c): ?>
              <option value="<?= (int)$c['id'] ?>"><?= los_e($LOS_LANG === 'ar' ? $c['name_ar'] : $c['name_en']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="los-form-group"><label><?= los_t('Content', 'المحتوى') ?></label><textarea name="body_en" rows="4" required></textarea></div>
        <button type="submit" class="los-btn los-btn-primary los-btn-block"><?= los_t('Save Note', 'حفظ الملاحظة') ?></button>
      </form>
    </section>

    <section style="display:flex; flex-direction:column; gap:1rem;">
      <?php foreach ($notes as $nt): ?>
        <article class="los-card">
          <div style="display:flex; justify-content:space-between; align-items:center;">
            <h3><?= los_e($LOS_LANG === 'ar' ? ($nt['title_ar'] ?: $nt['title_en']) : $nt['title_en']) ?></h3>
            <button type="button" class="los-del-note-btn" data-id="<?= (int)$nt['id'] ?>" style="background:none;border:none;color:#f87171;cursor:pointer;">×</button>
          </div>
          <p><?= nl2br(los_e($LOS_LANG === 'ar' ? ($nt['body_ar'] ?: $nt['body_en']) : $nt['body_en'])) ?></p>
          <small style="color:var(--los-muted);"><?= los_e($nt['updated_at']) ?></small>
        </article>
      <?php endforeach; ?>
    </section>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
