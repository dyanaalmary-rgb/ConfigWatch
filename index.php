
<?php
// ConfigWatch - Complete Single-Page Interface with Visual Identity Logo & University Affiliation
$brandName = 'ConfigWatch';
$projectTitle = 'منصة مراقبة سلامة الملفات والتغييرات الأمنية للخوادم';
$universityName = 'جامعة تونتك الدولية للتكنولوجيا';
$universityCode = 'IUTT';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($brandName) ?> — <?= htmlspecialchars($universityCode) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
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
    .uni-tag {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.18);
      border-radius: 10px;
      padding: 6px 12px;
      font-size: 0.85rem;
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
  </style>
</head>
<body>

  <!-- الهوية البصرية: شعار ConfigWatch (عين مراقبة مكبرة + درع أمان + علامة تحقق) -->
  <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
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

      <!-- درع الهوية البصرية -->
      <path d="M40 5L69 16.5V39.5C69 57.5 56.8 71 40 75.5C23.2 71 11 57.5 11 39.5V16.5L40 5Z"
            fill="url(#cwShieldGrad)" stroke="url(#cwOuterGrad)" stroke-width="3.4" stroke-linejoin="round" />

      <!-- عين المراقبة الكبيرة الواضحة -->
      <path d="M16 40C22.5 27.5 30.8 22 40 22C49.2 22 57.5 27.5 64 40C57.5 52.5 49.2 58 40 58C30.8 58 22.5 52.5 16 40Z"
            fill="rgba(15, 23, 42, 0.85)" stroke="#67e8f9" stroke-width="3.2" stroke-linejoin="round" />

      <!-- القزحية وعلامة التحقق -->
      <circle cx="40" cy="40" r="10.2" fill="#0f172a" stroke="#38bdf8" stroke-width="2.8" />
      <path d="M35.5 40.3L38.6 43.6L45 36.6" fill="none" stroke="#2dd4bf" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
    </symbol>
  </svg>

  <!-- شريط التنقل العلوي -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm no-print">
    <div class="container">
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#" onclick="switchSection('sec-home'); return false;">
        <svg class="brand-mark-nav" aria-hidden="true">
          <use href="#configwatch-logo"></use>
        </svg>
        <span class="d-flex flex-column lh-1">
          <span><?= htmlspecialchars($brandName) ?></span>
          <span class="text-info fw-normal mt-1" style="font-size: 0.7rem;"><?= htmlspecialchars($universityCode) ?> — <?= htmlspecialchars($universityName) ?></span>
        </span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#cwNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="cwNavbar">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" id="nav-sec-home" href="#home" onclick="switchSection('sec-home'); return false;">الرئيسية</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="nav-sec-workspace" href="#workspace" onclick="switchSection('sec-workspace'); return false;">لوحة المراقبة والعمليات</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="nav-sec-reports" href="#reports" onclick="switchSection('sec-reports'); return false;">السجل والتقارير</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="nav-sec-auth" href="#auth" onclick="switchSection('sec-auth'); return false;">الدخول والتسجيل</a>
          </li>
        </ul>

        <div class="d-flex gap-2 mt-2 mt-lg-0">
          <button type="button" class="btn btn-outline-light btn-sm" onclick="switchSection('sec-auth')">تسجيل الدخول</button>
          <button type="button" class="btn btn-primary btn-sm" onclick="switchSection('sec-workspace')">لوحة المراقبة</button>
        </div>
      </div>
    </div>
  </nav>

  <main class="container py-4">

    <!-- =========================================================
         1) الصفحة الرئيسية والتعريفية
    ========================================================= -->
    <section id="sec-home" class="app-section">
      <div class="hero-banner p-4 p-md-5 mb-4 shadow">
        <div class="row align-items-center g-4">
          <div class="col-lg-8">
            <div class="identity-pill d-inline-flex align-items-center gap-3 mb-3">
              <svg class="brand-mark-hero" aria-hidden="true">
                <use href="#configwatch-logo"></use>
              </svg>
              <div>
                <span class="badge bg-info text-dark mb-1">Server File Integrity Monitoring (FIM)</span>
                <h1 class="h2 fw-bold mb-1"><?= htmlspecialchars($brandName) ?></h1>
                <div class="small text-info fw-semibold"><?= htmlspecialchars($universityName) ?> (<?= htmlspecialchars($universityCode) ?>)</div>
              </div>
            </div>

            <p class="lead mb-4" style="color: #e2e8f0;">
              <?= htmlspecialchars($projectTitle) ?>. يراقب ملفات الإعدادات المختارة على الخوادم، ويحفظ خط أساس موثوقًا (<strong>SHA-256</strong>، الأذونات، المالك، والحجم)، ثم يكتشف الاختلافات ويصنف خطورتها ويدير الاعتماد والمراجعة والتقارير.
            </p>

            <div class="d-flex flex-wrap gap-2">
              <button type="button" class="btn btn-primary px-4" onclick="switchSection('sec-workspace')">لوحة المراقبة والعمليات</button>
              <button type="button" class="btn btn-outline-light px-4" onclick="switchSection('sec-reports')">السجل والتقارير</button>
              <button type="button" class="btn btn-light text-dark px-4" onclick="switchSection('sec-auth')">تسجيل الدخول / حساب جديد</button>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="bg-white text-dark rounded-3 p-3 shadow-sm">
              <div class="d-flex align-items-center gap-2 border-bottom pb-2 mb-3">
                <svg class="brand-mark-badge" aria-hidden="true">
                  <use href="#configwatch-logo"></use>
                </svg>
                <div>
                  <h6 class="fw-bold mb-0">أنواع التغييرات الأربعة المكتشفة</h6>
                  <small class="text-muted"><?= htmlspecialchars($universityCode) ?> — <?= htmlspecialchars($universityName) ?></small>
                </div>
              </div>
              <ul class="list-unstyled small mb-0">
                <li class="mb-2"><strong>1. إضافة ملف/مسار:</strong> مسار جديد ليس له خط أساس.</li>
                <li class="mb-2"><strong>2. حذف ملف:</strong> الملف لم يعد موجودًا في المسار المحدد.</li>
                <li class="mb-2"><strong>3. تعديل محتوى:</strong> اختلاف بصمة <code>SHA-256</code> أو حجم الملف.</li>
                <li><strong>4. تغيير صلاحيات:</strong> اختلاف الأذونات أو مالك الملف.</li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- الوظائف المطلوبة الثمانية + الأدوار -->
      <div class="row g-4 mb-4">
        <div class="col-lg-7">
          <div class="card surface-card h-100 p-3">
            <div class="card-body">
              <h5 class="fw-bold text-primary mb-3">الوظائف الأساسية للنظام</h5>
              <ol class="small text-secondary mb-0 lh-lg">
                <li><strong>اختيار الملفات والمسارات المراد مراقبتها</strong> (مثل ملفات إعدادات الخوادم و<code>hosts</code>).</li>
                <li><strong>إنشاء خط أساس</strong> يتضمن <code>SHA-256</code> والأذونات والمالك وحجم الملف.</li>
                <li><strong>تنفيذ مراقبة فورية أو دورية</strong> حسب طبيعة المسار.</li>
                <li><strong>اكتشاف إضافة ملف أو حذفه أو تعديله أو تغيير صلاحياته</strong>.</li>
                <li><strong>مقارنة حالة الملف الحالية بخط الأساس</strong> وإبراز الفروقات.</li>
                <li><strong>تصنيف التغييرات حسب أهميتها الأمنية</strong> (حرجة، عالية، متوسطة، منخفضة).</li>
                <li><strong>تسجيل تغييرات معتمدة مسبقًا وطلبات مراجعة التغييرات الأخرى</strong>.</li>
                <li><strong>إنشاء سجل أحداث وتقارير تفصيلية</strong> (مع إمكانية الطباعة والتصدير).</li>
              </ol>
            </div>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="card surface-card h-100 p-3">
            <div class="card-body">
              <h5 class="fw-bold text-primary mb-3">الأدوار وصلاحيات الوصول</h5>
              <div class="table-responsive mb-3">
                <table class="table table-sm table-bordered align-middle small mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>الدور</th>
                      <th>المسؤوليات الرئيسية</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td><strong>الزائر</strong></td>
                      <td>الاطلاع على النظام، إنشاء حساب، أو تسجيل الدخول.</td>
                    </tr>
                    <tr>
                      <td><strong>مسؤول النظام</strong></td>
                      <td>إدارة الأجهزة والملفات، إنشاء خط الأساس، الفحص والمقارنة، طلب المراجعة، والتقارير.</td>
                    </tr>
                    <tr>
                      <td><strong>مدير النظام</strong></td>
                      <td>إدارة المستخدمين وقواعد الخطورة، اعتماد/رفض الطلبات، ومراجعة سجل الأحداث.</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="p-3 rounded bg-light border small">
                <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($universityName) ?> (<?= htmlspecialchars($universityCode) ?>)</div>
                <div class="text-secondary">
                  يدعم ربط وكلاء فحص دوريين أو فوريين، وقواعد تصنيف مرنة، واعتماد مسبق للتغييرات المجدولة، وتقارير تفصيلية قابلة للطباعة.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         2) لوحة المراقبة والعمليات (خط الأساس، الفحص، التصنيف، المراجعة)
    ========================================================= -->
    <section id="sec-workspace" class="app-section d-none">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div class="d-flex align-items-center gap-2">
          <svg class="brand-mark-badge" aria-hidden="true">
            <use href="#configwatch-logo"></use>
          </svg>
          <div>
            <h4 class="fw-bold mb-1">لوحة المراقبة والعمليات الأمنية</h4>
            <p class="text-muted small mb-0"><?= htmlspecialchars($universityName) ?> (<?= htmlspecialchars($universityCode) ?>) — إدارة خطوط الأساس والمقارنة والتصنيف والمراجعة</p>
          </div>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-outline-primary btn-sm" onclick="switchSection('sec-reports')">عرض السجل والتقارير</button>
          <button type="button" class="btn btn-outline-dark btn-sm" onclick="switchSection('sec-home')">الرئيسية</button>
        </div>
      </div>

      <!-- بطاقات المؤشرات -->
      <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
          <div class="card metric-card p-3">
            <div class="text-muted small">الملفات المراقبة</div>
            <div class="fs-3 fw-bold text-primary mt-1" id="kpi-watched">3</div>
            <div class="small text-secondary">خطوط أساس نشطة</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="card metric-card p-3">
            <div class="text-muted small">التغييرات المكتشفة</div>
            <div class="fs-3 fw-bold text-danger mt-1" id="kpi-changes">2</div>
            <div class="small text-secondary">بمقارنة خط الأساس</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="card metric-card p-3">
            <div class="text-muted small">طلبات المراجعة</div>
            <div class="fs-3 fw-bold text-warning mt-1" id="kpi-reviews">1</div>
            <div class="small text-secondary">بانتظار قرار الإدارة</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="card metric-card p-3">
            <div class="text-muted small">معتمدة مسبقًا / مقبولة</div>
            <div class="fs-3 fw-bold text-success mt-1" id="kpi-approved">1</div>
            <div class="small text-secondary">تغييرات مصرح بها</div>
          </div>
        </div>
      </div>

      <!-- تبويبات العمل -->
      <div class="row g-4">
        <div class="col-lg-3">
          <div class="card surface-card p-2">
            <div class="nav flex-column nav-pills" role="tablist">
              <button class="nav-link active text-end mb-1" data-bs-toggle="pill" data-bs-target="#tab-baseline" type="button">
                1. مسار وخط الأساس
              </button>
              <button class="nav-link text-end mb-1" data-bs-toggle="pill" data-bs-target="#tab-compare" type="button">
                2. فحص ومقارنة وتصنيف
              </button>
              <button class="nav-link text-end mb-1" data-bs-toggle="pill" data-bs-target="#tab-rules" type="button">
                3. قواعد الخطورة والاعتماد المسبق
              </button>
              <button class="nav-link text-end" data-bs-toggle="pill" data-bs-target="#tab-admin-ops" type="button">
                4. إدارة المستخدمين والأدوار
              </button>
            </div>
          </div>
        </div>

        <div class="col-lg-9">
          <div class="card surface-card p-4">
            <div class="tab-content">

              <!-- تبويب 1: اختيار الملفات والمسارات وإنشاء خط الأساس -->
              <div class="tab-pane fade show active" id="tab-baseline">
                <h5 class="fw-bold mb-1">اختيار الملفات والمسارات وحفظ خط الأساس</h5>
                <p class="text-muted small mb-3">تسجيل المسار، نمط المراقبة (فورية/دورية)، وحفظ بصمة SHA-256 والأذونات والمالك والحجم.</p>

                <div id="baseline-alert" class="alert alert-success d-none small" role="alert"></div>

                <form onsubmit="handleBaselineSubmit(event)" class="row g-3 mb-4">
                  <div class="col-md-6">
                    <label class="form-label small fw-bold">الخادم / الجهاز</label>
                    <input type="text" class="form-control form-control-sm" id="base-host" value="srv-web-01" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-bold">مسار الملف المراقب</label>
                    <input type="text" class="form-control form-control-sm" id="base-path" value="/etc/nginx/nginx.conf" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-bold">نمط المراقبة</label>
                    <select class="form-select form-select-sm" id="base-mode">
                      <option value="دورية (كل 15 دقيقة)">دورية (كل 15 دقيقة)</option>
                      <option value="فورية (Real-time)">فورية (Real-time)</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-bold">الأذونات (Permissions)</label>
                    <input type="text" class="form-control form-control-sm" id="base-perms" value="0644" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-bold">المالك (Owner)</label>
                    <input type="text" class="form-control form-control-sm" id="base-owner" value="root:root" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-bold">حجم الملف (Bytes)</label>
                    <input type="number" class="form-control form-control-sm" id="base-size" value="4096" min="0" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-bold">بصمة SHA-256</label>
                    <input type="text" class="form-control form-control-sm" id="base-hash" value="e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855" required>
                  </div>
                  <div class="col-12">
                    <button type="submit" class="btn btn-primary btn-sm px-4">حفظ خط الأساس</button>
                  </div>
                </form>

                <div class="table-responsive">
                  <table class="table table-sm table-bordered align-middle small mb-0" id="baseline-table">
                    <thead class="table-light">
                      <tr>
                        <th>الجهاز</th>
                        <th>المسار</th>
                        <th>المراقبة</th>
                        <th>الأذونات / المالك</th>
                        <th>الحجم</th>
                        <th>SHA-256 (مختصر)</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>srv-web-01</td>
                        <td><code>/etc/nginx/nginx.conf</code></td>
                        <td>دورية</td>
                        <td>0644 / root:root</td>
                        <td>4096 B</td>
                        <td><code>e3b0c442...b855</code></td>
                      </tr>
                      <tr>
                        <td>srv-db-01</td>
                        <td><code>/etc/hosts</code></td>
                        <td>فورية</td>
                        <td>0644 / root:root</td>
                        <td>512 B</td>
                        <td><code>8f434346...8a7e</code></td>
                      </tr>
                      <tr>
                        <td>srv-app-01</td>
                        <td><code>/etc/ssh/sshd_config</code></td>
                        <td>فورية</td>
                        <td>0600 / root:root</td>
                        <td>2840 B</td>
                        <td><code>2c26b46b...68ff</code></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- تبويب 2: الفحص والمقارنة واكتشاف التغيير وتصنيفه وطلب المراجعة -->
              <div class="tab-pane fade" id="tab-compare">
                <h5 class="fw-bold mb-1">مقارنة الحالة الحالية بخط الأساس وتصنيف التغيير</h5>
                <p class="text-muted small mb-3">مقارنة الحالة الحالية بخط الأساس لاكتشاف التغيير وتصنيفه وتسجيله كاعتماد مسبق أو طلب مراجعة.</p>

                <div id="compare-alert" class="alert alert-info d-none small" role="alert"></div>

                <form onsubmit="handleCompareSubmit(event)" class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-bold">الملف / المسار المفحوص</label>
                    <input type="text" class="form-control form-control-sm" id="cmp-path" value="/etc/hosts" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-bold">نوع التغيير المكتشف</label>
                    <select class="form-select form-select-sm" id="cmp-type">
                      <option value="تعديل (اختلاف SHA-256 أو الحجم)">تعديل (اختلاف SHA-256 أو الحجم)</option>
                      <option value="تغيير صلاحيات (اختلاف الأذونات أو المالك)">تغيير صلاحيات (اختلاف الأذونات أو المالك)</option>
                      <option value="إضافة (مسار جديد بدون خط أساس)">إضافة (مسار جديد بدون خط أساس)</option>
                      <option value="حذف (الملف غير موجود)">حذف (الملف غير موجود)</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-bold">الأهمية الأمنية (الخطورة)</label>
                    <select class="form-select form-select-sm" id="cmp-severity">
                      <option value="حرجة">حرجة</option>
                      <option value="عالية">عالية</option>
                      <option value="متوسطة">متوسطة</option>
                      <option value="منخفضة">منخفضة</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-bold">حالة الاعتماد / المراجعة</label>
                    <select class="form-select form-select-sm" id="cmp-approval">
                      <option value="طلب مراجعة (بانتظار القرار)">طلب مراجعة (بانتظار القرار)</option>
                      <option value="تغيير معتمد مسبقًا">تغيير معتمد مسبقًا</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-bold">ملخص الفروق مقارنة بخط الأساس</label>
                    <input type="text" class="form-control form-control-sm" id="cmp-diff" value="تغيرت بصمة SHA-256 والحجم من 512B إلى 640B" required>
                  </div>
                  <div class="col-12">
                    <button type="submit" class="btn btn-warning btn-sm px-4 fw-bold">تنفيذ المقارنة وتسجيل الحدث</button>
                  </div>
                </form>
              </div>

              <!-- تبويب 3: قواعد الخطورة والاعتماد المسبق -->
              <div class="tab-pane fade" id="tab-rules">
                <h5 class="fw-bold mb-2">قواعد التصنيف الأمني وسياسة الاعتماد المسبق</h5>
                <p class="text-muted small mb-3">تحديد مستويات الأهمية للمسارات الحساسة وتمييز التغييرات المجدولة المعتمدة مسبقًا عن التغييرات غير المتوقعة.</p>
                <div class="table-responsive">
                  <table class="table table-sm table-bordered align-middle small mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>نمط المسار / الحالة</th>
                        <th>الخطورة الافتراضية</th>
                        <th>سياسة التعامل</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td><code>/etc/hosts</code> وملفات الدخول والصلاحيات</td>
                        <td><span class="badge bg-danger">حرجة</span></td>
                        <td>يتطلب مراجعة واعتماد مدير النظام وتحديث خط الأساس</td>
                      </tr>
                      <tr>
                        <td>ملفات إعدادات الخدمات (<code>nginx.conf</code>, <code>sshd_config</code>)</td>
                        <td><span class="badge bg-warning text-dark">عالية</span></td>
                        <td>تُسجل كطلب مراجعة ما لم تكن ضمن نافذة اعتماد مسبق</td>
                      </tr>
                      <tr>
                        <td>ملفات إعدادات ثانوية أو تعليقات توثيقية</td>
                        <td><span class="badge bg-secondary">منخفضة</span></td>
                        <td>توثيق في السجل مع إمكانية الاعتماد السريع</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- تبويب 4: إدارة المستخدمين والأدوار والأمان -->
              <div class="tab-pane fade" id="tab-admin-ops">
                <h5 class="fw-bold mb-2">إدارة المستخدمين والأدوار وضوابط الأمان</h5>
                <p class="text-muted small mb-3">إدارة الحسابات والأدوار مع الالتزام بضوابط الجلسات، الصلاحيات، وتأمين الاستعلامات والمدخلات.</p>
                <ul class="small text-secondary mb-0 lh-lg">
                  <li><strong>إدارة المستخدمين:</strong> عرض الأدوار (<code>مسؤول النظام</code> / <code>مدير النظام</code>)، تفعيل أو تعطيل الحسابات، وحذف الحسابات غير النشطة.</li>
                  <li><strong>حماية الصفحات والجلسات:</strong> التحقق من الجلسة والدور في الصفحات المحمية وإنهاء الجلسة عند تسجيل الخروج.</li>
                  <li><strong>أساس الأمان:</strong> تشفير كلمات المرور، الاستعلامات المعدة مسبقًا، تنظيف المخرجات، وفحص الملفات المرفوعة.</li>
                </ul>
              </div>

            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         3) سجل الأحداث والتقارير التفصيلية
    ========================================================= -->
    <section id="sec-reports" class="app-section d-none">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div class="d-flex align-items-center gap-2">
          <svg class="brand-mark-badge" aria-hidden="true">
            <use href="#configwatch-logo"></use>
          </svg>
          <div>
            <h4 class="fw-bold mb-1">سجل الأحداث والتقارير التفصيلية</h4>
            <p class="text-muted small mb-0">متابعة الأحداث المكتشفة، الفروق مع خط الأساس، حالة الاعتماد/المراجعة، وطباعة التقرير</p>
          </div>
        </div>
        <div class="d-flex gap-2 no-print">
          <button type="button" class="btn btn-success btn-sm" onclick="window.print()">طباعة / حفظ تقرير PDF</button>
          <button type="button" class="btn btn-outline-dark btn-sm" onclick="switchSection('sec-workspace')">العودة للوحة</button>
        </div>
      </div>

      <!-- ملخص التقرير التفصيلي -->
      <div class="card surface-card p-3 mb-4">
        <div class="card-body">
          <div class="row g-3 text-center small">
            <div class="col-6 col-md-3">
              <div class="p-2 rounded bg-danger-subtle text-danger fw-bold">حرجة: <span id="rep-critical">1</span></div>
            </div>
            <div class="col-6 col-md-3">
              <div class="p-2 rounded bg-warning-subtle text-warning-emphasis fw-bold">عالية: <span id="rep-high">1</span></div>
            </div>
            <div class="col-6 col-md-3">
              <div class="p-2 rounded bg-primary-subtle text-primary fw-bold">متوسطة: <span id="rep-medium">0</span></div>
            </div>
            <div class="col-6 col-md-3">
              <div class="p-2 rounded bg-secondary-subtle text-dark fw-bold">منخفضة: <span id="rep-low">0</span></div>
            </div>
          </div>
        </div>
      </div>

      <!-- جدول سجل الأحداث والتفاصيل -->
      <div class="card surface-card p-3">
        <div class="card-body">
          <h6 class="fw-bold mb-3">سجل الأحداث والتغييرات التفصيلي</h6>
          <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle small mb-0" id="events-table">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>الملف / المسار</th>
                  <th>نوع التغيير</th>
                  <th>الخطورة</th>
                  <th>الحالة / المراجعة</th>
                  <th>تفاصيل المقارنة</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td><code>/etc/hosts</code></td>
                  <td>تعديل</td>
                  <td><span class="badge bg-danger">حرجة</span></td>
                  <td><span class="badge bg-warning text-dark">طلب مراجعة</span></td>
                  <td>إضافة سطر توجيه محلي جديد ومقارنة بصمة SHA-256 بخط الأساس</td>
                </tr>
                <tr>
                  <td>2</td>
                  <td><code>/etc/nginx/nginx.conf</code></td>
                  <td>تعديل</td>
                  <td><span class="badge bg-warning text-dark">عالية</span></td>
                  <td><span class="badge bg-success">تغيير معتمد مسبقًا</span></td>
                  <td>تحديث إعدادات الترويسات ضمن نافذة صيانة معتمدة مسبقًا</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         4) تسجيل الدخول وإنشاء حساب جديد
    ========================================================= -->
    <section id="sec-auth" class="app-section d-none">
      <div class="row g-4 justify-content-center">
        <div class="col-md-6 col-lg-5">
          <div class="card surface-card p-4 h-100">
            <div class="card-body">
              <div class="text-center mb-3">
                <svg class="brand-mark-badge" aria-hidden="true">
                  <use href="#configwatch-logo"></use>
                </svg>
              </div>
              <h5 class="fw-bold text-center mb-1">تسجيل الدخول</h5>
              <p class="text-muted text-center small mb-4">الدخول إلى حسابك في <?= htmlspecialchars($brandName) ?></p>
              <div id="auth-login-msg" class="alert alert-info d-none small" role="alert"></div>
              <form onsubmit="handleAuthLogin(event)">
                <div class="mb-3">
                  <label class="form-label small">البريد الإلكتروني</label>
                  <input type="email" class="form-control" id="auth-email" placeholder="admin@configwatch.local" required>
                </div>
                <div class="mb-3">
                  <label class="form-label small">كلمة المرور</label>
                  <input type="password" class="form-control" id="auth-pass" placeholder="••••••••" required>
                </div>
                <div class="d-grid mt-4">
                  <button type="submit" class="btn btn-primary">تسجيل الدخول</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-5">
          <div class="card surface-card p-4 h-100">
            <div class="card-body">
              <div class="text-center mb-3">
                <svg class="brand-mark-badge" aria-hidden="true">
                  <use href="#configwatch-logo"></use>
                </svg>
              </div>
              <h5 class="fw-bold text-center mb-1">إنشاء حساب جديد</h5>
              <p class="text-muted text-center small mb-4">تسجيل حساب جديد لإدارة الأجهزة والملفات</p>
              <div id="auth-reg-msg" class="alert d-none small" role="alert"></div>
              <form onsubmit="handleAuthRegister(event)">
                <div class="mb-3">
                  <label class="form-label small">الاسم الكامل</label>
                  <input type="text" class="form-control" id="reg-fullname" placeholder="الاسم الكامل" required>
                </div>
                <div class="mb-3">
                  <label class="form-label small">البريد الإلكتروني</label>
                  <input type="email" class="form-control" id="reg-usermail" placeholder="user@configwatch.local" required>
                </div>
                <div class="row g-2">
                  <div class="col-6">
                    <label class="form-label small">كلمة المرور</label>
                    <input type="password" class="form-control" id="reg-p1" minlength="6" required>
                  </div>
                  <div class="col-6">
                    <label class="form-label small">تأكيد كلمة المرور</label>
                    <input type="password" class="form-control" id="reg-p2" minlength="6" required>
                  </div>
                </div>
                <div class="d-grid mt-4">
                  <button type="submit" class="btn btn-success">إنشاء الحساب</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>

  <footer class="bg-white border-top py-3 mt-5 text-center text-muted small no-print">
    <div class="container d-flex flex-wrap justify-content-center align-items-center gap-2">
      <svg style="width: 28px; height: 28px;" aria-hidden="true">
        <use href="#configwatch-logo"></use>
      </svg>
      <span><?= htmlspecialchars($brandName) ?> — <?= htmlspecialchars($projectTitle) ?></span>
      <span class="badge bg-secondary"><?= htmlspecialchars($universityCode) ?></span>
      <span><?= htmlspecialchars($universityName) ?></span>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    let eventCounter = 2;

    function switchSection(sectionId) {
      document.querySelectorAll('.app-section').forEach(sec => sec.classList.add('d-none'));
      const target = document.getElementById(sectionId);
      if (target) target.classList.remove('d-none');

      document.querySelectorAll('#cwNavbar .nav-link').forEach(link => link.classList.remove('active'));
      const navLink = document.getElementById('nav-' + sectionId);
      if (navLink) navLink.classList.add('active');

      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function handleBaselineSubmit(e) {
      e.preventDefault();
      const host = document.getElementById('base-host').value.trim();
      const path = document.getElementById('base-path').value.trim();
      const mode = document.getElementById('base-mode').value;
      const perms = document.getElementById('base-perms').value.trim();
      const owner = document.getElementById('base-owner').value.trim();
      const size = document.getElementById('base-size').value.trim();
      const hash = document.getElementById('base-hash').value.trim();

      const shortHash = hash.length > 16 ? (hash.slice(0, 8) + '...' + hash.slice(-4)) : hash;
      const tbody = document.querySelector('#baseline-table tbody');
      const row = document.createElement('tr');
      row.innerHTML = `
        <td>${escapeHtml(host)}</td>
        <td><code>${escapeHtml(path)}</code></td>
        <td>${escapeHtml(mode.split(' ')[0])}</td>
        <td>${escapeHtml(perms)} / ${escapeHtml(owner)}</td>
        <td>${escapeHtml(size)} B</td>
        <td><code>${escapeHtml(shortHash)}</code></td>
      `;
      tbody.prepend(row);

      const watchedEl = document.getElementById('kpi-watched');
      watchedEl.textContent = String(Number(watchedEl.textContent) + 1);

      const alertBox = document.getElementById('baseline-alert');
      alertBox.textContent = 'تم حفظ خط الأساس للملف (' + path + ') على الجهاز (' + host + ') بنجاح.';
      alertBox.classList.remove('d-none');
    }

    function handleCompareSubmit(e) {
      e.preventDefault();
      eventCounter += 1;

      const path = document.getElementById('cmp-path').value.trim();
      const type = document.getElementById('cmp-type').value;
      const severity = document.getElementById('cmp-severity').value;
      const approval = document.getElementById('cmp-approval').value;
      const diff = document.getElementById('cmp-diff').value.trim();

      const sevBadgeMap = {
        'حرجة': 'bg-danger',
        'عالية': 'bg-warning text-dark',
        'متوسطة': 'bg-primary',
        'منخفضة': 'bg-secondary'
      };
      const statusBadge = approval.includes('مسبقًا')
        ? '<span class="badge bg-success">' + escapeHtml(approval) + '</span>'
        : '<span class="badge bg-warning text-dark">' + escapeHtml(approval) + '</span>';

      const tbody = document.querySelector('#events-table tbody');
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${eventCounter}</td>
        <td><code>${escapeHtml(path)}</code></td>
        <td>${escapeHtml(type.split(' (')[0])}</td>
        <td><span class="badge ${sevBadgeMap[severity] || 'bg-secondary'}">${escapeHtml(severity)}</span></td>
        <td>${statusBadge}</td>
        <td>${escapeHtml(diff)}</td>
      `;
      tbody.prepend(tr);

      const changesEl = document.getElementById('kpi-changes');
      changesEl.textContent = String(Number(changesEl.textContent) + 1);

      if (approval.includes('مسبقًا')) {
        const appEl = document.getElementById('kpi-approved');
        appEl.textContent = String(Number(appEl.textContent) + 1);
      } else {
        const revEl = document.getElementById('kpi-reviews');
        revEl.textContent = String(Number(revEl.textContent) + 1);
      }

      const repMap = {
        'حرجة': 'rep-critical',
        'عالية': 'rep-high',
        'متوسطة': 'rep-medium',
        'منخفضة': 'rep-low'
      };
      if (repMap[severity] && document.getElementById(repMap[severity])) {
        const targetRep = document.getElementById(repMap[severity]);
        targetRep.textContent = String(Number(targetRep.textContent) + 1);
      }

      const alertBox = document.getElementById('compare-alert');
      alertBox.textContent = 'تمت المقارنة وتسجيل الحدث (' + severity + ') للمسار ' + path + ' ضمن السجل والتقارير.';
      alertBox.classList.remove('d-none');
    }

    function handleAuthLogin(e) {
      e.preventDefault();
      const email = document.getElementById('auth-email').value.trim();
      const msg = document.getElementById('auth-login-msg');
      msg.textContent = 'تم التحقق المبدئي من نموذج الدخول للحساب (' + email + ').';
      msg.classList.remove('d-none');
    }

    function handleAuthRegister(e) {
      e.preventDefault();
      const name = document.getElementById('reg-fullname').value.trim();
      const p1 = document.getElementById('reg-p1').value;
      const p2 = document.getElementById('reg-p2').value;
      const msg = document.getElementById('auth-reg-msg');

      if (p1 !== p2) {
        msg.className = 'alert alert-danger small';
        msg.textContent = 'كلمة المرور وتأكيدها غير متطابقين.';
        msg.classList.remove('d-none');
        return;
      }

      msg.className = 'alert alert-success small';
      msg.textContent = 'تم التحقق المبدئي من بيانات الحساب لـ (' + name + ').';
      msg.classList.remove('d-none');
    }

    function escapeHtml(str) {
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }
  </script>
</body>
</html>