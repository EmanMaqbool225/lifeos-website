<?php
require_once __DIR__ . '/config/db.php';
$uid = los_require_auth();
$user = los_current_user($pdo);
$pageTitle = 'LifeOS — ' . los_t('Settings', 'الإعدادات');

$stStmt = $pdo->prepare("SELECT setting_key, setting_value FROM settings WHERE user_id = ?");
$stStmt->execute([$uid]);
$prefs = [];
foreach ($stStmt->fetchAll() as $r) { $prefs[$r['setting_key']] = $r['setting_value']; }

require_once __DIR__ . '/includes/header.php';
?>

<main class="los-content">
  <div class="los-page-head">
    <div>
      <span class="los-kicker">SYSTEM PREFERENCES</span>
      <h1><?= los_t('LifeOS Settings', 'إعدادات نظام LifeOS') ?></h1>
    </div>
  </div>

  <div class="los-card" style="max-width:640px;">
    <form id="losSettingsForm">
      <div class="los-form-row-2">
        <div class="los-form-group">
          <label><?= los_t('Language', 'اللغة') ?></label>
          <select name="preferred_lang">
            <option value="en" <?= ($user['preferred_lang'] ?? 'en') === 'en' ? 'selected' : '' ?>>English (LTR)</option>
            <option value="ar" <?= ($user['preferred_lang'] ?? 'en') === 'ar' ? 'selected' : '' ?>>العربية (RTL)</option>
          </select>
        </div>
        <div class="los-form-group">
          <label><?= los_t('Dark Mode Surface', 'نمط الوضع الداكن') ?></label>
          <select name="theme_variant">
            <option value="obsidian" <?= ($user['theme_variant'] ?? 'obsidian') === 'obsidian' ? 'selected' : '' ?>>Obsidian Deep Dark</option>
            <option value="emerald-slate" <?= ($user['theme_variant'] ?? 'obsidian') === 'emerald-slate' ? 'selected' : '' ?>>Emerald Forest Slate</option>
          </select>
        </div>
      </div>

      <div class="los-form-row-2">
        <div class="los-form-group">
          <label><?= los_t('Pomodoro Focus (min)', 'مدة التركيز (دقيقة)') ?></label>
          <input type="number" name="pomodoro_work_min" value="<?= los_e($prefs['pomodoro_work_min'] ?? '25') ?>" min="5" max="90" />
        </div>
        <div class="los-form-group">
          <label><?= los_t('Break Duration (min)', 'مدة الاستراحة (دقيقة)') ?></label>
          <input type="number" name="pomodoro_break_min" value="<?= los_e($prefs['pomodoro_break_min'] ?? '5') ?>" min="1" max="30" />
        </div>
      </div>

      <button type="submit" class="los-btn los-btn-primary"><?= los_t('Save Settings', 'حفظ الإعدادات') ?></button>
    </form>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
