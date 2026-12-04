<?php
require_once __DIR__ . '/config/db.php';
$uid = los_require_auth();
$user = los_current_user($pdo);
$pageTitle = 'LifeOS — ' . los_t('Profile', 'الملف الشخصي');
require_once __DIR__ . '/includes/header.php';
?>

<main class="los-content">
  <div class="los-page-head">
    <div>
      <span class="los-kicker">IDENTITY</span>
      <h1><?= los_e($user['full_name']) ?></h1>
    </div>
  </div>

  <div class="los-card" style="max-width:640px;">
    <form id="losProfileForm">
      <div class="los-form-group"><label><?= los_t('Full Name', 'الاسم الكامل') ?> *</label><input type="text" name="full_name" value="<?= los_e($user['full_name']) ?>" required /></div>
      <div class="los-form-group"><label><?= los_t('Email', 'البريد الإلكتروني') ?></label><input type="email" value="<?= los_e($user['email']) ?>" disabled /></div>
      <div class="los-form-group"><label><?= los_t('Personal Bio & Mission', 'النبذة والرسالة الشخصية') ?></label><textarea name="bio" rows="4"><?= los_e($user['bio']) ?></textarea></div>
      <button type="submit" class="los-btn los-btn-primary"><?= los_t('Update Profile', 'حفظ التعديلات') ?></button>
    </form>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
