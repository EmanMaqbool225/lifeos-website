/**
 * LifeOS — Personal Life Operating System Client Controller
 */
(function () {
  "use strict";

  const cfg = window.LOS_CONFIG || {};
  const toastEl = document.getElementById("losToast");
  let toastTimer = null;

  function showToast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove("show"), 2500);
  }

  async function apiPost(url, payload) {
    const res = await fetch(url, {
      method: "POST",
      headers: { "Content-Type": "application/json", "X-CSRF-Token": cfg.csrf || "" },
      body: JSON.stringify({ ...payload, csrf_token: cfg.csrf || "" })
    });
    return await res.json();
  }

  // Live Topbar Clock
  const clockEl = document.getElementById("losLiveClock");
  function updateClock() {
    if (!clockEl) return;
    const now = new Date();
    clockEl.textContent = now.toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
  }
  updateClock();
  setInterval(updateClock, 15000);

  // Demo Login Triggers
  async function doDemoLogin() {
    const data = await apiPost("api/auth.php", { action: "demo_login" });
    if (data.success && data.redirect) location.href = data.redirect;
  }
  document.getElementById("losDemoLoginBtn")?.addEventListener("click", doDemoLogin);
  document.getElementById("heroDemoBtn")?.addEventListener("click", doDemoLogin);
  document.getElementById("loginPageDemoBtn")?.addEventListener("click", doDemoLogin);

  // Login & Registration
  document.getElementById("losLoginForm")?.addEventListener("submit", async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const data = await apiPost("api/auth.php", { action: "login", email: fd.get("email"), password: fd.get("password") });
    if (data.success) location.href = data.redirect || "dashboard.php";
    else showToast(data.message);
  });

  document.getElementById("losRegisterForm")?.addEventListener("submit", async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const data = await apiPost("api/auth.php", { action: "register", full_name: fd.get("full_name"), email: fd.get("email"), password: fd.get("password") });
    if (data.success) location.href = data.redirect || "dashboard.php";
    else showToast(data.message);
  });

  // Pomodoro Timer
  const pomoDisplay = document.getElementById("pomoDisplay");
  let pomoSeconds = 25 * 60;
  let pomoTimer = null;

  function renderPomo() {
    if (!pomoDisplay) return;
    const m = String(Math.floor(pomoSeconds / 60)).padStart(2, "0");
    const s = String(pomoSeconds % 60).padStart(2, "0");
    pomoDisplay.textContent = `${m}:${s}`;
  }

  document.getElementById("pomoStartBtn")?.addEventListener("click", () => {
    if (pomoTimer) {
      clearInterval(pomoTimer);
      pomoTimer = null;
      return;
    }
    pomoTimer = setInterval(() => {
      if (pomoSeconds > 0) {
        pomoSeconds -= 1;
        renderPomo();
      } else {
        clearInterval(pomoTimer);
        pomoTimer = null;
      }
    }, 1000);
  });

  document.getElementById("pomoResetBtn")?.addEventListener("click", () => {
    clearInterval(pomoTimer);
    pomoTimer = null;
    pomoSeconds = 25 * 60;
    renderPomo();
  });

  document.getElementById("pomoCompleteBtn")?.addEventListener("click", async () => {
    const data = await apiPost("api/lifeos.php", { action: "log_pomodoro", minutes: 25 });
    if (data.success) location.reload();
  });

  // Tasks CRUD & Toggle
  document.getElementById("createTaskForm")?.addEventListener("submit", async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const data = await apiPost("api/lifeos.php", {
      action: "create_task",
      title_en: fd.get("title_en"),
      title_ar: fd.get("title_ar"),
      category_id: fd.get("category_id"),
      project_id: fd.get("project_id"),
      priority: fd.get("priority"),
      plan_scope: fd.get("plan_scope"),
      due_date: fd.get("due_date"),
      due_time: fd.get("due_time")
    });
    if (data.success) location.reload();
    else showToast(data.message);
  });

  document.querySelectorAll(".los-task-cb").forEach((cb) => {
    cb.addEventListener("change", async () => {
      const data = await apiPost("api/lifeos.php", { action: "toggle_task", id: cb.dataset.id });
      if (data.success) cb.closest(".los-prio-item")?.classList.toggle("completed", cb.checked);
    });
  });

  document.querySelectorAll(".los-del-task-btn").forEach((btn) => {
    btn.addEventListener("click", async () => {
      const data = await apiPost("api/lifeos.php", { action: "delete_task", id: btn.dataset.id });
      if (data.success) location.reload();
    });
  });

  // Habit Grid 7-Day Dot Toggle
  document.querySelectorAll(".los-hm-dot").forEach((dot) => {
    dot.addEventListener("click", async () => {
      const data = await apiPost("api/lifeos.php", {
        action: "toggle_habit_day",
        habit_id: dot.dataset.habitId,
        log_date: dot.dataset.date
      });
      if (data.success) dot.classList.toggle("done");
    });
  });

  document.getElementById("createHabitForm")?.addEventListener("submit", async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const data = await apiPost("api/lifeos.php", {
      action: "create_habit",
      name_en: fd.get("name_en"),
      name_ar: fd.get("name_ar"),
      accent_color: fd.get("accent_color")
    });
    if (data.success) location.reload();
  });

  // Projects & Goals
  document.getElementById("createLosProjectForm")?.addEventListener("submit", async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const data = await apiPost("api/lifeos.php", {
      action: "create_project",
      name_en: fd.get("name_en"),
      name_ar: fd.get("name_ar"),
      description_en: fd.get("description_en"),
      due_date: fd.get("due_date")
    });
    if (data.success) location.reload();
  });

  document.querySelectorAll(".los-proj-slider").forEach((sl) => {
    sl.addEventListener("change", async () => {
      const data = await apiPost("api/lifeos.php", { action: "update_project_progress", id: sl.dataset.id, progress_pct: sl.value });
      if (data.success) location.reload();
    });
  });

  document.getElementById("createGoalForm")?.addEventListener("submit", async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const data = await apiPost("api/lifeos.php", {
      action: "create_goal",
      title_en: fd.get("title_en"),
      title_ar: fd.get("title_ar"),
      category_id: fd.get("category_id"),
      progress_pct: fd.get("progress_pct"),
      target_label_en: fd.get("target_label_en")
    });
    if (data.success) location.reload();
  });

  document.querySelectorAll(".los-goal-slider").forEach((sl) => {
    sl.addEventListener("change", async () => {
      const data = await apiPost("api/lifeos.php", { action: "update_goal_progress", id: sl.dataset.id, progress_pct: sl.value });
      if (data.success) location.reload();
    });
  });

  // Notes
  document.getElementById("createNoteForm")?.addEventListener("submit", async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const data = await apiPost("api/lifeos.php", {
      action: "create_note",
      title_en: fd.get("title_en"),
      title_ar: fd.get("title_ar"),
      category_id: fd.get("category_id"),
      body_en: fd.get("body_en")
    });
    if (data.success) location.reload();
  });

  document.querySelectorAll(".los-del-note-btn").forEach((btn) => {
    btn.addEventListener("click", async () => {
      const data = await apiPost("api/lifeos.php", { action: "delete_note", id: btn.dataset.id });
      if (data.success) location.reload();
    });
  });

  // Notifications, Profile & Settings
  const nBtn = document.getElementById("losNotifBtn");
  const nPanel = document.getElementById("losNotifPanel");
  nBtn?.addEventListener("click", () => { if (nPanel) nPanel.hidden = !nPanel.hidden; });
  document.getElementById("losMarkNotifsBtn")?.addEventListener("click", async () => {
    const data = await apiPost("api/lifeos.php", { action: "mark_notifs_read" });
    if (data.success) location.reload();
  });

  document.getElementById("losProfileForm")?.addEventListener("submit", async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const data = await apiPost("api/lifeos.php", { action: "update_profile", full_name: fd.get("full_name"), bio: fd.get("bio") });
    if (data.success) showToast(cfg.lang === "ar" ? "تم تحديث الملف الشخصي" : "Profile updated");
  });

  document.getElementById("losSettingsForm")?.addEventListener("submit", async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const data = await apiPost("api/lifeos.php", {
      action: "save_settings",
      preferred_lang: fd.get("preferred_lang"),
      theme_variant: fd.get("theme_variant"),
      pomodoro_work_min: fd.get("pomodoro_work_min"),
      pomodoro_break_min: fd.get("pomodoro_break_min")
    });
    if (data.success) location.reload();
  });

  // Mobile Rail Toggle
  document.getElementById("losSidebarBtn")?.addEventListener("click", () => {
    document.getElementById("losRail")?.classList.toggle("open");
  });
})();


// Auto-Rotating 8-Image Welcoming Hero Carousel (Zero Arrows)
(function () {
  const slider = document.getElementById("losWelcomeSlider");
  const slides = Array.from(document.querySelectorAll(".los-hero-slide"));
  const dots   = Array.from(document.querySelectorAll(".los-line-dot"));
  if (!slider || slides.length === 0) return;

  let idx = 0;
  const interval = parseInt(slider.dataset.interval || "4200", 10);

  function showSlide(n) {
    idx = (n + slides.length) % slides.length;
    slides.forEach((s, i) => s.classList.toggle("active", i === idx));
    dots.forEach((d, i) => d.classList.toggle("active", i === idx));
  }

  let timer = setInterval(() => showSlide(idx + 1), interval);

  dots.forEach((dot) => {
    dot.addEventListener("click", () => {
      showSlide(parseInt(dot.dataset.target, 10));
      clearInterval(timer);
      timer = setInterval(() => showSlide(idx + 1), interval);
    });
  });

  document.getElementById("footerDemoBtn")?.addEventListener("click", () => {
    document.getElementById("heroDemoBtn")?.click();
  });
})();
