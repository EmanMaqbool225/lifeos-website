<?php
require_once __DIR__ . '/config/db.php';
if (!empty($_SESSION['los_user_id'])) { header('Location: dashboard.php'); exit; }
$pageTitle = 'LifeOS — ' . los_t('Sign In', 'تسجيل الدخول');
require_once __DIR__ . '/includes/header.php';
?>

<main class="los-content los-center-box">
  <div class="los-card" style="max-width:430px; width:100%;">
    <span class="los-kicker">LIFEOS ACCESS</span>
    <h2><?= los_t('Sign In to LifeOS', 'تسجيل الدخول إلى LifeOS') ?></h2>
    <p><?= los_t('Launch with the pre-loaded Sarah Jenkins demo workspace or your account.', 'ادخل عبر مساحة العمل التجريبية الجاهزة أو بحسابك الشخصي.') ?></p>

    <button type="button" class="los-btn los-btn-emerald los-btn-block" id="loginPageDemoBtn" style="margin-bottom:1rem;">
      <?= los_t('One-Click Demo LifeOS Login', 'دخول فوري بحساب Demo') ?>
    </button>

    <form id="losLoginForm">
      <div class="los-form-group">
        <label><?= los_t('Email', 'البريد الإلكتروني') ?></label>
        <input type="email" name="email" dir="ltr" value="sarah@lifeos.app" required />
      </div>
      <div class="los-form-group">
        <label><?= los_t('Password', 'كلمة المرور') ?></label>
        <input type="password" name="password" dir="ltr" value="LifeOS@2026" required />
      </div>
      <button type="submit" class="los-btn los-btn-primary los-btn-block"><?= los_t('Sign In', 'دخول') ?></button>
    </form>

    <div style="margin-top:1rem; font-size:0.84rem; color:var(--los-muted);">
      <?= los_t('New user?', 'ليس لديك حساب؟') ?> <a href="register.php" style="color:var(--los-emerald); font-weight:700;"><?= los_t('Create Account', 'إنشاء حساب') ?></a>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
