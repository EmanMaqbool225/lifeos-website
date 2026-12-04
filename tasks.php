<?php
require_once __DIR__ . '/config/db.php';
$uid = los_require_auth();
$pageTitle = 'LifeOS — ' . los_t('Tasks & Daily/Weekly Planner', 'المهام والتخطيط اليومي والأسبوعي');

$scopeFilter = $_GET['scope'] ?? 'all';
$sql = "SELECT t.*, c.name_en AS cat_en, c.name_ar AS cat_ar, p.name_en AS proj_en, p.name_ar AS proj_ar
        FROM tasks t
        LEFT JOIN categories c ON t.category_id = c.id
        LEFT JOIN projects p ON t.project_id = p.id
        WHERE t.user_id = ?";
$params = [$uid];
if (in_array($scopeFilter, ['daily', 'weekly'], true)) {
    $sql .= " AND t.plan_scope = ?";
    $params[] = $scopeFilter;
}
$sql .= " ORDER BY t.is_completed ASC, FIELD(t.priority,'high','medium','low'), t.due_date ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();

$cats  = $pdo->query("SELECT * FROM categories WHERE user_id = $uid")->fetchAll();
$projs = $pdo->query("SELECT * FROM projects WHERE user_id = $uid")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<main class="los-content">
  <div class="los-page-head">
    <div>
      <span class="los-kicker">EXECUTION ENGINE</span>
      <h1><?= los_t('Tasks & Planning', 'المهام والتخطيط اليومي والأسبوعي') ?> (<?= count($tasks) ?>)</h1>
    </div>
    <div style="display:flex; gap:0.5rem;">
      <a href="tasks.php?scope=all" class="los-btn los-btn-xs <?= $scopeFilter === 'all' ? 'los-btn-primary' : 'los-btn-outline' ?>"><?= los_t('All', 'الكل') ?></a>
      <a href="tasks.php?scope=daily" class="los-btn los-btn-xs <?= $scopeFilter === 'daily' ? 'los-btn-primary' : 'los-btn-outline' ?>"><?= los_t('Daily Plan', 'الخطة اليومية') ?></a>
      <a href="tasks.php?scope=weekly" class="los-btn los-btn-xs <?= $scopeFilter === 'weekly' ? 'los-btn-primary' : 'los-btn-outline' ?>"><?= los_t('Weekly Plan', 'الخطة الأسبوعية') ?></a>
    </div>
  </div>

  <div class="los-grid-2" style="align-items:start;">
    <!-- Add Task -->
    <section class="los-card">
      <h3 style="margin-bottom:1rem;"><?= los_t('New Task', 'إضافة مهمة جديدة') ?></h3>
      <form id="createTaskForm">
        <div class="los-form-group">
          <label><?= los_t('Task Title (English)', 'عنوان المهمة (بالإنجليزية)') ?> *</label>
          <input type="text" name="title_en" dir="ltr" required />
        </div>
        <div class="los-form-group">
          <label><?= los_t('Task Title (Arabic)', 'عنوان المهمة (بالعربية)') ?></label>
          <input type="text" name="title_ar" dir="rtl" />
        </div>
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
            <label><?= los_t('Project', 'المشروع') ?></label>
            <select name="project_id">
              <option value=""><?= los_t('None', 'بدون مشروع') ?></option>
              <?php foreach ($projs as $p): ?>
                <option value="<?= (int)$p['id'] ?>"><?= los_e($LOS_LANG === 'ar' ? $p['name_ar'] : $p['name_en']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="los-form-row-2">
          <div class="los-form-group">
            <label><?= los_t('Priority', 'الأولوية') ?></label>
            <select name="priority">
              <option value="high">High</option>
              <option value="medium" selected>Medium</option>
              <option value="low">Low</option>
            </select>
          </div>
          <div class="los-form-group">
            <label><?= los_t('Planning Scope', 'نطاق التخطيط') ?></label>
            <select name="plan_scope">
              <option value="daily"><?= los_t('Daily Plan', 'يومي') ?></option>
              <option value="weekly"><?= los_t('Weekly Plan', 'أسبوعي') ?></option>
            </select>
          </div>
        </div>
        <div class="los-form-row-2">
          <div class="los-form-group">
            <label><?= los_t('Due Date', 'التاريخ') ?></label>
            <input type="date" name="due_date" value="<?= date('Y-m-d') ?>" />
          </div>
          <div class="los-form-group">
            <label><?= los_t('Time', 'الوقت') ?></label>
            <input type="text" name="due_time" dir="ltr" value="10:00 AM" />
          </div>
        </div>
        <button type="submit" class="los-btn los-btn-primary los-btn-block"><?= los_t('Add Task', 'إضافة المهمة') ?></button>
      </form>
    </section>

    <!-- Task List -->
    <section class="los-card">
      <h3 style="margin-bottom:1rem;"><?= los_t('Planned Tasks', 'قائمة المهام') ?></h3>
      <div class="los-prio-list">
        <?php foreach ($tasks as $tk):
          $tName = $LOS_LANG === 'ar' ? ($tk['title_ar'] ?: $tk['title_en']) : $tk['title_en'];
        ?>
          <div class="los-prio-item <?= $tk['is_completed'] ? 'completed' : '' ?>">
            <label class="los-check-wrap">
              <input type="checkbox" class="los-task-cb" data-id="<?= (int)$tk['id'] ?>" <?= $tk['is_completed'] ? 'checked' : '' ?> />
              <div>
                <span><?= los_e($tName) ?></span>
                <small style="display:block; color:var(--los-muted); font-size:0.74rem;" dir="ltr"><?= los_e($tk['due_date']) ?> • <?= los_e($tk['due_time']) ?></small>
              </div>
            </label>
            <div style="display:flex; gap:0.4rem; align-items:center;">
              <span class="los-prio-pill prio-<?= los_e($tk['priority']) ?>"><?= strtoupper(los_e($tk['priority'])) ?></span>
              <button type="button" class="los-del-task-btn" data-id="<?= (int)$tk['id'] ?>" style="background:none;border:none;color:#f87171;cursor:pointer;">×</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
