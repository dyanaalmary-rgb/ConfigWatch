
<?php
// ConfigWatch - single file version. Put this file in C:\wamp64\www\configwatch\ and open http://localhost/configwatch/


// Database settings (XAMPP defaults). The database and tables are created automatically.
const DB_HOST = 'localhost';
const DB_NAME = 'configwatch';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO {
    static $pdo;
    if ($pdo) return $pdo;
    $opt = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
    if ($file = getenv('CW_SQLITE')) {               // used for automated testing only
        $pdo = new PDO('sqlite:' . $file, null, null, $opt);
        $pdo->exec('PRAGMA foreign_keys = ON');
        $pk = 'INTEGER PRIMARY KEY AUTOINCREMENT';
    } else {
        $root = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, $opt);
        $root->exec('CREATE DATABASE IF NOT EXISTS ' . DB_NAME . ' CHARACTER SET utf8mb4');
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, $opt);
        $pdo->exec('SET default_storage_engine=InnoDB');   // needed for foreign keys on WAMP
        $pk = 'INT AUTO_INCREMENT PRIMARY KEY';
    }
    foreach (explode(';', SCHEMA) as $sql) {
        if (trim($sql) !== '') $pdo->exec(str_replace('{PK}', $pk, $sql));
    }
    return $pdo;
}

function run(string $sql, array $p = []): PDOStatement {
    $s = db()->prepare($sql);
    $s->execute($p);
    return $s;
}

const SCHEMA = <<<'SQL'
CREATE TABLE IF NOT EXISTS users (
  id {PK}, full_name VARCHAR(120) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
  phone VARCHAR(30) NOT NULL, university_id VARCHAR(40) NOT NULL, department VARCHAR(100) NOT NULL, reason VARCHAR(500) NOT NULL,
  role VARCHAR(20) NOT NULL, status VARCHAR(20) NOT NULL, created_at DATETIME NOT NULL);
CREATE TABLE IF NOT EXISTS hosts (
  id {PK}, added_by INT NULL, name VARCHAR(100) NOT NULL UNIQUE, ip_address VARCHAR(45) NULL, created_at DATETIME NOT NULL,
  FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE SET NULL);
CREATE TABLE IF NOT EXISTS monitored_files (
  id {PK}, host_id INT NOT NULL, path VARCHAR(255) NOT NULL, monitoring_mode VARCHAR(20) NOT NULL,
  FOREIGN KEY (host_id) REFERENCES hosts(id) ON DELETE CASCADE);
CREATE TABLE IF NOT EXISTS baselines (
  id {PK}, file_id INT NOT NULL, created_by INT NULL, sha256 VARCHAR(64) NOT NULL, permissions VARCHAR(10) NOT NULL,
  file_owner VARCHAR(60) NOT NULL, file_size BIGINT NOT NULL, created_at DATETIME NOT NULL,
  FOREIGN KEY (file_id) REFERENCES monitored_files(id) ON DELETE CASCADE,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL);
CREATE TABLE IF NOT EXISTS severity_rules (
  id {PK}, created_by INT NULL, path_pattern VARCHAR(255) NOT NULL, severity VARCHAR(20) NOT NULL,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL);
CREATE TABLE IF NOT EXISTS change_events (
  id {PK}, file_id INT NOT NULL, baseline_id INT NULL, rule_id INT NULL, change_type VARCHAR(30) NOT NULL,
  severity VARCHAR(20) NOT NULL, diff_summary VARCHAR(500) NOT NULL, status VARCHAR(20) NOT NULL, detected_at DATETIME NOT NULL,
  FOREIGN KEY (file_id) REFERENCES monitored_files(id) ON DELETE CASCADE,
  FOREIGN KEY (baseline_id) REFERENCES baselines(id) ON DELETE SET NULL,
  FOREIGN KEY (rule_id) REFERENCES severity_rules(id) ON DELETE SET NULL);
CREATE TABLE IF NOT EXISTS review_requests (
  id {PK}, event_id INT NOT NULL UNIQUE, requested_by INT NULL, reviewed_by INT NULL, decision VARCHAR(20) NOT NULL,
  requested_at DATETIME NOT NULL, decided_at DATETIME NULL,
  FOREIGN KEY (event_id) REFERENCES change_events(id) ON DELETE CASCADE,
  FOREIGN KEY (requested_by) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL);
CREATE TABLE IF NOT EXISTS preapproved_changes (
  id {PK}, file_id INT NOT NULL, approved_by INT NULL, reason VARCHAR(255) NOT NULL, starts_at DATETIME NOT NULL, ends_at DATETIME NOT NULL,
  FOREIGN KEY (file_id) REFERENCES monitored_files(id) ON DELETE CASCADE,
  FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL);
CREATE TABLE IF NOT EXISTS audit_logs (
  id {PK}, user_id INT NULL, action VARCHAR(60) NOT NULL, details VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL);
SQL;


session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

$lang = $_GET['lang'] ?? $_COOKIE['lang'] ?? 'ar';
$lang = $lang === 'en' ? 'en' : 'ar';
if (isset($_GET['lang'])) setcookie('lang', $lang, time() + 31536000, '/');
$dict = $lang === 'ar' ? arabic() : [];
function __(string $k): string { global $dict; return $dict[$k] ?? $k; }
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function now(): string { return date('Y-m-d H:i:s'); }

// Current user, re-read from the database on every request. Only approved accounts count.
function user(): ?array {
    static $u = false;
    if ($u === false) {
        $u = empty($_SESSION['uid']) ? null
           : (run("SELECT * FROM users WHERE id=? AND status='approved'", [$_SESSION['uid']])->fetch() ?: null);
    }
    return $u;
}
function go(string $to): void { header('Location: ' . $to); exit; }
function require_login(): array { return user() ?? go('?page=login'); }
function require_admin(): array {
    $u = require_login();
    if ($u['role'] !== 'admin') { http_response_code(403); exit(e(__('Access denied'))); }
    return $u;
}
function csrf(): string {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function is_post(): bool {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return false;
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) { http_response_code(400); exit('Invalid request'); }
    return true;
}
function post(string $k): string { return trim((string)($_POST[$k] ?? '')); }
function audit(string $action, string $details = ''): void {
    run('INSERT INTO audit_logs (user_id, action, details, created_at) VALUES (?,?,?,?)',
        [$_SESSION['uid'] ?? null, $action, mb_substr($details, 0, 250), now()]);
}
function flash(string $msg, string $type = 'success'): void { $_SESSION['flash'] = [$type, $msg]; }

function badge(string $v): string {
    $c = ['Critical'=>'danger','High'=>'warning text-dark','Medium'=>'primary','Low'=>'secondary','pending'=>'warning text-dark',
          'approved'=>'success','preapproved'=>'success','rejected'=>'danger','disabled'=>'secondary'][$v] ?? 'secondary';
    return '<span class="badge bg-' . $c . '">' . e(__($v)) . '</span>';
}

function page_header(): void {
    global $lang;
$u = user();
$page = ($_GET['page'] ?? 'index') . '.php';
$other = '?' . http_build_query(['lang' => $lang === 'ar' ? 'en' : 'ar'] + $_GET);
$links = ['index.php' => 'Home'];
if ($u) $links += ['dashboard.php' => 'Monitoring & Operations', 'reports.php' => 'Audit Log & Reports'];
if ($u && $u['role'] === 'admin') $links += ['rules.php' => 'Rules & Pre-Approval', 'users.php' => 'Users'];
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $lang === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>ConfigWatch — IUTT</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap<?= $lang === 'ar' ? '.rtl' : '' ?>.min.css" rel="stylesheet">
<style>
:root {
      --cw-navy: #0b132b;
      --cw-blue: #1d4ed8;
      --cw-cyan: #06b6d4;
      --cw-teal: #0d9488;
      --cw-surface: #f4f6fa;
    }
    body {
      background-color: var(--cw-surface);
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    .brand-mark-nav {
      width: 46px;
      height: 46px;
      flex-shrink: 0;
      filter: drop-shadow(0 2px 8px rgba(34, 211, 238, 0.35));
    }
    .brand-mark-hero {
      width: 84px;
      height: 84px;
      flex-shrink: 0;
      filter: drop-shadow(0 8px 18px rgba(2, 6, 23, 0.55));
    }
    .brand-mark-badge {
      width: 54px;
      height: 54px;
      flex-shrink: 0;
    }
    .hero-banner {
      background: linear-gradient(135deg, #091124 0%, #172554 52%, #0f766e 100%);
      color: #ffffff;
      border-radius: 18px;
      border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .identity-pill {
      background: rgba(15, 23, 42, 0.62);
      border: 1px solid rgba(125, 211, 252, 0.3);
      border-radius: 16px;
      padding: 12px 16px;
    }
    .surface-card {
      border: 0;
      border-radius: 14px;
      box-shadow: 0 2px 12px rgba(15, 23, 42, 0.05);
    }
    .metric-card {
      border: 0;
      border-radius: 14px;
      box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
      transition: transform 0.15s ease;
    }
    .metric-card:hover {
      transform: translateY(-2px);
    }
    .nav-pills .nav-link.active {
      background-color: var(--cw-blue);
    }
    @media print {
      .no-print {
        display: none !important;
      }
      body {
        background-color: #ffffff;
      }
      .surface-card, .metric-card {
        box-shadow: none !important;
        border: 1px solid #dee2e6 !important;
      }
    }
    code, input[type="email"], input[type="password"], #base-host, #base-path, #base-perms, #base-owner, #base-hash, #cmp-path { direction: ltr; unicode-bidi: isolate; }
.ltr { direction: ltr; }
.table code { white-space: nowrap; }
</style>
</head>
<body>
<svg xmlns="http://www.w3.org/2000/svg" style="display:none">
<symbol id="configwatch-logo" viewBox="0 0 80 80">
      <defs>
        <linearGradient id="cwOuterGrad" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#22d3ee" />
          <stop offset="50%" stop-color="#3b82f6" />
          <stop offset="100%" stop-color="#14b8a6" />
        </linearGradient>
        <linearGradient id="cwShieldGrad" x1="0%" y1="0%" x2="0%" y2="100%">
          <stop offset="0%" stop-color="#1e293b" />
          <stop offset="100%" stop-color="#090d16" />
        </linearGradient>
      </defs>

      <!-- Visual Identity Shield -->
      <path d="M40 5L69 16.5V39.5C69 57.5 56.8 71 40 75.5C23.2 71 11 57.5 11 39.5V16.5L40 5Z"
            fill="url(#cwShieldGrad)" stroke="url(#cwOuterGrad)" stroke-width="3.4" stroke-linejoin="round" />

      <!-- Enlarged Monitoring Eye -->
      <path d="M16 40C22.5 27.5 30.8 22 40 22C49.2 22 57.5 27.5 64 40C57.5 52.5 49.2 58 40 58C30.8 58 22.5 52.5 16 40Z"
            fill="rgba(15, 23, 42, 0.85)" stroke="#67e8f9" stroke-width="3.2" stroke-linejoin="round" />

      <!-- Iris & Integrity Checkmark -->
      <circle cx="40" cy="40" r="10.2" fill="#0f172a" stroke="#38bdf8" stroke-width="2.8" />
      <path d="M35.5 40.3L38.6 43.6L45 36.6" fill="none" stroke="#2dd4bf" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
    </symbol>
</svg>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm no-print">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="?page=index">
      <svg class="brand-mark-nav" aria-hidden="true"><use href="#configwatch-logo"></use></svg>
      <span class="d-flex flex-column lh-1"><span>ConfigWatch</span>
      <span class="text-info fw-normal mt-1" style="font-size:.7rem">IUTT — <?= e(__('Twintech International University of Technology')) ?></span></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#cwNavbar"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="cwNavbar">
      <ul class="navbar-nav me-auto">
        <?php foreach ($links as $href => $text): ?>
          <li class="nav-item"><a class="nav-link<?= $page === $href ? ' active' : '' ?>" href="?page=<?= basename($href, '.php') ?>"><?= e(__($text)) ?></a></li>
        <?php endforeach ?>
      </ul>
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <a class="btn btn-outline-info btn-sm" href="<?= e($other) ?>"><?= $lang === 'ar' ? 'English' : 'العربية' ?></a>
        <?php if ($u): ?>
          <span class="text-white-50 small"><?= e($u['full_name']) ?></span>
          <form method="post" action="?page=logout" class="m-0"><?= csrf() ?><button class="btn btn-outline-light btn-sm"><?= e(__('Sign Out')) ?></button></form>
        <?php else: ?>
          <a class="btn btn-outline-light btn-sm" href="?page=login"><?= e(__('Sign In')) ?></a>
          <a class="btn btn-primary btn-sm" href="?page=register"><?= e(__('Create Account')) ?></a>
        <?php endif ?>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4">
<?php if (!empty($_SESSION['flash'])): [$t, $m] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert alert-<?= $t ?>"><?= e($m) ?></div>
<?php endif ?>
<?php
}

function page_footer(): void {
?>
</main>
<footer class="bg-white border-top py-3 mt-5 text-center text-muted small no-print">
  ConfigWatch — <?= e(__('Twintech International University of Technology')) ?> (IUTT)
  <div class="fw-bold mt-1"><?= e($GLOBALS['lang'] === 'ar' ? 'إعداد وتطوير الطالبة: ديانا العامري' : 'Designed and developed by student: Diana Al-Amiri') ?></div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
}

function arabic(): array {

return [
    'Monitors selected server configuration files, stores a trusted baseline (<strong>SHA-256</strong>, permissions, owner, and file size), detects changes, classifies security severity, and manages pre-approved changes, review requests, and detailed reports.' => 'تراقب ملفات إعدادات الخادم المحددة، وتحفظ خطاً مرجعياً موثوقاً (<strong>SHA-256</strong> والصلاحيات والمالك وحجم الملف)، وتكتشف التغييرات وتصنف خطورتها الأمنية، وتدير التغييرات المعتمدة مسبقاً وطلبات المراجعة والتقارير التفصيلية.',
    'Structured for scheduled or real-time agent integration, configurable severity rules, pre-approved change windows, and printable detailed reports.' => 'مهيأ للربط مع وكيل مراقبة مجدول أو فوري، وقواعد خطورة قابلة للضبط، وفترات تغيير معتمدة مسبقاً، وتقارير تفصيلية قابلة للطباعة.',
    'Compare current file attributes against the baseline to detect change type, assign severity, and record as pre-approved or a review request.' => 'قارن خصائص الملف الحالية بالخط المرجعي لتحديد نوع التغيير ودرجة خطورته، وسجّله كمعتمد مسبقاً أو كطلب مراجعة.',
    'View roles (<code>System Operator</code> / <code>System Administrator</code>), enable or disable accounts, and remove inactive accounts.' => 'عرض الأدوار (<code>مشغّل النظام</code> / <code>مدير النظام</code>) وتفعيل الحسابات أو تعطيلها وحذف غير النشطة.',
    'Define security severity levels for sensitive paths and distinguish scheduled pre-approved changes from unexpected modifications.' => 'حدد مستويات الخطورة للمسارات الحساسة وميّز بين التغييرات المعتمدة مسبقاً والتعديلات غير المتوقعة.',
    'Account and role management aligned with session enforcement, role checks, parameterized queries, and safe output handling.' => 'إدارة الحسابات والأدوار مع فرض الجلسات والتحقق من الأدوار والاستعلامات المُعلمَة ومعالجة المخرجات بأمان.',
    'Register file paths, monitoring mode (Real-time or Scheduled), and store SHA-256 hash, permissions, owner, and size.' => 'سجّل مسارات الملفات ونمط المراقبة (فورية أو مجدولة)، واحفظ بصمة SHA-256 والصلاحيات والمالك والحجم.',
    'Manage devices and files, create baselines, compare states, request reviews, and view reports.' => 'إدارة الأجهزة والملفات، وإنشاء الخطوط المرجعية، ومقارنة الحالات، وطلب المراجعة، وعرض التقارير.',
    'Track detected events, baseline differences, approval/review status, and print or save reports' => 'تتبع الأحداث المكتشفة والفروقات وحالة الاعتماد والمراجعة، واطبع التقارير أو احفظها',
    'Verify active session and role on protected views and terminate session cleanly on sign out.' => 'التحقق من الجلسة والدور في الصفحات المحمية وإنهاء الجلسة عند الخروج.',
    'Password hashing, prepared statements, output escaping, and uploaded file validation.' => 'تجزئة كلمات المرور والعبارات المُعدة وتهريب المخرجات والتحقق من الملفات المرفوعة.',
    'Manage users and severity rules, approve/reject requests, and review the audit log.' => 'إدارة المستخدمين وقواعد الخطورة، وقبول الطلبات أو رفضها، ومراجعة سجل التدقيق.',
    'Security header tuning applied within a pre-approved maintenance window' => 'ضُبطت ترويسات الأمان ضمن فترة صيانة معتمدة مسبقاً',
    'Baselines, comparison, severity classification, and review workflows' => 'الخطوط المرجعية والمقارنة وتصنيف الخطورة ومسارات المراجعة',
    'containing <code>SHA-256</code>, permissions, owner, and file size.' => 'يتضمن <code>SHA-256</code> والصلاحيات والمالك وحجم الملف.',
    'Detect file addition, deletion, modification, or permission changes' => 'اكتشاف إضافة الملفات أو حذفها أو تعديلها أو تغيير صلاحياتها',
    'New local host mapping added; SHA-256 compared against baseline' => 'أضيف ربط مضيف محلي جديد، وقورنت SHA-256 بالخط المرجعي',
    'Logged as a review request unless within a pre-approved window' => 'تُسجل كطلب مراجعة ما لم تكن ضمن فترة معتمدة مسبقاً',
    '(such as server configuration files and <code>hosts</code>).' => '(مثل ملفات إعدادات الخادم وملف <code>hosts</code>).',
    'View platform overview, register a new account, or sign in.' => 'استعراض المنصة وإنشاء حساب جديد أو تسجيل الدخول.',
    'Compare Current State with Baseline &amp; Classify Change' => 'مقارنة الحالة الحالية بالخط المرجعي وتصنيف التغيير',
    'Severity Classification Rules &amp; Pre-Approval Policy' => 'قواعد تصنيف الخطورة وسياسة الاعتماد المسبق',
    'Difference in <code>SHA-256</code> hash or file size.' => 'اختلاف في بصمة <code>SHA-256</code> أو حجم الملف.',
    'Requires admin review/approval and baseline update' => 'تتطلب مراجعة المدير واعتماده وتحديث الخط المرجعي',
    'Compare current file state against the baseline' => 'مقارنة الحالة الحالية للملف بالخط المرجعي',
    'Record pre-approved changes and review requests' => 'تسجيل التغييرات المعتمدة مسبقاً وطلبات المراجعة',
    'User Management, Roles &amp; Security Controls' => 'إدارة المستخدمين والأدوار وضوابط الأمان',
    'Monitoring &amp; Security Operations Console' => 'لوحة المراقبة والعمليات الأمنية',
    'Generate an event log and detailed reports' => 'إنشاء سجل أحداث وتقارير تفصيلية',
    'Select Monitored Paths &amp; Save Baseline' => 'تحديد المسارات المراقَبة وحفظ الخط المرجعي',
    'The monitored file is no longer present.' => 'الملف المراقَب لم يعد موجوداً.',
    'Difference in file permissions or owner.' => 'اختلاف في صلاحيات الملف أو مالكه.',
    'Recorded in log with fast-track approval' => 'تُسجل في السجل مع اعتماد سريع',
    'Permission Change (Perms or Owner Diff)' => 'تغيير صلاحيات (الصلاحيات أو المالك)',
    'Server File Integrity Monitoring (FIM)' => 'مراقبة سلامة ملفات الخادم (FIM)',
    'Event Audit Log &amp; Detailed Reports' => 'سجل تدقيق الأحداث والتقارير التفصيلية',
    'Run real-time or scheduled monitoring' => 'تحديد نمط المراقبة (فورية أو مجدولة)',
    'Classify changes by security severity' => 'تصنيف التغييرات حسب الخطورة الأمنية',
    '3. Severity Rules &amp; Pre-Approval' => '3. قواعد الخطورة والاعتماد المسبق',
    'Addition (New Path Without Baseline)' => 'إضافة (مسار جديد بلا خط مرجعي)',
    'A new path with no baseline record.' => 'مسار جديد ليس له سجل مرجعي.',
    'Roles &amp; Access Responsibilities' => 'الأدوار ومسؤوليات الوصول',
    'Modification (SHA-256 or Size Diff)' => 'تعديل (اختلاف البصمة أو الحجم)',
    'Select files and paths to monitor' => 'اختيار الملفات والمسارات المراد مراقبتها',
    'Session &amp; Route Protection:' => 'حماية الجلسات والمسارات:',
    'Detailed Event &amp; Change Log' => 'السجل التفصيلي للأحداث والتغييرات',
    '(Critical, High, Medium, Low).' => '(حرجة، عالية، متوسطة، منخفضة).',
    '4. Users, Roles &amp; Security' => '4. المستخدمون والأدوار والأمان',
    'Run Comparison &amp; Log Event' => 'تنفيذ المقارنة وتسجيل الحدث',
    'Secondary configs or comments' => 'الإعدادات الثانوية أو التعليقات',
    'View Audit Log &amp; Reports' => 'عرض سجل التدقيق والتقارير',
    'Monitoring &amp; Operations' => 'المراقبة والعمليات',
    'for each path according to its behavior.' => 'لكل مسار حسب طبيعته.',
    '(printable and exportable).' => '(قابلة للطباعة والتصدير).',
    'Four Detected Change Types' => 'أنواع التغييرات الأربعة المكتشفة',
    'and highlight differences.' => 'وإبراز الفروقات.',
    '&amp; auth/privilege files' => 'وملفات المصادقة والصلاحيات',
    '2. Compare &amp; Classify' => '2. المقارنة والتصنيف',
    'Sign In / Create Account' => 'تسجيل الدخول / إنشاء حساب',
    'Approval / Review Status' => 'حالة الاعتماد / المراجعة',
    'Review Request (Pending)' => 'طلب مراجعة (معلّق)',
    'Path Pattern / Condition' => 'نمط المسار / الشرط',
    'Audit Log &amp; Reports' => 'سجل التدقيق والتقارير',
    '4. Permissions Changed:' => '4. تغيير الصلاحيات:',
    'Pre-Approved / Accepted' => 'المعتمدة مسبقاً / المقبولة',
    '1. Paths &amp; Baseline' => '1. المسارات والخط المرجعي',
    'Deletion (File Missing)' => 'حذف (الملف مفقود)',
    'Comparison Diff Summary' => 'ملخص الفروقات',
    'Print / Save PDF Report' => 'طباعة / حفظ التقرير PDF',
    '1. File / Path Added:' => '1. إضافة ملف / مسار:',
    'Core System Functions' => 'الوظائف الأساسية للنظام',
    'Scheduled (Every 15m)' => 'مجدولة (كل 15 دقيقة)',
    '3. Content Modified:' => '3. تعديل المحتوى:',
    'Key Responsibilities' => 'المسؤوليات الرئيسية',
    'System Administrator' => 'مدير النظام',
    'Compared to baseline' => 'مقارنة بالخط المرجعي',
    'Detected Change Type' => 'نوع التغيير المكتشف',
    'Monitored File Path' => 'مسار الملف المراقَب',
    'Checked File / Path' => 'الملف / المسار المفحوص',
    'Pre-Approved Change' => 'تغيير معتمد مسبقاً',
    'Sign In / Register' => 'تسجيل الدخول / إنشاء حساب',
    'for other changes.' => 'للتغييرات الأخرى.',
    'Authorized changes' => 'تغييرات مصرح بها',
    'Security Baseline:' => 'أساسيات الأمان:',
    'Comparison Details' => 'تفاصيل المقارنة',
    'Create a baseline' => 'إنشاء خط مرجعي',
    'File Size (Bytes)' => 'حجم الملف (بايت)',
    'Security Severity' => 'درجة الخطورة الأمنية',
    '2. File Deleted:' => '2. حذف ملف:',
    'Active baselines' => 'خطوط مرجعية فعّالة',
    'Detected Changes' => 'التغييرات المكتشفة',
    'Pending decision' => 'بانتظار القرار',
    'Default Severity' => 'الخطورة الافتراضية',
    'User Management:' => 'إدارة المستخدمين:',
    'Confirm Password' => 'تأكيد كلمة المرور',
    'System Operator' => 'مشغّل النظام',
    'Review Requests' => 'طلبات المراجعة',
    'Monitoring Mode' => 'نمط المراقبة',
    'SHA-256 (Short)' => 'SHA-256 (مختصرة)',
    'Handling Policy' => 'سياسة المعالجة',
    'Service configs' => 'إعدادات الخدمات',
    'Back to Console' => 'العودة إلى لوحة التحكم',
    'Status / Review' => 'الحالة / المراجعة',
    'Review Request' => 'طلب مراجعة',
    'Create Account' => 'إنشاء حساب',
    'Watched Files' => 'الملفات المراقَبة',
    'Server / Host' => 'الخادم / المضيف',
    'Save Baseline' => 'حفظ الخط المرجعي',
    'Perms / Owner' => 'الصلاحيات / المالك',
    'Email Address' => 'البريد الإلكتروني',
    'Open Console' => 'فتح لوحة التحكم',
    'SHA-256 Hash' => 'بصمة SHA-256',
    'Modification' => 'تعديل',
    'Permissions' => 'الصلاحيات',
    'File / Path' => 'الملف / المسار',
    'Change Type' => 'نوع التغيير',
    'Real-time' => 'فورية',
    'Scheduled' => 'مجدولة',
    'Full Name' => 'الاسم الكامل',
    'Critical' => 'حرجة',
    'Severity' => 'الخطورة',
    'Password' => 'كلمة المرور',
    'Sign In' => 'تسجيل الدخول',
    'Visitor' => 'زائر',
    'Medium' => 'متوسطة',
    'Owner' => 'المالك',
    'Home' => 'الرئيسية',
    'Role' => 'الدور',
    'Host' => 'المضيف',
    'Path' => 'المسار',
    'Mode' => 'النمط',
    'Size' => 'الحجم',
    'High' => 'عالية',
    'Low' => 'منخفضة',
    'Access your <?= htmlspecialchars($brandName) ?> account' => 'ادخل إلى حسابك في ConfigWatch',
    'Register a new account to manage hosts and watched files' => 'سجّل حساباً جديداً لإدارة الأجهزة والملفات المراقَبة',
    'Twintech International University of Technology' => 'جامعة تونتك الدولية للتكنولوجيا',
    'Server File Integrity & Security Change Monitoring Platform' => 'منصة مراقبة سلامة ملفات الخادم والتغييرات الأمنية',
    'Baseline saved for {path} on host {host}.' => 'حُفظ الخط المرجعي للملف {path} على المضيف {host}.',
    'Comparison completed and event ({severity}) logged for {path}.' => 'اكتملت المقارنة وسُجل حدث ({severity}) للملف {path}.',
    'Initial sign-in validation passed for ({email}).' => 'نجح التحقق الأولي من تسجيل الدخول ({email}).',
    'Password and confirmation do not match.' => 'كلمة المرور وتأكيدها غير متطابقين.',
    'Initial registration details validated for ({name}).' => 'تم التحقق الأولي من بيانات التسجيل ({name}).',
    'Monitoring & Operations' => 'المراقبة والعمليات',
    'Audit Log & Reports' => 'السجل والتقارير',
    'Rules & Pre-Approval' => 'القواعد والاعتماد المسبق',
    'Users' => 'المستخدمون',
    'Sign Out' => 'تسجيل الخروج',
    'Access denied' => 'غير مصرح بالدخول',
    'Phone Number' => 'رقم الهاتف',
    'University ID' => 'الرقم الجامعي',
    'Department / Major' => 'القسم / التخصص',
    'Reason for access' => 'سبب طلب الدخول',
    'Send Request' => 'إرسال الطلب',
    'All fields are required.' => 'جميع الحقول مطلوبة.',
    'Invalid email address.' => 'البريد الإلكتروني غير صحيح.',
    'Password must be at least 8 characters.' => 'كلمة المرور يجب ألا تقل عن 8 خانات.',
    'Password and confirmation do not match.' => 'كلمة المرور وتأكيدها غير متطابقين.',
    'This email is already registered.' => 'هذا البريد مسجل من قبل.',
    'Administrator account created. You can sign in now.' => 'تم إنشاء حساب المدير، يمكنك تسجيل الدخول الآن.',
    'Your request was sent. Wait for the administrator to approve it.' => 'تم إرسال طلبك، انتظر موافقة المدير.',
    'Wrong email or password.' => 'البريد أو كلمة المرور غير صحيحة.',
    'Your account is still waiting for approval.' => 'حسابك ما زال بانتظار الموافقة.',
    'Your request was rejected.' => 'تم رفض طلبك.',
    'Your account is disabled.' => 'حسابك معطل.',
    'Deleted.' => 'تم الحذف.',
    'Saved.' => 'تم الحفظ.',
    'Baseline saved.' => 'تم حفظ الخط المرجعي.',
    'Check the values: SHA-256 must be 64 hexadecimal characters.' => 'تأكد من القيم: بصمة SHA-256 يجب أن تكون 64 خانة ست عشرية.',
    'File is missing' => 'الملف مفقود',
    'No change: the file matches its baseline.' => 'لا يوجد تغيير: الملف مطابق للخط المرجعي.',
    'Change detected and logged.' => 'تم اكتشاف تغيير وتسجيله.',
    'Edit File & Baseline' => 'تعديل الملف والخط المرجعي',
    'Add File & Baseline' => 'إضافة ملف وخط مرجعي',
    'scheduled' => 'مجدولة',
    'realtime' => 'فورية',
    'Save' => 'حفظ',
    'Cancel' => 'إلغاء',
    'SHA-256' => 'SHA-256',
    'Actions' => 'الإجراءات',
    'Edit' => 'تعديل',
    'Delete' => 'حذف',
    'Are you sure?' => 'هل أنت متأكد؟',
    'No records yet.' => 'لا توجد بيانات بعد.',
    'Compare With Baseline' => 'المقارنة بالخط المرجعي',
    'Enter the current values of the file. Empty fields are not compared.' => 'أدخل القيم الحالية للملف. الحقول الفارغة لا تُقارن.',
    'Run Comparison' => 'تنفيذ المقارنة',
    '#' => '#',
    'Status' => 'الحالة',
    'Deletion' => 'حذف',
    'Permission Change' => 'تغيير صلاحيات',
    'pending' => 'معلّق',
    'approved' => 'مقبول',
    'preapproved' => 'معتمد مسبقاً',
    'rejected' => 'مرفوض',
    'disabled' => 'معطل',
    'admin' => 'مدير',
    'operator' => 'مشغّل',
    'Approve' => 'قبول',
    'Reject' => 'رفض',
    'Severity Rules' => 'قواعد الخطورة',
    'Add' => 'إضافة',
    'Pre-Approved Changes' => 'التغييرات المعتمدة مسبقاً',
    'Reason' => 'السبب',
    'Date' => 'التاريخ',
    'Disable' => 'تعطيل',
    'Make admin' => 'ترقية إلى مدير',
    'Make operator' => 'تحويل إلى مشغّل',
    'Scan to open the website' => 'امسح الرمز لفتح الموقع',
    'Website address (you can edit it)' => 'عنوان الموقع (يمكنك تعديله)',
    'The phone must be on the same Wi-Fi network as this computer.' => 'يجب أن يكون الهاتف على نفس شبكة الواي فاي مع هذا الكمبيوتر.',
    'Set the monitoring mode (real-time or scheduled)' => 'تحديد نمط المراقبة (فورية أو مجدولة)',
];
}

$page = $_GET['page'] ?? 'index';
if (!is_string($page) || !in_array($page, ['index', 'register', 'login', 'logout', 'dashboard', 'reports', 'rules', 'users'], true)) $page = 'index';

if ($page === 'index') {
page_header();
// Address for the QR code, built automatically.
// The path is this file's own path. For "localhost" or a virtual adapter (x.x.x.1),
// use the computer's Wi-Fi address instead, so that a phone can reach it.
$hostName = $_SERVER['HTTP_HOST'] ?? 'localhost';
if (preg_match('/^(localhost|127\.0\.0\.1|\[::1\]|[\d.]+\.1)(:\d+)?$/', $hostName, $m)) {
    foreach (gethostbynamel(gethostname()) ?: [] as $ip) {
        if (preg_match('/^(192\.168|10|172\.(1[6-9]|2\d|3[01]))\./', $ip) && !str_ends_with($ip, '.1')) { $hostName = $ip . ($m[2] ?? ''); break; }
    }
}
$siteUrl = 'http://' . $hostName . $_SERVER['SCRIPT_NAME'];
?>
<div class="hero-banner p-4 p-md-5 mb-4 shadow">
        <div class="row align-items-center g-4">
          <div class="col-lg-8">
            <div class="identity-pill d-inline-flex align-items-center gap-3 mb-3">
              <svg class="brand-mark-hero" aria-hidden="true">
                <use href="#configwatch-logo"></use>
              </svg>
              <div>
                <span class="badge bg-info text-dark mb-1"><?= __('Server File Integrity Monitoring (FIM)') ?></span>
                <h1 class="h2 fw-bold mb-1"><?= 'ConfigWatch' ?></h1>
                <div class="small text-info fw-semibold"><?= e(__('Twintech International University of Technology')) ?> (<?= 'IUTT' ?>)</div>
              </div>
            </div>

            <p class="lead mb-4" style="color: #e2e8f0;">
              <?= e(__('Server File Integrity & Security Change Monitoring Platform')) ?>. <?= __('Monitors selected server configuration files, stores a trusted baseline (<strong>SHA-256</strong>, permissions, owner, and file size), detects changes, classifies security severity, and manages pre-approved changes, review requests, and detailed reports.') ?>
            </p>

            <?php if (user()): ?><a class="btn btn-primary px-4" href="?page=dashboard"><?= e(__('Monitoring & Operations')) ?></a>
            <?php else: ?><a class="btn btn-primary px-4" href="?page=register"><?= e(__('Create Account')) ?></a>
              <a class="btn btn-light px-4" href="?page=login"><?= e(__('Sign In')) ?></a><?php endif ?>
          </div>

          <div class="col-lg-4">
            <div class="bg-white text-dark rounded-3 p-3 shadow-sm">
              <div class="d-flex align-items-center gap-2 border-bottom pb-2 mb-3">
                <svg class="brand-mark-badge" aria-hidden="true">
                  <use href="#configwatch-logo"></use>
                </svg>
                <div>
                  <h6 class="fw-bold mb-0"><?= __('Four Detected Change Types') ?></h6>
                  <small class="text-muted"><?= 'IUTT' ?> — <?= e(__('Twintech International University of Technology')) ?></small>
                </div>
              </div>
              <ul class="list-unstyled small mb-0">
                <li class="mb-2"><strong><?= __('1. File / Path Added:') ?></strong> <?= __('A new path with no baseline record.') ?></li>
                <li class="mb-2"><strong><?= __('2. File Deleted:') ?></strong> <?= __('The monitored file is no longer present.') ?></li>
                <li class="mb-2"><strong><?= __('3. Content Modified:') ?></strong> <?= __('Difference in <code>SHA-256</code> hash or file size.') ?></li>
                <li><strong><?= __('4. Permissions Changed:') ?></strong> <?= __('Difference in file permissions or owner.') ?></li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Core Functions + Roles -->
      <div class="row g-4 mb-4">
        <div class="col-lg-7">
          <div class="card surface-card h-100 p-3">
            <div class="card-body">
              <h5 class="fw-bold text-primary mb-3"><?= __('Core System Functions') ?></h5>
              <ol class="small text-secondary mb-0 lh-lg">
                <li><strong><?= __('Select files and paths to monitor') ?></strong> <?= __('(such as server configuration files and <code>hosts</code>).') ?></li>
                <li><strong><?= __('Create a baseline') ?></strong> <?= __('containing <code>SHA-256</code>, permissions, owner, and file size.') ?></li>
                <li><strong><?= __('Set the monitoring mode (real-time or scheduled)') ?></strong> <?= __('for each path according to its behavior.') ?></li>
                <li><strong><?= __('Detect file addition, deletion, modification, or permission changes') ?></strong>.</li>
                <li><strong><?= __('Compare current file state against the baseline') ?></strong> <?= __('and highlight differences.') ?></li>
                <li><strong><?= __('Classify changes by security severity') ?></strong> <?= __('(Critical, High, Medium, Low).') ?></li>
                <li><strong><?= __('Record pre-approved changes and review requests') ?></strong> <?= __('for other changes.') ?></li>
                <li><strong><?= __('Generate an event log and detailed reports') ?></strong> <?= __('(printable and exportable).') ?></li>
              </ol>
            </div>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="card surface-card h-100 p-3">
            <div class="card-body">
              <h5 class="fw-bold text-primary mb-3"><?= __('Roles &amp; Access Responsibilities') ?></h5>
              <div class="table-responsive mb-3">
                <table class="table table-sm table-bordered align-middle small mb-0">
                  <thead class="table-light">
                    <tr>
                      <th><?= __('Role') ?></th>
                      <th><?= __('Key Responsibilities') ?></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td><strong><?= __('Visitor') ?></strong></td>
                      <td><?= __('View platform overview, register a new account, or sign in.') ?></td>
                    </tr>
                    <tr>
                      <td><strong><?= __('System Operator') ?></strong></td>
                      <td><?= __('Manage devices and files, create baselines, compare states, request reviews, and view reports.') ?></td>
                    </tr>
                    <tr>
                      <td><strong><?= __('System Administrator') ?></strong></td>
                      <td><?= __('Manage users and severity rules, approve/reject requests, and review the audit log.') ?></td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="p-3 rounded bg-light border small">
                <div class="fw-bold text-dark mb-1"><?= e(__('Twintech International University of Technology')) ?> (<?= 'IUTT' ?>)</div>
                <div class="text-secondary">
                  <?= __('Structured for scheduled or real-time agent integration, configurable severity rules, pre-approved change windows, and printable detailed reports.') ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    
<?php $t = fn(string $en, string $ar): string => e($lang === 'ar' ? $ar : $en); ?>
<div class="card surface-card p-4 mb-4">
  <h4 class="fw-bold text-primary"><?= $t('What is ConfigWatch?', 'ما هو نظام ConfigWatch؟') ?></h4>
  <p><?= $t('ConfigWatch is a web system that protects server configuration files. These files control how a server works, and a small unnoticed change in one of them can stop a service or open a security hole. The system keeps a trusted copy of each file’s properties, compares the current state against it, and records every difference so it can be reviewed.', 'ConfigWatch نظام ويب لحماية ملفات إعدادات الخوادم. هذه الملفات تتحكم في طريقة عمل الخادم، وأي تغيير صغير غير ملحوظ فيها قد يوقف خدمة أو يفتح ثغرة أمنية. يحتفظ النظام بنسخة موثوقة من خصائص كل ملف، ويقارن حالته الحالية بها، ويسجل كل اختلاف ليتم مراجعته.') ?></p>
  <p class="mb-0"><?= $t('It serves system administrators, IT and information security teams, and students learning how file integrity monitoring works.', 'يخدم النظام مديري الخوادم وفرق تقنية المعلومات وأمن المعلومات، والطلاب الراغبين في فهم مراقبة سلامة الملفات.') ?></p>
</div>

<h4 class="fw-bold mb-3"><?= $t('How does it work?', 'كيف يعمل النظام؟') ?></h4>
<div class="row g-3 mb-4">
<?php foreach ([
  ['Create an account', 'إنشاء حساب', 'Register your details and wait for the administrator to approve your request.', 'سجّل بياناتك وانتظر موافقة المدير على طلبك.'],
  ['Add a file', 'إضافة ملف', 'Enter the server name, file path and monitoring mode.', 'أدخل اسم الخادم ومسار الملف ونمط المراقبة.'],
  ['Save the baseline', 'حفظ الخط المرجعي', 'Store the trusted values: SHA-256 hash, permissions, owner and size.', 'احفظ القيم الموثوقة: بصمة SHA-256 والصلاحيات والمالك والحجم.'],
  ['Compare', 'المقارنة', 'Enter the current values of the file; the system finds the differences and the type of change.', 'أدخل القيم الحالية للملف، فيستخرج النظام الفروقات ونوع التغيير.'],
  ['Classify', 'التصنيف', 'The severity is set automatically from the severity rules.', 'تُحدد درجة الخطورة تلقائياً حسب قواعد الخطورة.'],
  ['Review and report', 'المراجعة والتقرير', 'The administrator approves or rejects the change, and the report can be printed or saved as PDF.', 'يقبل المدير التغيير أو يرفضه، ويمكن طباعة التقرير أو حفظه PDF.'],
] as $i => [$en, $ar, $den, $dar]): ?>
  <div class="col-md-4"><div class="card surface-card h-100 p-3">
    <h6 class="fw-bold text-primary"><?= $i + 1 ?>. <?= $t($en, $ar) ?></h6><p class="small mb-0"><?= $t($den, $dar) ?></p></div></div>
<?php endforeach ?>
</div>

<div class="card surface-card p-4 mb-4">
  <h4 class="fw-bold text-primary"><?= $t('A practical example', 'مثال عملي') ?></h4>
  <p class="mb-0"><?= $t('An operator saves the baseline of /etc/hosts. Later someone adds a new line to the file, so its size and hash change. When the operator enters the new values, ConfigWatch reports a “Modification”, gives it the severity defined for that path, and opens a review request. The administrator then decides whether the change is accepted or rejected.', 'يحفظ المشغّل الخط المرجعي لملف /etc/hosts. بعد فترة يضيف شخص سطراً جديداً إلى الملف فيتغير حجمه وبصمته. عندما يدخل المشغّل القيم الجديدة يُظهر ConfigWatch أنه «تعديل»، ويعطيه درجة الخطورة المحددة لهذا المسار، ويفتح طلب مراجعة، ثم يقرر المدير قبول التغيير أو رفضه.') ?></p>
</div>

<div class="card surface-card p-4 mb-4">
  <h4 class="fw-bold text-primary mb-3"><?= $t('Severity levels', 'درجات الخطورة') ?></h4>
  <table class="table table-bordered mb-0">
  <?php foreach ([
    ['Critical', 'Sensitive files such as authentication, privileges or hosts. Needs immediate review.', 'ملفات حساسة مثل المصادقة والصلاحيات وملف hosts، وتحتاج مراجعة فورية.'],
    ['High', 'Settings of essential services such as the web server or SSH.', 'إعدادات الخدمات الأساسية مثل خادم الويب أو SSH.'],
    ['Medium', 'Application settings with limited impact.', 'إعدادات تطبيقات أثرها محدود.'],
    ['Low', 'Secondary files or minor changes. This is the default when no rule matches.', 'ملفات ثانوية أو تغييرات بسيطة، وهي الدرجة الافتراضية إن لم تنطبق قاعدة.'],
  ] as [$level, $den, $dar]): ?>
    <tr><td style="width:110px"><?= badge($level) ?></td><td><?= $t($den, $dar) ?></td></tr>
  <?php endforeach ?>
  </table>
</div>

<div class="card surface-card p-4 mb-4">
  <h4 class="fw-bold text-primary mb-3"><?= $t('System pages', 'صفحات النظام') ?></h4>
  <table class="table table-bordered mb-0">
  <?php foreach ([
    ['Home', 'الرئيسية', 'Explains the system. Open to everyone.', 'تعريف بالنظام، ومتاحة للجميع.'],
    ['Monitoring & Operations', 'المراقبة والعمليات', 'Add, edit and delete monitored files, and compare them. Approved users only.', 'إضافة الملفات المراقبة وتعديلها وحذفها ومقارنتها. للمستخدمين المقبولين فقط.'],
    ['Audit Log & Reports', 'السجل والتقارير', 'All detected changes, their severity and status, with printing. Approved users only.', 'كل التغييرات المكتشفة وخطورتها وحالتها مع الطباعة. للمستخدمين المقبولين فقط.'],
    ['Rules & Pre-Approval', 'القواعد والاعتماد المسبق', 'Severity rules and planned change windows. Administrator only.', 'قواعد الخطورة وفترات التغيير المخطط لها. للمدير فقط.'],
    ['Users', 'المستخدمون', 'Approve, reject, disable or delete accounts. Administrator only.', 'قبول الحسابات أو رفضها أو تعطيلها أو حذفها. للمدير فقط.'],
  ] as [$en, $ar, $den, $dar]): ?>
    <tr><th style="width:200px"><?= $t($en, $ar) ?></th><td><?= $t($den, $dar) ?></td></tr>
  <?php endforeach ?>
  </table>
</div>

<div class="card surface-card p-4 mb-4">
  <h4 class="fw-bold text-primary"><?= $t('Protection of the system itself', 'حماية النظام نفسه') ?></h4>
  <ul class="mb-0">
    <li><?= $t('Passwords are stored hashed, never as plain text.', 'كلمات المرور تُحفظ مشفرة (مجزأة) ولا تُحفظ كنص ظاهر.') ?></li>
    <li><?= $t('No account can enter before the administrator approves it.', 'لا يدخل أي حساب قبل موافقة المدير.') ?></li>
    <li><?= $t('Database queries are prepared statements and forms are protected against forged requests.', 'استعلامات قاعدة البيانات مُعدة مسبقاً، والنماذج محمية من الطلبات المزورة.') ?></li>
    <li><?= $t('Important actions are recorded in the database audit log.', 'العمليات المهمة تُسجل في سجل التدقيق بقاعدة البيانات.') ?></li>
  </ul>
</div>

<div class="card surface-card p-4 mb-4 text-center">
  <div class="text-muted small"><?= $t('Designed and developed by', 'إعداد وتطوير') ?></div>
  <h5 class="fw-bold mb-1"><?= $t('Student: Diana Al-Amiri', 'الطالبة: ديانا العامري') ?></h5>
  <div class="small"><?= $t('Twintech International University of Technology (IUTT)', 'جامعة تونتك الدولية للتكنولوجيا (IUTT)') ?></div>
</div>
<div class="card surface-card p-4 mb-4 text-center">
  <h5 class="fw-bold text-primary"><?= e(__('Scan to open the website')) ?></h5>
  <div id="qr" class="mx-auto my-3" style="width:220px;height:220px"></div>
  <p class="ltr mb-0"><a id="qr-url" href="<?= e($siteUrl) ?>"><?= e($siteUrl) ?></a></p>
</div>
<script>
// QR Code generator (c) 2009 Kazuhiko Arase - MIT License
(function(){var M={},C={};
function req(n){n=n.replace('./','');if(!C[n]){var m={exports:{}};C[n]=m;M[n](m,req);}return C[n].exports;}
M['QR8bitByte']=function(module,require){
var QRMode = require('./QRMode');

function QR8bitByte(data) {
	this.mode = QRMode.MODE_8BIT_BYTE;
	this.data = data;
}

QR8bitByte.prototype = {

	getLength : function() {
		return this.data.length;
	},
	
	write : function(buffer) {
		for (var i = 0; i < this.data.length; i++) {
			// not JIS ...
			buffer.put(this.data.charCodeAt(i), 8);
		}
	}
};

module.exports = QR8bitByte;

};
M['QRBitBuffer']=function(module,require){
function QRBitBuffer() {
	this.buffer = [];
	this.length = 0;
}

QRBitBuffer.prototype = {

	get : function(index) {
		var bufIndex = Math.floor(index / 8);
		return ( (this.buffer[bufIndex] >>> (7 - index % 8) ) & 1) == 1;
	},
	
	put : function(num, length) {
		for (var i = 0; i < length; i++) {
			this.putBit( ( (num >>> (length - i - 1) ) & 1) == 1);
		}
	},
	
	getLengthInBits : function() {
		return this.length;
	},
	
	putBit : function(bit) {
	
		var bufIndex = Math.floor(this.length / 8);
		if (this.buffer.length <= bufIndex) {
			this.buffer.push(0);
		}
	
		if (bit) {
			this.buffer[bufIndex] |= (0x80 >>> (this.length % 8) );
		}
	
		this.length++;
	}
};

module.exports = QRBitBuffer;

};
M['QRErrorCorrectLevel']=function(module,require){
module.exports = {
	L : 1,
	M : 0,
	Q : 3,
	H : 2
};


};
M['QRMaskPattern']=function(module,require){
module.exports = {
	PATTERN000 : 0,
	PATTERN001 : 1,
	PATTERN010 : 2,
	PATTERN011 : 3,
	PATTERN100 : 4,
	PATTERN101 : 5,
	PATTERN110 : 6,
	PATTERN111 : 7
};

};
M['QRMath']=function(module,require){
var QRMath = {

	glog : function(n) {
	
		if (n < 1) {
			throw new Error("glog(" + n + ")");
		}
		
		return QRMath.LOG_TABLE[n];
	},
	
	gexp : function(n) {
	
		while (n < 0) {
			n += 255;
		}
	
		while (n >= 256) {
			n -= 255;
		}
	
		return QRMath.EXP_TABLE[n];
	},
	
	EXP_TABLE : new Array(256),
	
	LOG_TABLE : new Array(256)

};
	
for (var i = 0; i < 8; i++) {
	QRMath.EXP_TABLE[i] = 1 << i;
}
for (var i = 8; i < 256; i++) {
	QRMath.EXP_TABLE[i] = QRMath.EXP_TABLE[i - 4]
		^ QRMath.EXP_TABLE[i - 5]
		^ QRMath.EXP_TABLE[i - 6]
		^ QRMath.EXP_TABLE[i - 8];
}
for (var i = 0; i < 255; i++) {
	QRMath.LOG_TABLE[QRMath.EXP_TABLE[i] ] = i;
}

module.exports = QRMath;

};
M['QRMode']=function(module,require){
module.exports = {
    MODE_NUMBER :       1 << 0,
    MODE_ALPHA_NUM :    1 << 1,
    MODE_8BIT_BYTE :    1 << 2,
    MODE_KANJI :        1 << 3
};

};
M['QRPolynomial']=function(module,require){
var QRMath = require('./QRMath');

function QRPolynomial(num, shift) {
	if (num.length === undefined) {
		throw new Error(num.length + "/" + shift);
	}

	var offset = 0;

	while (offset < num.length && num[offset] === 0) {
		offset++;
	}

	this.num = new Array(num.length - offset + shift);
	for (var i = 0; i < num.length - offset; i++) {
		this.num[i] = num[i + offset];
	}
}

QRPolynomial.prototype = {

	get : function(index) {
		return this.num[index];
	},
	
	getLength : function() {
		return this.num.length;
	},
	
	multiply : function(e) {
	
		var num = new Array(this.getLength() + e.getLength() - 1);
	
		for (var i = 0; i < this.getLength(); i++) {
			for (var j = 0; j < e.getLength(); j++) {
				num[i + j] ^= QRMath.gexp(QRMath.glog(this.get(i) ) + QRMath.glog(e.get(j) ) );
			}
		}
	
		return new QRPolynomial(num, 0);
	},
	
	mod : function(e) {
	
		if (this.getLength() - e.getLength() < 0) {
			return this;
		}
	
		var ratio = QRMath.glog(this.get(0) ) - QRMath.glog(e.get(0) );
	
		var num = new Array(this.getLength() );
		
		for (var i = 0; i < this.getLength(); i++) {
			num[i] = this.get(i);
		}
		
		for (var x = 0; x < e.getLength(); x++) {
			num[x] ^= QRMath.gexp(QRMath.glog(e.get(x) ) + ratio);
		}
	
		// recursive call
		return new QRPolynomial(num, 0).mod(e);
	}
};

module.exports = QRPolynomial;

};
M['QRRSBlock']=function(module,require){
var QRErrorCorrectLevel = require('./QRErrorCorrectLevel');

function QRRSBlock(totalCount, dataCount) {
	this.totalCount = totalCount;
	this.dataCount  = dataCount;
}

QRRSBlock.RS_BLOCK_TABLE = [

	// L
	// M
	// Q
	// H

	// 1
	[1, 26, 19],
	[1, 26, 16],
	[1, 26, 13],
	[1, 26, 9],
	
	// 2
	[1, 44, 34],
	[1, 44, 28],
	[1, 44, 22],
	[1, 44, 16],

	// 3
	[1, 70, 55],
	[1, 70, 44],
	[2, 35, 17],
	[2, 35, 13],

	// 4		
	[1, 100, 80],
	[2, 50, 32],
	[2, 50, 24],
	[4, 25, 9],
	
	// 5
	[1, 134, 108],
	[2, 67, 43],
	[2, 33, 15, 2, 34, 16],
	[2, 33, 11, 2, 34, 12],
	
	// 6
	[2, 86, 68],
	[4, 43, 27],
	[4, 43, 19],
	[4, 43, 15],
	
	// 7		
	[2, 98, 78],
	[4, 49, 31],
	[2, 32, 14, 4, 33, 15],
	[4, 39, 13, 1, 40, 14],
	
	// 8
	[2, 121, 97],
	[2, 60, 38, 2, 61, 39],
	[4, 40, 18, 2, 41, 19],
	[4, 40, 14, 2, 41, 15],
	
	// 9
	[2, 146, 116],
	[3, 58, 36, 2, 59, 37],
	[4, 36, 16, 4, 37, 17],
	[4, 36, 12, 4, 37, 13],
	
	// 10		
	[2, 86, 68, 2, 87, 69],
	[4, 69, 43, 1, 70, 44],
	[6, 43, 19, 2, 44, 20],
	[6, 43, 15, 2, 44, 16],

	// 11
	[4, 101, 81],
	[1, 80, 50, 4, 81, 51],
	[4, 50, 22, 4, 51, 23],
	[3, 36, 12, 8, 37, 13],

	// 12
	[2, 116, 92, 2, 117, 93],
	[6, 58, 36, 2, 59, 37],
	[4, 46, 20, 6, 47, 21],
	[7, 42, 14, 4, 43, 15],

	// 13
	[4, 133, 107],
	[8, 59, 37, 1, 60, 38],
	[8, 44, 20, 4, 45, 21],
	[12, 33, 11, 4, 34, 12],

	// 14
	[3, 145, 115, 1, 146, 116],
	[4, 64, 40, 5, 65, 41],
	[11, 36, 16, 5, 37, 17],
	[11, 36, 12, 5, 37, 13],

	// 15
	[5, 109, 87, 1, 110, 88],
	[5, 65, 41, 5, 66, 42],
	[5, 54, 24, 7, 55, 25],
	[11, 36, 12],

	// 16
	[5, 122, 98, 1, 123, 99],
	[7, 73, 45, 3, 74, 46],
	[15, 43, 19, 2, 44, 20],
	[3, 45, 15, 13, 46, 16],

	// 17
	[1, 135, 107, 5, 136, 108],
	[10, 74, 46, 1, 75, 47],
	[1, 50, 22, 15, 51, 23],
	[2, 42, 14, 17, 43, 15],

	// 18
	[5, 150, 120, 1, 151, 121],
	[9, 69, 43, 4, 70, 44],
	[17, 50, 22, 1, 51, 23],
	[2, 42, 14, 19, 43, 15],

	// 19
	[3, 141, 113, 4, 142, 114],
	[3, 70, 44, 11, 71, 45],
	[17, 47, 21, 4, 48, 22],
	[9, 39, 13, 16, 40, 14],

	// 20
	[3, 135, 107, 5, 136, 108],
	[3, 67, 41, 13, 68, 42],
	[15, 54, 24, 5, 55, 25],
	[15, 43, 15, 10, 44, 16],

	// 21
	[4, 144, 116, 4, 145, 117],
	[17, 68, 42],
	[17, 50, 22, 6, 51, 23],
	[19, 46, 16, 6, 47, 17],

	// 22
	[2, 139, 111, 7, 140, 112],
	[17, 74, 46],
	[7, 54, 24, 16, 55, 25],
	[34, 37, 13],

	// 23
	[4, 151, 121, 5, 152, 122],
	[4, 75, 47, 14, 76, 48],
	[11, 54, 24, 14, 55, 25],
	[16, 45, 15, 14, 46, 16],

	// 24
	[6, 147, 117, 4, 148, 118],
	[6, 73, 45, 14, 74, 46],
	[11, 54, 24, 16, 55, 25],
	[30, 46, 16, 2, 47, 17],

	// 25
	[8, 132, 106, 4, 133, 107],
	[8, 75, 47, 13, 76, 48],
	[7, 54, 24, 22, 55, 25],
	[22, 45, 15, 13, 46, 16],

	// 26
	[10, 142, 114, 2, 143, 115],
	[19, 74, 46, 4, 75, 47],
	[28, 50, 22, 6, 51, 23],
	[33, 46, 16, 4, 47, 17],

	// 27
	[8, 152, 122, 4, 153, 123],
	[22, 73, 45, 3, 74, 46],
	[8, 53, 23, 26, 54, 24],
	[12, 45, 15, 28, 46, 16],

	// 28
	[3, 147, 117, 10, 148, 118],
	[3, 73, 45, 23, 74, 46],
	[4, 54, 24, 31, 55, 25],
	[11, 45, 15, 31, 46, 16],

	// 29
	[7, 146, 116, 7, 147, 117],
	[21, 73, 45, 7, 74, 46],
	[1, 53, 23, 37, 54, 24],
	[19, 45, 15, 26, 46, 16],

	// 30
	[5, 145, 115, 10, 146, 116],
	[19, 75, 47, 10, 76, 48],
	[15, 54, 24, 25, 55, 25],
	[23, 45, 15, 25, 46, 16],

	// 31
	[13, 145, 115, 3, 146, 116],
	[2, 74, 46, 29, 75, 47],
	[42, 54, 24, 1, 55, 25],
	[23, 45, 15, 28, 46, 16],

	// 32
	[17, 145, 115],
	[10, 74, 46, 23, 75, 47],
	[10, 54, 24, 35, 55, 25],
	[19, 45, 15, 35, 46, 16],

	// 33
	[17, 145, 115, 1, 146, 116],
	[14, 74, 46, 21, 75, 47],
	[29, 54, 24, 19, 55, 25],
	[11, 45, 15, 46, 46, 16],

	// 34
	[13, 145, 115, 6, 146, 116],
	[14, 74, 46, 23, 75, 47],
	[44, 54, 24, 7, 55, 25],
	[59, 46, 16, 1, 47, 17],

	// 35
	[12, 151, 121, 7, 152, 122],
	[12, 75, 47, 26, 76, 48],
	[39, 54, 24, 14, 55, 25],
	[22, 45, 15, 41, 46, 16],

	// 36
	[6, 151, 121, 14, 152, 122],
	[6, 75, 47, 34, 76, 48],
	[46, 54, 24, 10, 55, 25],
	[2, 45, 15, 64, 46, 16],

	// 37
	[17, 152, 122, 4, 153, 123],
	[29, 74, 46, 14, 75, 47],
	[49, 54, 24, 10, 55, 25],
	[24, 45, 15, 46, 46, 16],

	// 38
	[4, 152, 122, 18, 153, 123],
	[13, 74, 46, 32, 75, 47],
	[48, 54, 24, 14, 55, 25],
	[42, 45, 15, 32, 46, 16],

	// 39
	[20, 147, 117, 4, 148, 118],
	[40, 75, 47, 7, 76, 48],
	[43, 54, 24, 22, 55, 25],
	[10, 45, 15, 67, 46, 16],

	// 40
	[19, 148, 118, 6, 149, 119],
	[18, 75, 47, 31, 76, 48],
	[34, 54, 24, 34, 55, 25],
	[20, 45, 15, 61, 46, 16]
];

QRRSBlock.getRSBlocks = function(typeNumber, errorCorrectLevel) {
	
	var rsBlock = QRRSBlock.getRsBlockTable(typeNumber, errorCorrectLevel);
	
	if (rsBlock === undefined) {
		throw new Error("bad rs block @ typeNumber:" + typeNumber + "/errorCorrectLevel:" + errorCorrectLevel);
	}

	var length = rsBlock.length / 3;
	
	var list = [];
	
	for (var i = 0; i < length; i++) {

		var count = rsBlock[i * 3 + 0];
		var totalCount = rsBlock[i * 3 + 1];
		var dataCount  = rsBlock[i * 3 + 2];

		for (var j = 0; j < count; j++) {
			list.push(new QRRSBlock(totalCount, dataCount) );	
		}
	}
	
	return list;
};

QRRSBlock.getRsBlockTable = function(typeNumber, errorCorrectLevel) {

	switch(errorCorrectLevel) {
	case QRErrorCorrectLevel.L :
		return QRRSBlock.RS_BLOCK_TABLE[(typeNumber - 1) * 4 + 0];
	case QRErrorCorrectLevel.M :
		return QRRSBlock.RS_BLOCK_TABLE[(typeNumber - 1) * 4 + 1];
	case QRErrorCorrectLevel.Q :
		return QRRSBlock.RS_BLOCK_TABLE[(typeNumber - 1) * 4 + 2];
	case QRErrorCorrectLevel.H :
		return QRRSBlock.RS_BLOCK_TABLE[(typeNumber - 1) * 4 + 3];
	default :
		return undefined;
	}
};

module.exports = QRRSBlock;

};
M['QRUtil']=function(module,require){
var QRMode = require('./QRMode');
var QRPolynomial = require('./QRPolynomial');
var QRMath = require('./QRMath');
var QRMaskPattern = require('./QRMaskPattern');

var QRUtil = {

    PATTERN_POSITION_TABLE : [
        [],
        [6, 18],
        [6, 22],
        [6, 26],
        [6, 30],
        [6, 34],
        [6, 22, 38],
        [6, 24, 42],
        [6, 26, 46],
        [6, 28, 50],
        [6, 30, 54],        
        [6, 32, 58],
        [6, 34, 62],
        [6, 26, 46, 66],
        [6, 26, 48, 70],
        [6, 26, 50, 74],
        [6, 30, 54, 78],
        [6, 30, 56, 82],
        [6, 30, 58, 86],
        [6, 34, 62, 90],
        [6, 28, 50, 72, 94],
        [6, 26, 50, 74, 98],
        [6, 30, 54, 78, 102],
        [6, 28, 54, 80, 106],
        [6, 32, 58, 84, 110],
        [6, 30, 58, 86, 114],
        [6, 34, 62, 90, 118],
        [6, 26, 50, 74, 98, 122],
        [6, 30, 54, 78, 102, 126],
        [6, 26, 52, 78, 104, 130],
        [6, 30, 56, 82, 108, 134],
        [6, 34, 60, 86, 112, 138],
        [6, 30, 58, 86, 114, 142],
        [6, 34, 62, 90, 118, 146],
        [6, 30, 54, 78, 102, 126, 150],
        [6, 24, 50, 76, 102, 128, 154],
        [6, 28, 54, 80, 106, 132, 158],
        [6, 32, 58, 84, 110, 136, 162],
        [6, 26, 54, 82, 110, 138, 166],
        [6, 30, 58, 86, 114, 142, 170]
    ],

    G15 : (1 << 10) | (1 << 8) | (1 << 5) | (1 << 4) | (1 << 2) | (1 << 1) | (1 << 0),
    G18 : (1 << 12) | (1 << 11) | (1 << 10) | (1 << 9) | (1 << 8) | (1 << 5) | (1 << 2) | (1 << 0),
    G15_MASK : (1 << 14) | (1 << 12) | (1 << 10)    | (1 << 4) | (1 << 1),

    getBCHTypeInfo : function(data) {
        var d = data << 10;
        while (QRUtil.getBCHDigit(d) - QRUtil.getBCHDigit(QRUtil.G15) >= 0) {
            d ^= (QRUtil.G15 << (QRUtil.getBCHDigit(d) - QRUtil.getBCHDigit(QRUtil.G15) ) );    
        }
        return ( (data << 10) | d) ^ QRUtil.G15_MASK;
    },

    getBCHTypeNumber : function(data) {
        var d = data << 12;
        while (QRUtil.getBCHDigit(d) - QRUtil.getBCHDigit(QRUtil.G18) >= 0) {
            d ^= (QRUtil.G18 << (QRUtil.getBCHDigit(d) - QRUtil.getBCHDigit(QRUtil.G18) ) );    
        }
        return (data << 12) | d;
    },

    getBCHDigit : function(data) {

        var digit = 0;

        while (data !== 0) {
            digit++;
            data >>>= 1;
        }

        return digit;
    },

    getPatternPosition : function(typeNumber) {
        return QRUtil.PATTERN_POSITION_TABLE[typeNumber - 1];
    },

    getMask : function(maskPattern, i, j) {
        
        switch (maskPattern) {
            
        case QRMaskPattern.PATTERN000 : return (i + j) % 2 === 0;
        case QRMaskPattern.PATTERN001 : return i % 2 === 0;
        case QRMaskPattern.PATTERN010 : return j % 3 === 0;
        case QRMaskPattern.PATTERN011 : return (i + j) % 3 === 0;
        case QRMaskPattern.PATTERN100 : return (Math.floor(i / 2) + Math.floor(j / 3) ) % 2 === 0;
        case QRMaskPattern.PATTERN101 : return (i * j) % 2 + (i * j) % 3 === 0;
        case QRMaskPattern.PATTERN110 : return ( (i * j) % 2 + (i * j) % 3) % 2 === 0;
        case QRMaskPattern.PATTERN111 : return ( (i * j) % 3 + (i + j) % 2) % 2 === 0;

        default :
            throw new Error("bad maskPattern:" + maskPattern);
        }
    },

    getErrorCorrectPolynomial : function(errorCorrectLength) {

        var a = new QRPolynomial([1], 0);

        for (var i = 0; i < errorCorrectLength; i++) {
            a = a.multiply(new QRPolynomial([1, QRMath.gexp(i)], 0) );
        }

        return a;
    },

    getLengthInBits : function(mode, type) {

        if (1 <= type && type < 10) {

            // 1 - 9

            switch(mode) {
            case QRMode.MODE_NUMBER     : return 10;
            case QRMode.MODE_ALPHA_NUM  : return 9;
            case QRMode.MODE_8BIT_BYTE  : return 8;
            case QRMode.MODE_KANJI      : return 8;
            default :
                throw new Error("mode:" + mode);
            }

        } else if (type < 27) {

            // 10 - 26

            switch(mode) {
            case QRMode.MODE_NUMBER     : return 12;
            case QRMode.MODE_ALPHA_NUM  : return 11;
            case QRMode.MODE_8BIT_BYTE  : return 16;
            case QRMode.MODE_KANJI      : return 10;
            default :
                throw new Error("mode:" + mode);
            }

        } else if (type < 41) {

            // 27 - 40

            switch(mode) {
            case QRMode.MODE_NUMBER     : return 14;
            case QRMode.MODE_ALPHA_NUM  : return 13;
            case QRMode.MODE_8BIT_BYTE  : return 16;
            case QRMode.MODE_KANJI      : return 12;
            default :
                throw new Error("mode:" + mode);
            }

        } else {
            throw new Error("type:" + type);
        }
    },

    getLostPoint : function(qrCode) {
        
        var moduleCount = qrCode.getModuleCount();
        var lostPoint = 0;
        var row = 0; 
        var col = 0;

        
        // LEVEL1
        
        for (row = 0; row < moduleCount; row++) {

            for (col = 0; col < moduleCount; col++) {

                var sameCount = 0;
                var dark = qrCode.isDark(row, col);

                for (var r = -1; r <= 1; r++) {

                    if (row + r < 0 || moduleCount <= row + r) {
                        continue;
                    }

                    for (var c = -1; c <= 1; c++) {

                        if (col + c < 0 || moduleCount <= col + c) {
                            continue;
                        }

                        if (r === 0 && c === 0) {
                            continue;
                        }

                        if (dark === qrCode.isDark(row + r, col + c) ) {
                            sameCount++;
                        }
                    }
                }

                if (sameCount > 5) {
                    lostPoint += (3 + sameCount - 5);
                }
            }
        }

        // LEVEL2

        for (row = 0; row < moduleCount - 1; row++) {
            for (col = 0; col < moduleCount - 1; col++) {
                var count = 0;
                if (qrCode.isDark(row,     col    ) ) count++;
                if (qrCode.isDark(row + 1, col    ) ) count++;
                if (qrCode.isDark(row,     col + 1) ) count++;
                if (qrCode.isDark(row + 1, col + 1) ) count++;
                if (count === 0 || count === 4) {
                    lostPoint += 3;
                }
            }
        }

        // LEVEL3

        for (row = 0; row < moduleCount; row++) {
            for (col = 0; col < moduleCount - 6; col++) {
                if (qrCode.isDark(row, col) && 
                        !qrCode.isDark(row, col + 1) && 
                         qrCode.isDark(row, col + 2) && 
                         qrCode.isDark(row, col + 3) && 
                         qrCode.isDark(row, col + 4) && 
                        !qrCode.isDark(row, col + 5) && 
                         qrCode.isDark(row, col + 6) ) {
                    lostPoint += 40;
                }
            }
        }

        for (col = 0; col < moduleCount; col++) {
            for (row = 0; row < moduleCount - 6; row++) {
                if (qrCode.isDark(row, col) &&
                        !qrCode.isDark(row + 1, col) &&
                         qrCode.isDark(row + 2, col) &&
                         qrCode.isDark(row + 3, col) &&
                         qrCode.isDark(row + 4, col) &&
                        !qrCode.isDark(row + 5, col) &&
                         qrCode.isDark(row + 6, col) ) {
                    lostPoint += 40;
                }
            }
        }

        // LEVEL4
        
        var darkCount = 0;

        for (col = 0; col < moduleCount; col++) {
            for (row = 0; row < moduleCount; row++) {
                if (qrCode.isDark(row, col) ) {
                    darkCount++;
                }
            }
        }
        
        var ratio = Math.abs(100 * darkCount / moduleCount / moduleCount - 50) / 5;
        lostPoint += ratio * 10;

        return lostPoint;       
    }

};

module.exports = QRUtil;

};
M['index']=function(module,require){
//---------------------------------------------------------------------
// QRCode for JavaScript
//
// Copyright (c) 2009 Kazuhiko Arase
//
// URL: http://www.d-project.com/
//
// Licensed under the MIT license:
//   http://www.opensource.org/licenses/mit-license.php
//
// The word "QR Code" is registered trademark of 
// DENSO WAVE INCORPORATED
//   http://www.denso-wave.com/qrcode/faqpatent-e.html
//
//---------------------------------------------------------------------
// Modified to work in node for this project (and some refactoring)
//---------------------------------------------------------------------

var QR8bitByte = require('./QR8bitByte');
var QRUtil = require('./QRUtil');
var QRPolynomial = require('./QRPolynomial');
var QRRSBlock = require('./QRRSBlock');
var QRBitBuffer = require('./QRBitBuffer');

function QRCode(typeNumber, errorCorrectLevel) {
	this.typeNumber = typeNumber;
	this.errorCorrectLevel = errorCorrectLevel;
	this.modules = null;
	this.moduleCount = 0;
	this.dataCache = null;
	this.dataList = [];
}

QRCode.prototype = {
	
	addData : function(data) {
		var newData = new QR8bitByte(data);
		this.dataList.push(newData);
		this.dataCache = null;
	},
	
	isDark : function(row, col) {
		if (row < 0 || this.moduleCount <= row || col < 0 || this.moduleCount <= col) {
			throw new Error(row + "," + col);
		}
		return this.modules[row][col];
	},

	getModuleCount : function() {
		return this.moduleCount;
	},
	
	make : function() {
		// Calculate automatically typeNumber if provided is < 1
		if (this.typeNumber < 1 ){
			var typeNumber = 1;
			for (typeNumber = 1; typeNumber < 40; typeNumber++) {
				var rsBlocks = QRRSBlock.getRSBlocks(typeNumber, this.errorCorrectLevel);

				var buffer = new QRBitBuffer();
				var totalDataCount = 0;
				for (var i = 0; i < rsBlocks.length; i++) {
					totalDataCount += rsBlocks[i].dataCount;
				}

				for (var x = 0; x < this.dataList.length; x++) {
					var data = this.dataList[x];
					buffer.put(data.mode, 4);
					buffer.put(data.getLength(), QRUtil.getLengthInBits(data.mode, typeNumber) );
					data.write(buffer);
				}
				if (buffer.getLengthInBits() <= totalDataCount * 8)
					break;
			}
			this.typeNumber = typeNumber;
		}
		this.makeImpl(false, this.getBestMaskPattern() );
	},
	
	makeImpl : function(test, maskPattern) {
		
		this.moduleCount = this.typeNumber * 4 + 17;
		this.modules = new Array(this.moduleCount);
		
		for (var row = 0; row < this.moduleCount; row++) {
			
			this.modules[row] = new Array(this.moduleCount);
			
			for (var col = 0; col < this.moduleCount; col++) {
				this.modules[row][col] = null;//(col + row) % 3;
			}
		}
	
		this.setupPositionProbePattern(0, 0);
		this.setupPositionProbePattern(this.moduleCount - 7, 0);
		this.setupPositionProbePattern(0, this.moduleCount - 7);
		this.setupPositionAdjustPattern();
		this.setupTimingPattern();
		this.setupTypeInfo(test, maskPattern);
		
		if (this.typeNumber >= 7) {
			this.setupTypeNumber(test);
		}
	
		if (this.dataCache === null) {
			this.dataCache = QRCode.createData(this.typeNumber, this.errorCorrectLevel, this.dataList);
		}
	
		this.mapData(this.dataCache, maskPattern);
	},

	setupPositionProbePattern : function(row, col)  {
		
		for (var r = -1; r <= 7; r++) {
			
			if (row + r <= -1 || this.moduleCount <= row + r) continue;
			
			for (var c = -1; c <= 7; c++) {
				
				if (col + c <= -1 || this.moduleCount <= col + c) continue;
				
				if ( (0 <= r && r <= 6 && (c === 0 || c === 6) ) || 
                     (0 <= c && c <= 6 && (r === 0 || r === 6) ) || 
                     (2 <= r && r <= 4 && 2 <= c && c <= 4) ) {
					this.modules[row + r][col + c] = true;
				} else {
					this.modules[row + r][col + c] = false;
				}
			}		
		}		
	},
	
	getBestMaskPattern : function() {
	
		var minLostPoint = 0;
		var pattern = 0;
	
		for (var i = 0; i < 8; i++) {
			
			this.makeImpl(true, i);
	
			var lostPoint = QRUtil.getLostPoint(this);
	
			if (i === 0 || minLostPoint >  lostPoint) {
				minLostPoint = lostPoint;
				pattern = i;
			}
		}
	
		return pattern;
	},
	
	createMovieClip : function(target_mc, instance_name, depth) {
	
		var qr_mc = target_mc.createEmptyMovieClip(instance_name, depth);
		var cs = 1;
	
		this.make();

		for (var row = 0; row < this.modules.length; row++) {
			
			var y = row * cs;
			
			for (var col = 0; col < this.modules[row].length; col++) {
	
				var x = col * cs;
				var dark = this.modules[row][col];
			
				if (dark) {
					qr_mc.beginFill(0, 100);
					qr_mc.moveTo(x, y);
					qr_mc.lineTo(x + cs, y);
					qr_mc.lineTo(x + cs, y + cs);
					qr_mc.lineTo(x, y + cs);
					qr_mc.endFill();
				}
			}
		}
		
		return qr_mc;
	},

	setupTimingPattern : function() {
		
		for (var r = 8; r < this.moduleCount - 8; r++) {
			if (this.modules[r][6] !== null) {
				continue;
			}
			this.modules[r][6] = (r % 2 === 0);
		}
	
		for (var c = 8; c < this.moduleCount - 8; c++) {
			if (this.modules[6][c] !== null) {
				continue;
			}
			this.modules[6][c] = (c % 2 === 0);
		}
	},
	
	setupPositionAdjustPattern : function() {
	
		var pos = QRUtil.getPatternPosition(this.typeNumber);
		
		for (var i = 0; i < pos.length; i++) {
		
			for (var j = 0; j < pos.length; j++) {
			
				var row = pos[i];
				var col = pos[j];
				
				if (this.modules[row][col] !== null) {
					continue;
				}
				
				for (var r = -2; r <= 2; r++) {
				
					for (var c = -2; c <= 2; c++) {
					
						if (Math.abs(r) === 2 || 
                            Math.abs(c) === 2 ||
                            (r === 0 && c === 0) ) {
							this.modules[row + r][col + c] = true;
						} else {
							this.modules[row + r][col + c] = false;
						}
					}
				}
			}
		}
	},
	
	setupTypeNumber : function(test) {
	
		var bits = QRUtil.getBCHTypeNumber(this.typeNumber);
        var mod;
	
		for (var i = 0; i < 18; i++) {
			mod = (!test && ( (bits >> i) & 1) === 1);
			this.modules[Math.floor(i / 3)][i % 3 + this.moduleCount - 8 - 3] = mod;
		}
	
		for (var x = 0; x < 18; x++) {
			mod = (!test && ( (bits >> x) & 1) === 1);
			this.modules[x % 3 + this.moduleCount - 8 - 3][Math.floor(x / 3)] = mod;
		}
	},
	
	setupTypeInfo : function(test, maskPattern) {
	
		var data = (this.errorCorrectLevel << 3) | maskPattern;
		var bits = QRUtil.getBCHTypeInfo(data);
        var mod;
	
		// vertical		
		for (var v = 0; v < 15; v++) {
	
			mod = (!test && ( (bits >> v) & 1) === 1);
	
			if (v < 6) {
				this.modules[v][8] = mod;
			} else if (v < 8) {
				this.modules[v + 1][8] = mod;
			} else {
				this.modules[this.moduleCount - 15 + v][8] = mod;
			}
		}
	
		// horizontal
		for (var h = 0; h < 15; h++) {
	
			mod = (!test && ( (bits >> h) & 1) === 1);
			
			if (h < 8) {
				this.modules[8][this.moduleCount - h - 1] = mod;
			} else if (h < 9) {
				this.modules[8][15 - h - 1 + 1] = mod;
			} else {
				this.modules[8][15 - h - 1] = mod;
			}
		}
	
		// fixed module
		this.modules[this.moduleCount - 8][8] = (!test);
	
	},
	
	mapData : function(data, maskPattern) {
		
		var inc = -1;
		var row = this.moduleCount - 1;
		var bitIndex = 7;
		var byteIndex = 0;
		
		for (var col = this.moduleCount - 1; col > 0; col -= 2) {
	
			if (col === 6) col--;
	
			while (true) {
	
				for (var c = 0; c < 2; c++) {
					
					if (this.modules[row][col - c] === null) {
						
						var dark = false;
	
						if (byteIndex < data.length) {
							dark = ( ( (data[byteIndex] >>> bitIndex) & 1) === 1);
						}
	
						var mask = QRUtil.getMask(maskPattern, row, col - c);
	
						if (mask) {
							dark = !dark;
						}
						
						this.modules[row][col - c] = dark;
						bitIndex--;
	
						if (bitIndex === -1) {
							byteIndex++;
							bitIndex = 7;
						}
					}
				}
								
				row += inc;
	
				if (row < 0 || this.moduleCount <= row) {
					row -= inc;
					inc = -inc;
					break;
				}
			}
		}
		
	}

};

QRCode.PAD0 = 0xEC;
QRCode.PAD1 = 0x11;

QRCode.createData = function(typeNumber, errorCorrectLevel, dataList) {
	
	var rsBlocks = QRRSBlock.getRSBlocks(typeNumber, errorCorrectLevel);
	
	var buffer = new QRBitBuffer();
	
	for (var i = 0; i < dataList.length; i++) {
		var data = dataList[i];
		buffer.put(data.mode, 4);
		buffer.put(data.getLength(), QRUtil.getLengthInBits(data.mode, typeNumber) );
		data.write(buffer);
	}

	// calc num max data.
	var totalDataCount = 0;
	for (var x = 0; x < rsBlocks.length; x++) {
		totalDataCount += rsBlocks[x].dataCount;
	}

	if (buffer.getLengthInBits() > totalDataCount * 8) {
		throw new Error("code length overflow. (" + 
            buffer.getLengthInBits() + 
            ">" +  
            totalDataCount * 8 + 
            ")");
	}

	// end code
	if (buffer.getLengthInBits() + 4 <= totalDataCount * 8) {
		buffer.put(0, 4);
	}

	// padding
	while (buffer.getLengthInBits() % 8 !== 0) {
		buffer.putBit(false);
	}

	// padding
	while (true) {
		
		if (buffer.getLengthInBits() >= totalDataCount * 8) {
			break;
		}
		buffer.put(QRCode.PAD0, 8);
		
		if (buffer.getLengthInBits() >= totalDataCount * 8) {
			break;
		}
		buffer.put(QRCode.PAD1, 8);
	}

	return QRCode.createBytes(buffer, rsBlocks);
};

QRCode.createBytes = function(buffer, rsBlocks) {

	var offset = 0;
	
	var maxDcCount = 0;
	var maxEcCount = 0;
	
	var dcdata = new Array(rsBlocks.length);
	var ecdata = new Array(rsBlocks.length);
	
	for (var r = 0; r < rsBlocks.length; r++) {

		var dcCount = rsBlocks[r].dataCount;
		var ecCount = rsBlocks[r].totalCount - dcCount;

		maxDcCount = Math.max(maxDcCount, dcCount);
		maxEcCount = Math.max(maxEcCount, ecCount);
		
		dcdata[r] = new Array(dcCount);
		
		for (var i = 0; i < dcdata[r].length; i++) {
			dcdata[r][i] = 0xff & buffer.buffer[i + offset];
		}
		offset += dcCount;
		
		var rsPoly = QRUtil.getErrorCorrectPolynomial(ecCount);
		var rawPoly = new QRPolynomial(dcdata[r], rsPoly.getLength() - 1);

		var modPoly = rawPoly.mod(rsPoly);
		ecdata[r] = new Array(rsPoly.getLength() - 1);
		for (var x = 0; x < ecdata[r].length; x++) {
            var modIndex = x + modPoly.getLength() - ecdata[r].length;
			ecdata[r][x] = (modIndex >= 0)? modPoly.get(modIndex) : 0;
		}

	}
	
	var totalCodeCount = 0;
	for (var y = 0; y < rsBlocks.length; y++) {
		totalCodeCount += rsBlocks[y].totalCount;
	}

	var data = new Array(totalCodeCount);
	var index = 0;

	for (var z = 0; z < maxDcCount; z++) {
		for (var s = 0; s < rsBlocks.length; s++) {
			if (z < dcdata[s].length) {
				data[index++] = dcdata[s][z];
			}
		}
	}

	for (var xx = 0; xx < maxEcCount; xx++) {
		for (var t = 0; t < rsBlocks.length; t++) {
			if (xx < ecdata[t].length) {
				data[index++] = ecdata[t][xx];
			}
		}
	}

	return data;

};

module.exports = QRCode;

};
window.QRLib={QR:req('index'),Level:req('QRErrorCorrectLevel')};})();
(function () {
  var box = document.getElementById('qr'), link = document.getElementById('qr-url');
  function draw() {
    var qr = new QRLib.QR(-1, QRLib.Level.M), text = encodeURI(link.textContent.trim()), n, size = 1;
    // smallest version that fits the address
    for (; size <= 40; size++) { try { qr = new QRLib.QR(size, QRLib.Level.M); qr.addData(text); qr.make(); break; } catch (err) {} }
    n = qr.getModuleCount();
    var path = '';
    for (var r = 0; r < n; r++) for (var c = 0; c < n; c++) if (qr.isDark(r, c)) path += 'M' + (c + 4) + ' ' + (r + 4) + 'h1v1h-1z';
    box.innerHTML = '<svg viewBox="0 0 ' + (n + 8) + ' ' + (n + 8) + '" width="220" height="220" shape-rendering="crispEdges"><rect width="100%" height="100%" fill="#fff"/><path d="' + path + '" fill="#000"/></svg>';
  }
  draw();
})();
</script>
<?php page_footer();
}

elseif ($page === 'register') {
$fields = ['full_name'=>['Full Name','text'], 'email'=>['Email Address','email'], 'phone'=>['Phone Number','tel'],
           'university_id'=>['University ID','text'], 'department'=>['Department / Major','text']];
$errors = [];
if (is_post()) {
    foreach (array_merge(array_keys($fields), ['reason']) as $f) if (post($f) === '') { $errors[] = 'All fields are required.'; break; }
    if (!filter_var(post('email'), FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
    $pass = (string)($_POST['password'] ?? '');
    if (strlen($pass) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($pass !== (string)($_POST['password2'] ?? '')) $errors[] = 'Password and confirmation do not match.';
    if (!$errors && run('SELECT 1 FROM users WHERE email=?', [post('email')])->fetch()) $errors[] = 'This email is already registered.';
    if (!$errors) {
        // The very first account becomes the administrator; everyone else waits for approval.
        $first = !run('SELECT COUNT(*) FROM users')->fetchColumn();
        run('INSERT INTO users (full_name,email,password_hash,phone,university_id,department,reason,role,status,created_at) VALUES (?,?,?,?,?,?,?,?,?,?)',
            [post('full_name'), post('email'), password_hash($pass, PASSWORD_DEFAULT), post('phone'), post('university_id'),
             post('department'), post('reason'), $first ? 'admin' : 'operator', $first ? 'approved' : 'pending', now()]);
        flash(__($first ? 'Administrator account created. You can sign in now.' : 'Your request was sent. Wait for the administrator to approve it.'));
        go('?page=login');
    }
}
page_header();
?>
<div class="row justify-content-center"><div class="col-lg-7"><div class="card surface-card p-4">
  <h4 class="fw-bold mb-3"><?= e(__('Create Account')) ?></h4>
  <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e(__($er)) ?></div><?php endforeach ?>
  <form method="post" class="row g-3"><?= csrf() ?>
    <?php foreach ($fields as $name => [$label, $type]): ?>
      <div class="col-md-6"><label class="form-label"><?= e(__($label)) ?></label>
        <input class="form-control" type="<?= $type ?>" name="<?= $name ?>" value="<?= e(post($name)) ?>" required></div>
    <?php endforeach ?>
    <div class="col-md-6"></div>
    <div class="col-md-6"><label class="form-label"><?= e(__('Password')) ?></label><input class="form-control" type="password" name="password" minlength="8" required></div>
    <div class="col-md-6"><label class="form-label"><?= e(__('Confirm Password')) ?></label><input class="form-control" type="password" name="password2" minlength="8" required></div>
    <div class="col-12"><label class="form-label"><?= e(__('Reason for access')) ?></label><textarea class="form-control" name="reason" maxlength="500" required><?= e(post('reason')) ?></textarea></div>
    <div class="col-12"><button class="btn btn-success px-4"><?= e(__('Send Request')) ?></button></div>
  </form>
</div></div></div>
<?php page_footer();
}

elseif ($page === 'login') {
if (user()) go('?page=dashboard');
$error = '';
if (is_post()) {
    $row = run('SELECT * FROM users WHERE email=?', [post('email')])->fetch();
    if (!$row || !password_verify((string)($_POST['password'] ?? ''), $row['password_hash'])) $error = 'Wrong email or password.';
    elseif ($row['status'] !== 'approved') $error = ['pending'=>'Your account is still waiting for approval.', 'rejected'=>'Your request was rejected.'][$row['status']] ?? 'Your account is disabled.';
    else {
        session_regenerate_id(true);
        $_SESSION['uid'] = $row['id'];
        audit('login', $row['email']);
        go('?page=dashboard');
    }
}
page_header();
?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card surface-card p-4">
  <h4 class="fw-bold mb-3"><?= e(__('Sign In')) ?></h4>
  <?php if ($error): ?><div class="alert alert-danger"><?= e(__($error)) ?></div><?php endif ?>
  <form method="post"><?= csrf() ?>
    <label class="form-label"><?= e(__('Email Address')) ?></label><input class="form-control mb-3" type="email" name="email" required>
    <label class="form-label"><?= e(__('Password')) ?></label><input class="form-control mb-3" type="password" name="password" required>
    <button class="btn btn-primary w-100"><?= e(__('Sign In')) ?></button>
  </form>
</div></div></div>
<?php page_footer();
}

elseif ($page === 'logout') {
if (is_post()) { $_SESSION = []; session_destroy(); }
go('?page=index');
}

elseif ($page === 'dashboard') {
$me = require_login();

if (is_post()) {
    $act = post('act');
    if ($act === 'delete') {
        run('DELETE FROM monitored_files WHERE id=?', [post('id')]);
        audit('file_delete', post('id')); flash(__('Deleted.'));
    } elseif ($act === 'save') {
        $hash = strtolower(post('sha256'));
        if (!preg_match('/^[a-f0-9]{64}$/', $hash) || post('host') === '' || post('path') === '' || !ctype_digit(post('file_size'))) {
            flash(__('Check the values: SHA-256 must be 64 hexadecimal characters.'), 'danger');
            go('?page=dashboard' . (post('id') ? '&edit=' . urlencode(post('id')) : ''));
        }
        $host = run('SELECT id FROM hosts WHERE name=?', [post('host')])->fetchColumn();
        if (!$host) { run('INSERT INTO hosts (added_by,name,created_at) VALUES (?,?,?)', [$me['id'], post('host'), now()]); $host = db()->lastInsertId(); }
        $mode = post('mode') === 'realtime' ? 'realtime' : 'scheduled';
        $id = post('id');
        if ($id) run('UPDATE monitored_files SET host_id=?, path=?, monitoring_mode=? WHERE id=?', [$host, post('path'), $mode, $id]);
        else { run('INSERT INTO monitored_files (host_id,path,monitoring_mode) VALUES (?,?,?)', [$host, post('path'), $mode]); $id = db()->lastInsertId(); }
        // Each save adds a new baseline version; the latest one is the active baseline.
        run('INSERT INTO baselines (file_id,created_by,sha256,permissions,file_owner,file_size,created_at) VALUES (?,?,?,?,?,?,?)',
            [$id, $me['id'], $hash, post('permissions'), post('file_owner'), post('file_size'), now()]);
        audit('baseline_save', post('path')); flash(__('Baseline saved.'));
    } elseif ($act === 'compare') {
        $b = run('SELECT b.*, f.path FROM baselines b JOIN monitored_files f ON f.id=b.file_id WHERE f.id=? ORDER BY b.id DESC LIMIT 1', [post('file_id')])->fetch();
        if (!$b) go('?page=dashboard');
        $diff = []; $type = '';
        if (isset($_POST['deleted'])) { $type = 'Deletion'; $diff[] = __('File is missing'); }
        else {
            if (post('sha256') !== '' && strtolower(post('sha256')) !== $b['sha256']) { $type = 'Modification'; $diff[] = 'SHA-256'; }
            if (post('file_size') !== '' && (int)post('file_size') !== (int)$b['file_size']) { $type = 'Modification'; $diff[] = __('Size') . ": {$b['file_size']} → " . (int)post('file_size'); }
            foreach (['permissions'=>'Permissions', 'file_owner'=>'Owner'] as $k => $label) {
                if (post($k) !== '' && post($k) !== $b[$k]) { $type = $type ?: 'Permission Change'; $diff[] = __($label) . ": {$b[$k]} → " . post($k); }
            }
        }
        if (!$type) { flash(__('No change: the file matches its baseline.'), 'info'); go('?page=dashboard'); }
        $severity = 'Low'; $ruleId = null;
        foreach (run('SELECT * FROM severity_rules ORDER BY id DESC')->fetchAll() as $r) {
            if (fnmatch($r['path_pattern'], $b['path'])) { $severity = $r['severity']; $ruleId = $r['id']; break; }
        }
        $pre = run('SELECT 1 FROM preapproved_changes WHERE file_id=? AND starts_at<=? AND ends_at>=?', [$b['file_id'], now(), now()])->fetch();
        run('INSERT INTO change_events (file_id,baseline_id,rule_id,change_type,severity,diff_summary,status,detected_at) VALUES (?,?,?,?,?,?,?,?)',
            [$b['file_id'], $b['id'], $ruleId, $type, $severity, mb_substr(implode(' | ', $diff), 0, 500), $pre ? 'preapproved' : 'pending', now()]);
        if (!$pre) run("INSERT INTO review_requests (event_id,requested_by,decision,requested_at) VALUES (?,?,'pending',?)", [db()->lastInsertId(), $me['id'], now()]);
        audit('change_logged', $b['path']); flash(__('Change detected and logged.'), 'warning');
        go('?page=reports');
    }
    go('?page=dashboard');
}

$files = run('SELECT f.*, h.name AS host, b.sha256, b.permissions, b.file_owner, b.file_size FROM monitored_files f
    JOIN hosts h ON h.id=f.host_id JOIN baselines b ON b.id=(SELECT MAX(id) FROM baselines WHERE file_id=f.id) ORDER BY f.id DESC')->fetchAll();
$edit = null;
foreach ($files as $f) if ($f['id'] == ($_GET['edit'] ?? 0)) $edit = $f;
$kpi = ['Watched Files' => count($files),
        'Detected Changes' => run('SELECT COUNT(*) FROM change_events')->fetchColumn(),
        'Review Requests' => run("SELECT COUNT(*) FROM change_events WHERE status='pending'")->fetchColumn(),
        'Pre-Approved / Accepted' => run("SELECT COUNT(*) FROM change_events WHERE status IN ('approved','preapproved')")->fetchColumn()];
page_header();
?>
<h4 class="fw-bold mb-3"><?= e(__('Monitoring & Operations')) ?></h4>
<div class="row g-3 mb-4">
  <?php foreach ($kpi as $label => $n): ?><div class="col-6 col-lg-3"><div class="card surface-card p-3"><div class="text-muted small"><?= e(__($label)) ?></div><div class="fs-3 fw-bold text-primary"><?= (int)$n ?></div></div></div><?php endforeach ?>
</div>

<div class="card surface-card p-4 mb-4">
  <h5 class="fw-bold"><?= e(__($edit ? 'Edit File & Baseline' : 'Add File & Baseline')) ?></h5>
  <form method="post" class="row g-3"><?= csrf() ?><input type="hidden" name="act" value="save"><input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
    <?php foreach (['host'=>['Server / Host','srv-web-01'], 'path'=>['Monitored File Path','/etc/nginx/nginx.conf'], 'permissions'=>['Permissions','0644'],
                    'file_owner'=>['Owner','root:root'], 'file_size'=>['File Size (Bytes)','4096'], 'sha256'=>['SHA-256 Hash','']] as $k => [$label, $ph]): ?>
      <div class="col-md-4"><label class="form-label small fw-bold"><?= e(__($label)) ?></label>
        <input class="form-control form-control-sm ltr" name="<?= $k ?>" value="<?= e($edit[$k] ?? '') ?>" placeholder="<?= e($ph) ?>" required></div>
    <?php endforeach ?>
    <div class="col-md-4"><label class="form-label small fw-bold"><?= e(__('Monitoring Mode')) ?></label>
      <select class="form-select form-select-sm" name="mode"><?php foreach (['scheduled','realtime'] as $m): ?>
        <option value="<?= $m ?>" <?= ($edit['monitoring_mode'] ?? '') === $m ? 'selected' : '' ?>><?= e(__($m)) ?></option><?php endforeach ?></select></div>
    <div class="col-12"><button class="btn btn-primary btn-sm px-4"><?= e(__('Save')) ?></button>
      <?php if ($edit): ?><a class="btn btn-outline-secondary btn-sm" href="?page=dashboard"><?= e(__('Cancel')) ?></a><?php endif ?></div>
  </form>
</div>

<div class="card surface-card p-4 mb-4"><div class="table-responsive">
  <table class="table table-sm table-bordered align-middle small mb-0">
    <tr class="table-light"><?php foreach (['Host','Path','Mode','Perms / Owner','Size','SHA-256','Actions'] as $h): ?><th><?= e(__($h)) ?></th><?php endforeach ?></tr>
    <?php foreach ($files as $f): ?>
    <tr><td><?= e($f['host']) ?></td><td><code><?= e($f['path']) ?></code></td><td><?= e(__($f['monitoring_mode'])) ?></td>
      <td><code><?= e($f['permissions'] . ' / ' . $f['file_owner']) ?></code></td><td><?= (int)$f['file_size'] ?></td><td><code><?= e(substr($f['sha256'], 0, 8)) ?>…</code></td>
      <td class="text-nowrap"><a class="btn btn-outline-primary btn-sm" href="?page=dashboard&edit=<?= (int)$f['id'] ?>"><?= e(__('Edit')) ?></a>
        <form method="post" class="d-inline" onsubmit="return confirm(<?= e(json_encode(__('Are you sure?'), JSON_UNESCAPED_UNICODE)) ?>)"><?= csrf() ?><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= (int)$f['id'] ?>"><button class="btn btn-outline-danger btn-sm"><?= e(__('Delete')) ?></button></form></td></tr>
    <?php endforeach ?>
    <?php if (!$files): ?><tr><td colspan="7" class="text-center text-muted"><?= e(__('No records yet.')) ?></td></tr><?php endif ?>
  </table>
</div></div>

<?php if ($files): ?>
<div class="card surface-card p-4">
  <h5 class="fw-bold"><?= e(__('Compare With Baseline')) ?></h5>
  <p class="text-muted small"><?= e(__('Enter the current values of the file. Empty fields are not compared.')) ?></p>
  <form method="post" class="row g-3"><?= csrf() ?><input type="hidden" name="act" value="compare">
    <div class="col-md-4"><label class="form-label small fw-bold"><?= e(__('Monitored File Path')) ?></label>
      <select class="form-select form-select-sm" name="file_id"><?php foreach ($files as $f): ?><option value="<?= (int)$f['id'] ?>"><?= e($f['host'] . ' : ' . $f['path']) ?></option><?php endforeach ?></select></div>
    <?php foreach (['sha256'=>'SHA-256 Hash', 'file_size'=>'File Size (Bytes)', 'permissions'=>'Permissions', 'file_owner'=>'Owner'] as $k => $label): ?>
      <div class="col-md-4"><label class="form-label small fw-bold"><?= e(__($label)) ?></label><input class="form-control form-control-sm ltr" name="<?= $k ?>"></div>
    <?php endforeach ?>
    <div class="col-md-4 align-self-end"><label><input type="checkbox" name="deleted"> <?= e(__('File is missing')) ?></label></div>
    <div class="col-12"><button class="btn btn-warning btn-sm px-4 fw-bold"><?= e(__('Run Comparison')) ?></button></div>
  </form>
</div>
<?php endif;
page_footer();
}

elseif ($page === 'reports') {
$me = require_login();
if (is_post()) {
    $act = post('act'); $id = post('id');
    if ($act === 'delete') { run('DELETE FROM change_events WHERE id=?', [$id]); audit('event_delete', $id); flash(__('Deleted.')); }
    elseif ($act === 'update' && in_array(post('severity'), ['Critical','High','Medium','Low'], true)) {
        run('UPDATE change_events SET severity=?, diff_summary=? WHERE id=?', [post('severity'), mb_substr(post('diff_summary'), 0, 500), $id]);
        audit('event_update', $id); flash(__('Saved.'));
    } elseif (in_array($act, ['approved','rejected'], true)) {
        require_admin();
        run('UPDATE change_events SET status=? WHERE id=?', [$act, $id]);
        run('UPDATE review_requests SET decision=?, reviewed_by=?, decided_at=? WHERE event_id=?', [$act, $me['id'], now(), $id]);
        audit('review_' . $act, $id); flash(__('Saved.'));
    }
    go('?page=reports');
}
$events = run('SELECT c.*, f.path, h.name AS host FROM change_events c JOIN monitored_files f ON f.id=c.file_id JOIN hosts h ON h.id=f.host_id ORDER BY c.id DESC')->fetchAll();
$count = array_count_values(array_column($events, 'severity'));
page_header();
?>
<div class="d-flex justify-content-between mb-3"><h4 class="fw-bold"><?= e(__('Audit Log & Reports')) ?></h4>
  <button class="btn btn-success btn-sm no-print" onclick="window.print()"><?= e(__('Print / Save PDF Report')) ?></button></div>
<p><?php foreach (['Critical','High','Medium','Low'] as $s) echo badge($s) . ' ' . (int)($count[$s] ?? 0) . ' &nbsp; '; ?></p>
<div class="card surface-card p-3"><div class="table-responsive">
<table class="table table-sm table-bordered align-middle small mb-0">
  <tr class="table-light"><?php foreach (['#','File / Path','Change Type','Severity','Status','Comparison Details'] as $h): ?><th><?= e(__($h)) ?></th><?php endforeach ?><th class="no-print"><?= e(__('Actions')) ?></th></tr>
  <?php foreach ($events as $c): $f = 'ev' . (int)$c['id']; ?>
  <tr><td><?= (int)$c['id'] ?></td><td><?= e($c['host']) ?><br><code><?= e($c['path']) ?></code></td><td><?= e(__($c['change_type'])) ?></td>
    <td><?= badge($c['severity']) ?>
      <select form="<?= $f ?>" name="severity" class="form-select form-select-sm mt-1 no-print"><?php foreach (['Critical','High','Medium','Low'] as $s): ?><option value="<?= $s ?>" <?= $s === $c['severity'] ? 'selected' : '' ?>><?= e(__($s)) ?></option><?php endforeach ?></select></td>
    <td><?= badge($c['status']) ?></td>
    <td><input form="<?= $f ?>" name="diff_summary" class="form-control form-control-sm" value="<?= e($c['diff_summary']) ?>"></td>
    <td class="no-print"><form method="post" id="<?= $f ?>" class="d-flex flex-wrap gap-1"><?= csrf() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
      <button class="btn btn-outline-primary btn-sm" name="act" value="update"><?= e(__('Save')) ?></button>
      <button class="btn btn-outline-danger btn-sm" name="act" value="delete" onclick="return confirm(<?= e(json_encode(__('Are you sure?'), JSON_UNESCAPED_UNICODE)) ?>)"><?= e(__('Delete')) ?></button>
      <?php if ($me['role'] === 'admin' && $c['status'] === 'pending'): ?>
        <button class="btn btn-success btn-sm" name="act" value="approved"><?= e(__('Approve')) ?></button>
        <button class="btn btn-danger btn-sm" name="act" value="rejected"><?= e(__('Reject')) ?></button>
      <?php endif ?></form></td></tr>
  <?php endforeach ?>
  <?php if (!$events): ?><tr><td colspan="7" class="text-center text-muted"><?= e(__('No records yet.')) ?></td></tr><?php endif ?>
</table></div></div>
<?php page_footer();
}

elseif ($page === 'rules') {
$me = require_admin();
if (is_post()) {
    $act = post('act');
    if ($act === 'add_rule' && post('pattern') !== '' && in_array(post('severity'), ['Critical','High','Medium','Low'], true))
        run('INSERT INTO severity_rules (created_by,path_pattern,severity) VALUES (?,?,?)', [$me['id'], post('pattern'), post('severity')]);
    if ($act === 'del_rule') run('DELETE FROM severity_rules WHERE id=?', [post('id')]);
    $from = str_replace('T', ' ', post('starts_at')); $to = str_replace('T', ' ', post('ends_at'));
    if ($act === 'add_pre' && $from !== '' && $to > $from && post('reason') !== '')
        run('INSERT INTO preapproved_changes (file_id,approved_by,reason,starts_at,ends_at) VALUES (?,?,?,?,?)', [post('file_id'), $me['id'], post('reason'), "$from:00", "$to:00"]);
    if ($act === 'del_pre') run('DELETE FROM preapproved_changes WHERE id=?', [post('id')]);
    audit($act, post('pattern') . post('reason') . post('id'));
    go('?page=rules');
}
$rules = run('SELECT * FROM severity_rules ORDER BY id DESC')->fetchAll();
$files = run('SELECT f.id, f.path, h.name AS host FROM monitored_files f JOIN hosts h ON h.id=f.host_id')->fetchAll();
$pres = run('SELECT p.*, f.path FROM preapproved_changes p JOIN monitored_files f ON f.id=p.file_id ORDER BY p.id DESC')->fetchAll();
page_header();
?>
<div class="card surface-card p-4 mb-4"><h5 class="fw-bold"><?= e(__('Severity Rules')) ?></h5>
  <form method="post" class="row g-2 mb-3"><?= csrf() ?><input type="hidden" name="act" value="add_rule">
    <div class="col-md-6"><input class="form-control form-control-sm ltr" name="pattern" placeholder="/etc/*.conf" required></div>
    <div class="col-md-4"><select class="form-select form-select-sm" name="severity"><?php foreach (['Critical','High','Medium','Low'] as $s): ?><option value="<?= $s ?>"><?= e(__($s)) ?></option><?php endforeach ?></select></div>
    <div class="col-md-2"><button class="btn btn-primary btn-sm w-100"><?= e(__('Add')) ?></button></div></form>
  <table class="table table-sm table-bordered align-middle small"><?php foreach ($rules as $r): ?>
    <tr><td><code><?= e($r['path_pattern']) ?></code></td><td><?= badge($r['severity']) ?></td>
      <td><form method="post" class="m-0"><?= csrf() ?><input type="hidden" name="act" value="del_rule"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-outline-danger btn-sm"><?= e(__('Delete')) ?></button></form></td></tr>
  <?php endforeach ?></table></div>
<div class="card surface-card p-4"><h5 class="fw-bold"><?= e(__('Pre-Approved Changes')) ?></h5>
  <form method="post" class="row g-2 mb-3"><?= csrf() ?><input type="hidden" name="act" value="add_pre">
    <div class="col-md-4"><select class="form-select form-select-sm" name="file_id" required><?php foreach ($files as $f): ?><option value="<?= (int)$f['id'] ?>"><?= e($f['host'] . ' : ' . $f['path']) ?></option><?php endforeach ?></select></div>
    <div class="col-md-3"><input type="datetime-local" class="form-control form-control-sm" name="starts_at" required></div>
    <div class="col-md-3"><input type="datetime-local" class="form-control form-control-sm" name="ends_at" required></div>
    <div class="col-md-10"><input class="form-control form-control-sm" name="reason" placeholder="<?= e(__('Reason')) ?>" required></div>
    <div class="col-md-2"><button class="btn btn-primary btn-sm w-100" <?= $files ? '' : 'disabled' ?>><?= e(__('Add')) ?></button></div></form>
  <table class="table table-sm table-bordered align-middle small"><?php foreach ($pres as $p): ?>
    <tr><td><code><?= e($p['path']) ?></code></td><td><?= e($p['starts_at']) ?><br><?= e($p['ends_at']) ?></td><td><?= e($p['reason']) ?></td>
      <td><form method="post" class="m-0"><?= csrf() ?><input type="hidden" name="act" value="del_pre"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-outline-danger btn-sm"><?= e(__('Delete')) ?></button></form></td></tr>
  <?php endforeach ?></table></div>
<?php page_footer();
}

elseif ($page === 'users') {
$me = require_admin();
if (is_post() && (int)post('id') !== (int)$me['id']) {   // the admin cannot change their own account here
    $act = post('act'); $id = post('id');
    if (in_array($act, ['approved','rejected','disabled'], true)) run('UPDATE users SET status=? WHERE id=?', [$act, $id]);
    elseif (in_array($act, ['admin','operator'], true)) run('UPDATE users SET role=? WHERE id=?', [$act, $id]);
    elseif ($act === 'delete') run('DELETE FROM users WHERE id=?', [$id]);
    audit('user_' . $act, $id); flash(__('Saved.'));
    go('?page=users');
}
$users = run('SELECT * FROM users ORDER BY id DESC')->fetchAll();
page_header();
?>
<h4 class="fw-bold mb-3"><?= e(__('Users')) ?></h4>
<?php foreach ($users as $r): ?>
<div class="card surface-card p-3 mb-3 small">
  <div><strong><?= e($r['full_name']) ?></strong> <?= badge($r['status']) ?> <span class="badge bg-info text-dark"><?= e(__($r['role'])) ?></span></div>
  <div class="row mt-2"><?php foreach (['email'=>'Email Address','phone'=>'Phone Number','university_id'=>'University ID','department'=>'Department / Major','created_at'=>'Date','reason'=>'Reason for access'] as $k => $label): ?>
    <div class="col-md-4"><span class="text-muted"><?= e(__($label)) ?>:</span> <?= e($r[$k]) ?></div><?php endforeach ?></div>
  <?php if ($r['id'] != $me['id']): $next = $r['role'] === 'admin' ? 'operator' : 'admin'; ?>
  <form method="post" class="d-flex flex-wrap gap-2 mt-2"><?= csrf() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
    <?php if ($r['status'] !== 'approved'): ?><button class="btn btn-success btn-sm" name="act" value="approved"><?= e(__('Approve')) ?></button><?php endif ?>
    <?php if ($r['status'] === 'pending'): ?><button class="btn btn-warning btn-sm" name="act" value="rejected"><?= e(__('Reject')) ?></button><?php endif ?>
    <?php if ($r['status'] === 'approved'): ?><button class="btn btn-outline-secondary btn-sm" name="act" value="disabled"><?= e(__('Disable')) ?></button>
      <button class="btn btn-outline-primary btn-sm" name="act" value="<?= $next ?>"><?= e(__('Make ' . $next)) ?></button><?php endif ?>
    <button class="btn btn-outline-danger btn-sm" name="act" value="delete" onclick="return confirm(<?= e(json_encode(__('Are you sure?'), JSON_UNESCAPED_UNICODE)) ?>)"><?= e(__('Delete')) ?></button>
  </form>
  <?php endif ?>
</div>
<?php endforeach;
page_footer();
}