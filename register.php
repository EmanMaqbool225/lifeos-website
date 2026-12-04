<?php
require_once __DIR__ . '/config/db.php';
if (!empty($_SESSION['los_user_id'])) { header('Location: dashboard.php'); exit; }
$pageTitle = 'LifeOS — ' . los_t('Create Account', 'إنشاء حساب جديد');
require_once __DIR__ . '/includes/header.php';
?>

<main class="los-content los-center-box">
  <div class="los-card" style="max-width:430px; width:100%;">
    <span class="los-kicker">NEW PERSONAL OS</span>
    <h2><?= los_t('Create Your LifeOS Account', 'إنشاء حساب جديد في LifeOS') ?></h2>
    <form id="losRegisterForm">
      <div class="los-form-group">
        <label><?= los_t('Full Name', 'الاسم الكامل') ?> *</label>
        <input type="text" name="full_name" required />
      </div>
      <div class="los-form-group">
        <label><?= los_t('Email', 'البريد الإلكتروني') ?> *</label>
        <input type="email" name="email" dir="ltr" required />
      </div>
      <div class="los-form-group">
        <label><?= los_t('Password (min 8 chars)', 'كلمة المرور (8 أحرف فأكثر)') ?> *</label>
        <input type="password" name="password" dir="ltr" minlength="8" required />
      </div>
      <button type="submit" class="los-btn los-btn-primary los-btn-block"><?= los_t('Register Account', 'إنشاء الحساب') ?></button>
    </form>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
