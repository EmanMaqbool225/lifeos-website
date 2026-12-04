<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'LifeOS — ' . los_t('Your Personal Life Operating System', 'نظام التشغيل الشخصي لحياتك');

$heroSlides = [
    [
        'badge_en' => 'PERSONAL LIFE OPERATING SYSTEM • 01 / 08',
        'badge_ar' => 'نظام التشغيل الشخصي لحياتك • 01 / 08',
        'title_en' => 'Master your focus, daily priorities, and deep-work rhythm.',
        'title_ar' => 'أدِر تركيزك وأولوياتك اليومية وإيقاع عملك العميق بوضوح.',
        'sub_en'   => 'A unified dark command center combining a live Focus Flow gauge, Pomodoro timer, and distraction-free execution.',
        'sub_ar'   => 'مركز قيادة شخصي يجمع مقياس التدفق والتركيز ومؤقت بومودورو والتخطيط اليومي في بيئة هادئة.',
        'img'      => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1800&q=85'
    ],
    [
        'badge_en' => '7-DAY HABIT MATRIX & STREAKS • 02 / 08',
        'badge_ar' => 'شبكة العادات وسلاسل الالتزام • 02 / 08',
        'title_en' => 'Build unbroken daily momentum with visual habit streaks.',
        'title_ar' => 'ابنِ استمرارية يومية متواصلة عبر شبكة العادات المرئية.',
        'sub_en'   => 'Track meditation, reading, hydration, and deep-work blocks across a glowing 7-day completion matrix.',
        'sub_ar'   => 'تتبّع التأمل والقراءة والترطيب وساعات العمل العميق عبر مصفوفة إنجاز تفاعلية لـ 7 أيام.',
        'img'      => 'https://images.unsplash.com/photo-1506784983877-45594efa4cbe?auto=format&fit=crop&w=1800&q=85'
    ],
    [
        'badge_en' => 'VISION BOARD & LIFE GOALS • 03 / 08',
        'badge_ar' => 'لوحة الرؤية وأهداف الحياة • 03 / 08',
        'title_en' => 'Align every daily task with your long-term life vision.',
        'title_ar' => 'اربط كل مهمة يومية بأهدافك الكبرى ورؤيتك الفصلية.',
        'sub_en'   => 'Monitor progress across Career, Health, Personal Growth, and Financial Independence in real time.',
        'sub_ar'   => 'راقب نسبة تقدمك في المسار المهني، الصحة، التطوير الشخصي، والاستقلال المالي لحظة بلحظة.',
        'img'      => 'https://images.unsplash.com/photo-1484480974693-6ca0a78fb36b?auto=format&fit=crop&w=1800&q=85'
    ],
    [
        'badge_en' => 'DAILY & WEEKLY PLANNER • 04 / 08',
        'badge_ar' => 'التخطيط اليومي والأسبوعي • 04 / 08',
        'title_en' => 'Structure your week around high-leverage outcomes.',
        'title_ar' => 'نظّم أسبوعك حول المخرجات ذات الأثر الأعلى.',
        'sub_en'   => 'Separate urgent daily execution from weekly strategic planning with priority badges and project links.',
        'sub_ar'   => 'افصل بين مهام التنفيذ اليومي والتخطيط الأسبوعي الاستراتيجي مع تصنيفات الأولوية والمشاريع.',
        'img'      => 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=1800&q=85'
    ],
    [
        'badge_en' => 'TEMPORAL SCHEDULE & CALENDAR • 05 / 08',
        'badge_ar' => 'التقويم الشهري والجدولة • 05 / 08',
        'title_en' => 'Visualize deadlines and milestones across the entire month.',
        'title_ar' => 'استعرض مواعيد التسليم والمحطات الهامة على مدار الشهر.',
        'sub_en'   => 'Color-coded monthly calendar grid automatically synced with your scheduled tasks and project milestones.',
        'sub_ar'   => 'تقويم شهري ملوّن حسب الأولوية يتزامن تلقائياً مع مهامك المجدولة ومشاريعك.',
        'img'      => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1800&q=85'
    ],
    [
        'badge_en' => 'KNOWLEDGE VAULT & NOTES • 06 / 08',
        'badge_ar' => 'خزنة الملاحظات والأفكار • 06 / 08',
        'title_en' => 'Capture reflections, protocols, and structured notes effortlessly.',
        'title_ar' => 'دوّن تأملاتك وبروتوكولات عملك وملاحظاتك المنظمة بسهولة.',
        'sub_en'   => 'Organize personal insights by life domain with instant search and pinned reference cards.',
        'sub_ar'   => 'نظّم أفكارك وملاحظاتك حسب مجالات الحياة مع إمكانية التثبيت والرجوع السريع.',
        'img'      => 'https://images.unsplash.com/photo-1517842645767-c639042777db?auto=format&fit=crop&w=1800&q=85'
    ],
    [
        'badge_en' => 'PRODUCTIVITY ANALYTICS & FLOW • 07 / 08',
        'badge_ar' => 'تحليلات الإنتاجية ومنحنى التدفق • 07 / 08',
        'title_en' => 'Measure your cognitive rhythm and unlock achievement milestones.',
        'title_ar' => 'قِس إيقاع إنتاجيتك الأسبوعي وافتح أوسمة الإنجاز.',
        'sub_en'   => 'Smooth wave analytics track deep-work minutes, task completion rates, and multi-week streaks.',
        'sub_ar'   => 'رسوم بيانية انسيابية تقيس دقائق التركيز ونسبة إنجاز المهام وسلاسل الالتزام.',
        'img'      => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1800&q=85'
    ],
    [
        'badge_en' => 'BILINGUAL ARABIC RTL & ENGLISH LTR • 08 / 08',
        'badge_ar' => 'دعم كامل للعربية والإنجليزية • 08 / 08',
        'title_en' => 'Designed for clarity in both English and Arabic workspaces.',
        'title_ar' => 'مصمم بوضوح وأناقة تامة باللغتين العربية والإنجليزية.',
        'sub_en'   => 'Switch between English LTR and Arabic RTL anytime while keeping all tasks, habits, and goals synced in MySQL.',
        'sub_ar'   => 'بدّل بين العربية والإنجليزية في أي لحظة مع حفظ كافة مهامك وعاداتك وأهدافك في قاعدة البيانات.',
        'img'      => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1800&q=85'
    ]
];

require_once __DIR__ . '/includes/header.php';
?>

<main>
  <!-- 1. AUTO-ROTATING 8-IMAGE WELCOMING HERO CAROUSEL (Zero Arrows — Clean Line Indicators) -->
  <section class="los-welcome-hero" id="losWelcomeSlider" data-interval="4200">
    <div class="los-hero-stage">
      <?php foreach ($heroSlides as $idx => $sl):
        $sBadge = $LOS_LANG === 'ar' ? $sl['badge_ar'] : $sl['badge_en'];
        $sTitle = $LOS_LANG === 'ar' ? $sl['title_ar'] : $sl['title_en'];
        $sSub   = $LOS_LANG === 'ar' ? $sl['sub_ar'] : $sl['sub_en'];
      ?>
        <div class="los-hero-slide <?= $idx === 0 ? 'active' : '' ?>" data-slide-idx="<?= $idx ?>">
          <img src="<?= los_e($sl['img']) ?>" alt="<?= los_e($sTitle) ?>" class="los-slide-img" />
          <div class="los-slide-scrim"></div>
          <div class="los-slide-overlay">
            <div class="los-content" style="padding-bottom:0;">
              <div class="los-slide-copy">
                <span class="los-kicker"><?= los_e($sBadge) ?></span>
                <h1><?= los_e($sTitle) ?></h1>
                <p><?= los_e($sSub) ?></p>
                <div style="display:flex; gap:0.85rem; flex-wrap:wrap; margin-top:1.5rem;">
                  <?php if ($isLoggedIn): ?>
                    <a href="dashboard.php" class="los-btn los-btn-primary los-btn-lg"><?= los_t('Open Dashboard', 'افتح لوحة التحكم') ?></a>
                    <a href="habits.php" class="los-btn los-btn-outline los-btn-lg"><?= los_t('Habit Grid', 'شبكة العادات') ?></a>
                  <?php else: ?>
                    <button type="button" class="los-btn los-btn-primary los-btn-lg" id="heroDemoBtn"><?= los_t('Enter Demo LifeOS', 'دخول مساحة العمل التجريبية') ?></button>
                    <a href="register.php" class="los-btn los-btn-outline los-btn-lg"><?= los_t('Create Personal Account', 'إنشاء حساب شخصي') ?></a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

      <!-- Minimalist Line Dots Only (Zero Arrows) -->
      <div class="los-hero-dots" id="losHeroDots">
        <?php foreach ($heroSlides as $idx => $sl): ?>
          <button type="button" class="los-line-dot <?= $idx === 0 ? 'active' : '' ?>" data-target="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <div class="los-content">
    <!-- 2. LIVE SYSTEM METRICS & BENTO PREVIEW -->
    <section class="los-hero-panel" style="margin-top:0.5rem;">
      <div class="los-hero-grid">
        <div>
          <span class="los-kicker"><?= los_t('UNIFIED LIFE ARCHITECTURE', 'بنية متكاملة لإدارة الحياة') ?></span>
          <h2><?= los_t('Everything that drives your day, connected in one OS.', 'كل ما يدير يومك وأهدافك، مترابط في نظام واحد.') ?></h2>
          <p><?= los_t('Instead of juggling separate apps for to-dos, habit streaks, calendars, Pomodoro timers, and life goals, LifeOS brings every signal onto a single dark glass canvas.', 'بدلاً من التشتت بين تطبيقات منفصلة للمهام والعادات والتقويم ومؤقت التركيز والأهداف، يجمع LifeOS كل مؤشراتك في مساحة واحدة.') ?></p>
          <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
            <a href="dashboard.php" class="los-btn los-btn-emerald"><?= los_t('Explore Command Dashboard', 'استكشف لوحة القيادة') ?></a>
            <a href="tasks.php" class="los-btn los-btn-outline"><?= los_t('Daily & Weekly Planner', 'المخطط اليومي والأسبوعي') ?></a>
          </div>
        </div>

        <div class="los-preview-bento">
          <div class="los-bento-mini">
            <small><?= los_t('FOCUS FLOW', 'مؤشر التركيز') ?></small>
            <strong style="font-size:2rem; color:#10b981;">87%</strong>
            <span>4h 15m Deep Work</span>
          </div>
          <div class="los-bento-mini">
            <small><?= los_t('HABIT STREAK', 'سلسلة العادات') ?></small>
            <strong style="font-size:2rem; color:#38bdf8;">19 Days</strong>
            <span>5 Active Routines</span>
          </div>
          <div class="los-bento-mini">
            <small><?= los_t('VISION BOARD', 'تقدم الرؤية') ?></small>
            <strong style="font-size:2rem; color:#a78bfa;">78%</strong>
            <span>4 Core Life Goals</span>
          </div>
          <div class="los-bento-mini">
            <small><?= los_t('DAILY PLANNER', 'التخطيط اليومي') ?></small>
            <strong style="font-size:2rem; color:#f59e0b;">Top 3</strong>
            <span>Priority Synced</span>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. SIX CORE MODULES OF LIFEOS -->
    <section style="margin-top:2.75rem;">
      <div class="los-page-head">
        <div>
          <span class="los-kicker"><?= los_t('CORE MODULES', 'الوحدات الأساسية للنظام') ?></span>
          <h2><?= los_t('Six Integrated Pillars of Personal Mastery', 'ستة ركائز متكاملة لإتقان الوقت والإنتاجية') ?></h2>
        </div>
      </div>

      <div class="los-grid-3">
        <article class="los-card">
          <span class="los-kicker">01 • FOCUS &amp; POMODORO</span>
          <h3><?= los_t('Focus Ring & Deep Work Timer', 'حلقة التركيز ومؤقت بومودورو') ?></h3>
          <p><?= los_t('Track your daily focus score, deep-work hours, and run interactive Pomodoro sessions that log directly to your profile.', 'راقب نسبة تركيزك وساعات العمل العميق وشغّل جلسات بومودورو التفاعلية.') ?></p>
          <a href="dashboard.php" class="los-link-sm" style="margin-top:auto;"><?= los_t('Launch Focus Gauge', 'افتح مقياس التركيز') ?></a>
        </article>

        <article class="los-card">
          <span class="los-kicker">02 • HABIT GRID</span>
          <h3><?= los_t('7-Day Matrix & Streak Tracking', 'شبكة العادات الأسبوعية وسلاسل الالتزام') ?></h3>
          <p><?= los_t('Toggle daily habit completion dots across a clean matrix and build unbroken momentum across wellness and learning routines.', 'فعّل نقاط إنجاز العادات اليومية في شبكة واضحة وحافظ على استمرارية عاداتك.') ?></p>
          <a href="habits.php" class="los-link-sm" style="margin-top:auto;"><?= los_t('Open Habit Grid', 'افتح شبكة العادات') ?></a>
        </article>

        <article class="los-card">
          <span class="los-kicker">03 • VISION BOARD</span>
          <h3><?= los_t('Quarterly Goals & Life Vision', 'الأهداف الفصلية ولوحة الرؤية') ?></h3>
          <p><?= los_t('Track long-term milestones across Career, Health, Personal Growth, and Finance with interactive progress sliders.', 'تابع أهدافك طويلة المدى في العمل والصحة والتطوير الشخصي والمالية بمؤشرات إنجاز حية.') ?></p>
          <a href="goals.php" class="los-link-sm" style="margin-top:auto;"><?= los_t('View Vision Board', 'استعرض لوحة الرؤية') ?></a>
        </article>

        <article class="los-card">
          <span class="los-kicker">04 • TASKS &amp; PLANNER</span>
          <h3><?= los_t('Daily & Weekly Execution Lists', 'قوائم التنفيذ اليومية والأسبوعية') ?></h3>
          <p><?= los_t('Prioritize high-impact work, assign tasks to projects, and separate today’s priorities from weekly backlog.', 'رتّب مهامك حسب الأولوية، واربطها بالمشاريع، وافصل خطة اليوم عن الخطة الأسبوعية.') ?></p>
          <a href="tasks.php" class="los-link-sm" style="margin-top:auto;"><?= los_t('Manage Tasks', 'إدارة المهام') ?></a>
        </article>

        <article class="los-card">
          <span class="los-kicker">05 • CALENDAR &amp; PROJECTS</span>
          <h3><?= los_t('Monthly Schedule & Project Milestones', 'التقويم الشهري ومراحل المشاريع') ?></h3>
          <p><?= los_t('See every scheduled task across a clean monthly grid and monitor project completion percentages.', 'شاهد جميع مهامك المجدولة على تقويم شهري واضح وتابع نسب إنجاز مشاريعك.') ?></p>
          <a href="calendar.php" class="los-link-sm" style="margin-top:auto;"><?= los_t('Open Calendar', 'افتح التقويم') ?></a>
        </article>

        <article class="los-card">
          <span class="los-kicker">06 • NOTES &amp; ACHIEVEMENTS</span>
          <h3><?= los_t('Knowledge Notes & Milestone Badges', 'خزنة الملاحظات وأوسمة الإنجاز') ?></h3>
          <p><?= los_t('Store structured notes by category and unlock achievement badges as your streaks and focus hours grow.', 'احفظ ملاحظاتك المصنفة وافتح أوسمة الإنجاز مع نمو سلاسل التزامك وساعات تركيزك.') ?></p>
          <a href="analytics.php" class="los-link-sm" style="margin-top:auto;"><?= los_t('View Analytics & Badges', 'عرض التحليلات والأوسمة') ?></a>
        </article>
      </div>
    </section>

    <!-- 4. DAILY RHYTHM WORKFLOW BLUEPRINT (3 PHASES) -->
    <section style="margin-top:2.75rem;">
      <div class="los-page-head">
        <div>
          <span class="los-kicker"><?= los_t('DAILY RHYTHM', 'إيقاع اليوم المثالي') ?></span>
          <h2><?= los_t('How a High-Flow Day Runs Inside LifeOS', 'كيف تُدير يومك بأعلى كفاءة داخل LifeOS') ?></h2>
        </div>
      </div>

      <div class="los-grid-3">
        <div class="los-card">
          <strong style="color:var(--los-emerald); font-size:0.85rem;">01 • MORNING ALIGNMENT (08:30 AM)</strong>
          <h3 style="margin-top:0.35rem;"><?= los_t('Set Top 3 Daily Priorities', 'تحديد أهم 3 أولويات لليوم') ?></h3>
          <p><?= los_t('Review your Vision Board goals, pick your top three high-priority tasks, and check off your morning meditation habit.', 'راجع أهداف رؤيتك، اختر أهم ثلاث مهام ذات أولوية عالية، وسجّل عادة التأمل الصباحي.') ?></p>
        </div>

        <div class="los-card">
          <strong style="color:var(--los-cyan); font-size:0.85rem;">02 • DEEP WORK BLOCKS (09:30 AM)</strong>
          <h3 style="margin-top:0.35rem;"><?= los_t('Run Pomodoro Flow Sessions', 'تشغيل جلسات التركيز العميق') ?></h3>
          <p><?= los_t('Activate the built-in 25-minute Pomodoro timer on your dashboard to build uninterrupted deep-work hours and raise your Flow Score.', 'شغّل مؤقت بومودورو المدمج لزيادة ساعات العمل العميق ورفع مؤشر التدفق اليومي.') ?></p>
        </div>

        <div class="los-card">
          <strong style="color:var(--los-violet); font-size:0.85rem;">03 • EVENING REFLECTION (08:30 PM)</strong>
          <h3 style="margin-top:0.35rem;"><?= los_t('Complete Habit Grid & Journal', 'إغلاق شبكة العادات والتدوين') ?></h3>
          <p><?= los_t('Light up your daily dots on the 7-day Habit Grid, log key lessons in Notes, and prepare tomorrow’s schedule.', 'أضئ نقاط إنجازك اليومية في شبكة العادات، دوّن خلاصة يومك في الملاحظات، وجهّز جدول الغد.') ?></p>
        </div>
      </div>
    </section>

    <!-- 5. FINAL CTA PANEL -->
    <section class="los-greeting-banner" style="margin-top:2.75rem;">
      <div>
        <span class="los-kicker"><?= los_t('READY TO START', 'جاهز للانطلاق') ?></span>
        <h2><?= los_t('Launch Your Personal LifeOS Workspace Now', 'ابدأ استخدام نظام LifeOS الشخصي الآن') ?></h2>
        <p style="margin:0;"><?= los_t('Explore the pre-populated Sarah Jenkins demo account or register your own personal operating system in seconds.', 'استكشف الحساب التجريبي الجاهز أو أنشئ حسابك الشخصي خلال ثوانٍ.') ?></p>
      </div>
      <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
        <button type="button" class="los-btn los-btn-primary los-btn-lg" id="footerDemoBtn"><?= los_t('Launch Demo Workspace', 'دخول مساحة العمل التجريبية') ?></button>
        <a href="register.php" class="los-btn los-btn-outline los-btn-lg"><?= los_t('Create Free Account', 'إنشاء حساب مجاني') ?></a>
      </div>
    </section>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
