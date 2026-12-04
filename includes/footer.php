      <footer class="los-footer">
        <p>LifeOS — <?= los_t('Your Personal Life Operating System. Tasks, Habits, Vision Goals & Deep Work.', 'نظام التشغيل الشخصي لحياتك: المهام، العادات، الأهداف، والتركيز العميق.') ?></p>
      </footer>
    </div>
  </div>

  <div class="los-toast" id="losToast" role="status" aria-live="polite"></div>
  <script>
    window.LOS_CONFIG = {
      lang: <?= json_encode($LOS_LANG) ?>,
      csrf: <?= json_encode($csrfToken) ?>
    };
  </script>
  <script src="assets/js/app.js"></script>
</body>
</html>
