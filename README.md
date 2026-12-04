# LifeOS — Personal Life Operating System

A full-stack personal life operating system built with PHP 8+ using PDO prepared statements, MySQL, HTML5, CSS3, and vanilla JavaScript with HTML5 Canvas visualizations, supporting Arabic (RTL) and English (LTR) in a dark obsidian and emerald interface.

## Live Demo

https://eman-pro.alwaysdata.net/LifeOS/

## Key Features and Pages

- `index.php`: Landing overview and system preview.
- `login.php` and `register.php`: Account sign-in, registration, and one-click demo access.
- `dashboard.php`: Personal command dashboard with a focus gauge, Pomodoro timer, 7-day habit grid, daily priorities, vision board progress cards, and flow rhythm chart.
- `tasks.php`: Daily and weekly task planning with priority levels, categories, and project linking.
- `calendar.php`: Monthly visual schedule for planned tasks.
- `projects.php`: Milestone projects with progress tracking.
- `goals.php`: Vision board life goals with progress tracking.
- `habits.php`: Interactive 7-day habit tracker and streak counter.
- `analytics.php`: Productivity completion metrics, flow chart, and achievement badges.
- `notes.php`: Categorized personal notes and reflections.
- `profile.php` and `settings.php`: Profile management, Arabic/English switching, theme selection, and Pomodoro timer settings.

## Local Setup (XAMPP)

1. Copy the `LifeOS` folder into `C:\xampp\htdocs\LifeOS`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/LifeOS/` in your browser.
4. Import `sql/lifeos_schema.sql` in phpMyAdmin if tables are not created automatically.

### Demo Credentials

- **Demo Workspace:** Click `Demo Workspace` or sign in with `sarah@lifeos.app` / `LifeOS@2026`.

## Deployment on AlwaysData

- **Live URL:** https://eman-pro.alwaysdata.net/LifeOS/
- Upload the project files to the web directory, ensure `config/config.php` is configured with your AlwaysData MySQL credentials, and import `sql/lifeos_schema.sql` into your pre-existing database.
