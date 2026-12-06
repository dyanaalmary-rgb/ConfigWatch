
<?php
// ConfigWatch - Complete Single-Page Interface (English / LTR) with Visual Identity Logo & University Affiliation
$brandName = 'ConfigWatch';
$projectTitle = 'Server File Integrity & Security Change Monitoring Platform';
$universityName = 'Twintech International University of Technology';
$universityCode = 'IUTT';
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($brandName) ?> — <?= htmlspecialchars($universityCode) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
  </style>
</head>
<body>

  <!-- Visual Identity: ConfigWatch Logo (Enlarged Monitoring Eye + Security Shield + Checkmark) -->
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

  <!-- Top Navigation Bar -->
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
            <a class="nav-link active" id="nav-sec-home" href="#home" onclick="switchSection('sec-home'); return false;">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="nav-sec-workspace" href="#workspace" onclick="switchSection('sec-workspace'); return false;">Monitoring &amp; Operations</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="nav-sec-reports" href="#reports" onclick="switchSection('sec-reports'); return false;">Audit Log &amp; Reports</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="nav-sec-auth" href="#auth" onclick="switchSection('sec-auth'); return false;">Sign In / Register</a>
          </li>
        </ul>

        <div class="d-flex gap-2 mt-2 mt-lg-0">
          <button type="button" class="btn btn-outline-light btn-sm" onclick="switchSection('sec-auth')">Sign In</button>
          <button type="button" class="btn btn-primary btn-sm" onclick="switchSection('sec-workspace')">Open Console</button>
        </div>
      </div>
    </div>
  </nav>

  <main class="container py-4">

    <!-- =========================================================
         1) Home / Overview Section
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
              <?= htmlspecialchars($projectTitle) ?>. Monitors selected server configuration files, stores a trusted baseline (<strong>SHA-256</strong>, permissions, owner, and file size), detects changes, classifies security severity, and manages pre-approved changes, review requests, and detailed reports.
            </p>

            <div class="d-flex flex-wrap gap-2">
              <button type="button" class="btn btn-primary px-4" onclick="switchSection('sec-workspace')">Monitoring &amp; Operations</button>
              <button type="button" class="btn btn-outline-light px-4" onclick="switchSection('sec-reports')">Audit Log &amp; Reports</button>
              <button type="button" class="btn btn-light text-dark px-4" onclick="switchSection('sec-auth')">Sign In / Create Account</button>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="bg-white text-dark rounded-3 p-3 shadow-sm">
              <div class="d-flex align-items-center gap-2 border-bottom pb-2 mb-3">
                <svg class="brand-mark-badge" aria-hidden="true">
                  <use href="#configwatch-logo"></use>
                </svg>
                <div>
                  <h6 class="fw-bold mb-0">Four Detected Change Types</h6>
                  <small class="text-muted"><?= htmlspecialchars($universityCode) ?> — <?= htmlspecialchars($universityName) ?></small>
                </div>
              </div>
              <ul class="list-unstyled small mb-0">
                <li class="mb-2"><strong>1. File / Path Added:</strong> A new path with no baseline record.</li>
                <li class="mb-2"><strong>2. File Deleted:</strong> The monitored file is no longer present.</li>
                <li class="mb-2"><strong>3. Content Modified:</strong> Difference in <code>SHA-256</code> hash or file size.</li>
                <li><strong>4. Permissions Changed:</strong> Difference in file permissions or owner.</li>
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
              <h5 class="fw-bold text-primary mb-3">Core System Functions</h5>
              <ol class="small text-secondary mb-0 lh-lg">
                <li><strong>Select files and paths to monitor</strong> (such as server configuration files and <code>hosts</code>).</li>
                <li><strong>Create a baseline</strong> containing <code>SHA-256</code>, permissions, owner, and file size.</li>
                <li><strong>Run real-time or scheduled monitoring</strong> according to path behavior.</li>
                <li><strong>Detect file addition, deletion, modification, or permission changes</strong>.</li>
                <li><strong>Compare current file state against the baseline</strong> and highlight differences.</li>
                <li><strong>Classify changes by security severity</strong> (Critical, High, Medium, Low).</li>
                <li><strong>Record pre-approved changes and review requests</strong> for other changes.</li>
                <li><strong>Generate an event log and detailed reports</strong> (printable and exportable).</li>
              </ol>
            </div>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="card surface-card h-100 p-3">
            <div class="card-body">
              <h5 class="fw-bold text-primary mb-3">Roles &amp; Access Responsibilities</h5>
              <div class="table-responsive mb-3">
                <table class="table table-sm table-bordered align-middle small mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>Role</th>
                      <th>Key Responsibilities</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td><strong>Visitor</strong></td>
                      <td>View platform overview, register a new account, or sign in.</td>
                    </tr>
                    <tr>
                      <td><strong>System Operator</strong></td>
                      <td>Manage devices and files, create baselines, compare states, request reviews, and view reports.</td>
                    </tr>
                    <tr>
                      <td><strong>System Administrator</strong></td>
                      <td>Manage users and severity rules, approve/reject requests, and review the audit log.</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="p-3 rounded bg-light border small">
                <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($universityName) ?> (<?= htmlspecialchars($universityCode) ?>)</div>
                <div class="text-secondary">
                  Structured for scheduled or real-time agent integration, configurable severity rules, pre-approved change windows, and printable detailed reports.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         2) Monitoring & Operations Workspace
    ========================================================= -->
    <section id="sec-workspace" class="app-section d-none">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div class="d-flex align-items-center gap-2">
          <svg class="brand-mark-badge" aria-hidden="true">
            <use href="#configwatch-logo"></use>
          </svg>
          <div>
            <h4 class="fw-bold mb-1">Monitoring &amp; Security Operations Console</h4>
            <p class="text-muted small mb-0"><?= htmlspecialchars($universityName) ?> (<?= htmlspecialchars($universityCode) ?>) — Baselines, comparison, severity classification, and review workflows</p>
          </div>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-outline-primary btn-sm" onclick="switchSection('sec-reports')">View Audit Log &amp; Reports</button>
          <button type="button" class="btn btn-outline-dark btn-sm" onclick="switchSection('sec-home')">Home</button>
        </div>
      </div>

      <!-- KPI Cards -->
      <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
          <div class="card metric-card p-3">
            <div class="text-muted small">Watched Files</div>
            <div class="fs-3 fw-bold text-primary mt-1" id="kpi-watched">3</div>
            <div class="small text-secondary">Active baselines</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="card metric-card p-3">
            <div class="text-muted small">Detected Changes</div>
            <div class="fs-3 fw-bold text-danger mt-1" id="kpi-changes">2</div>
            <div class="small text-secondary">Compared to baseline</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="card metric-card p-3">
            <div class="text-muted small">Review Requests</div>
            <div class="fs-3 fw-bold text-warning mt-1" id="kpi-reviews">1</div>
            <div class="small text-secondary">Pending decision</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="card metric-card p-3">
            <div class="text-muted small">Pre-Approved / Accepted</div>
            <div class="fs-3 fw-bold text-success mt-1" id="kpi-approved">1</div>
            <div class="small text-secondary">Authorized changes</div>
          </div>
        </div>
      </div>

      <!-- Workspace Tabs -->
      <div class="row g-4">
        <div class="col-lg-3">
          <div class="card surface-card p-2">
            <div class="nav flex-column nav-pills" role="tablist">
              <button class="nav-link active text-start mb-1" data-bs-toggle="pill" data-bs-target="#tab-baseline" type="button">
                1. Paths &amp; Baseline
              </button>
              <button class="nav-link text-start mb-1" data-bs-toggle="pill" data-bs-target="#tab-compare" type="button">
                2. Compare &amp; Classify
              </button>
              <button class="nav-link text-start mb-1" data-bs-toggle="pill" data-bs-target="#tab-rules" type="button">
                3. Severity Rules &amp; Pre-Approval
              </button>
              <button class="nav-link text-start" data-bs-toggle="pill" data-bs-target="#tab-admin-ops" type="button">
                4. Users, Roles &amp; Security
              </button>
            </div>
          </div>
        </div>

        <div class="col-lg-9">
          <div class="card surface-card p-4">
            <div class="tab-content">

              <!-- Tab 1: Select Paths & Create Baseline -->
              <div class="tab-pane fade show active" id="tab-baseline">
                <h5 class="fw-bold mb-1">Select Monitored Paths &amp; Save Baseline</h5>
                <p class="text-muted small mb-3">Register file paths, monitoring mode (Real-time or Scheduled), and store SHA-256 hash, permissions, owner, and size.</p>

                <div id="baseline-alert" class="alert alert-success d-none small" role="alert"></div>

                <form onsubmit="handleBaselineSubmit(event)" class="row g-3 mb-4">
                  <div class="col-md-6">
                    <label class="form-label small fw-bold">Server / Host</label>
                    <input type="text" class="form-control form-control-sm" id="base-host" value="srv-web-01" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-bold">Monitored File Path</label>
                    <input type="text" class="form-control form-control-sm" id="base-path" value="/etc/nginx/nginx.conf" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-bold">Monitoring Mode</label>
                    <select class="form-select form-select-sm" id="base-mode">
                      <option value="Scheduled (Every 15m)">Scheduled (Every 15m)</option>
                      <option value="Real-time">Real-time</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-bold">Permissions</label>
                    <input type="text" class="form-control form-control-sm" id="base-perms" value="0644" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-bold">Owner</label>
                    <input type="text" class="form-control form-control-sm" id="base-owner" value="root:root" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-bold">File Size (Bytes)</label>
                    <input type="number" class="form-control form-control-sm" id="base-size" value="4096" min="0" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-bold">SHA-256 Hash</label>
                    <input type="text" class="form-control form-control-sm" id="base-hash" value="e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855" required>
                  </div>
                  <div class="col-12">
                    <button type="submit" class="btn btn-primary btn-sm px-4">Save Baseline</button>
                  </div>
                </form>

                <div class="table-responsive">
                  <table class="table table-sm table-bordered align-middle small mb-0" id="baseline-table">
                    <thead class="table-light">
                      <tr>
                        <th>Host</th>
                        <th>Path</th>
                        <th>Mode</th>
                        <th>Perms / Owner</th>
                        <th>Size</th>
                        <th>SHA-256 (Short)</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>srv-web-01</td>
                        <td><code>/etc/nginx/nginx.conf</code></td>
                        <td>Scheduled</td>
                        <td>0644 / root:root</td>
                        <td>4096 B</td>
                        <td><code>e3b0c442...b855</code></td>
                      </tr>
                      <tr>
                        <td>srv-db-01</td>
                        <td><code>/etc/hosts</code></td>
                        <td>Real-time</td>
                        <td>0644 / root:root</td>
                        <td>512 B</td>
                        <td><code>8f434346...8a7e</code></td>
                      </tr>
                      <tr>
                        <td>srv-app-01</td>
                        <td><code>/etc/ssh/sshd_config</code></td>
                        <td>Real-time</td>
                        <td>0600 / root:root</td>
                        <td>2840 B</td>
                        <td><code>2c26b46b...68ff</code></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- Tab 2: Compare Against Baseline, Classify, Pre-Approve or Request Review -->
              <div class="tab-pane fade" id="tab-compare">
                <h5 class="fw-bold mb-1">Compare Current State with Baseline &amp; Classify Change</h5>
                <p class="text-muted small mb-3">Compare current file attributes against the baseline to detect change type, assign severity, and record as pre-approved or a review request.</p>

                <div id="compare-alert" class="alert alert-info d-none small" role="alert"></div>

                <form onsubmit="handleCompareSubmit(event)" class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-bold">Checked File / Path</label>
                    <input type="text" class="form-control form-control-sm" id="cmp-path" value="/etc/hosts" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-bold">Detected Change Type</label>
                    <select class="form-select form-select-sm" id="cmp-type">
                      <option value="Modification (SHA-256 or Size Diff)">Modification (SHA-256 or Size Diff)</option>
                      <option value="Permission Change (Perms or Owner Diff)">Permission Change (Perms or Owner Diff)</option>
                      <option value="Addition (New Path Without Baseline)">Addition (New Path Without Baseline)</option>
                      <option value="Deletion (File Missing)">Deletion (File Missing)</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-bold">Security Severity</label>
                    <select class="form-select form-select-sm" id="cmp-severity">
                      <option value="Critical">Critical</option>
                      <option value="High">High</option>
                      <option value="Medium">Medium</option>
                      <option value="Low">Low</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-bold">Approval / Review Status</label>
                    <select class="form-select form-select-sm" id="cmp-approval">
                      <option value="Review Request (Pending)">Review Request (Pending)</option>
                      <option value="Pre-Approved Change">Pre-Approved Change</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-bold">Comparison Diff Summary</label>
                    <input type="text" class="form-control form-control-sm" id="cmp-diff" value="SHA-256 hash changed and size increased from 512B to 640B" required>
                  </div>
                  <div class="col-12">
                    <button type="submit" class="btn btn-warning btn-sm px-4 fw-bold">Run Comparison &amp; Log Event</button>
                  </div>
                </form>
              </div>

              <!-- Tab 3: Severity Rules & Pre-Approval Policy -->
              <div class="tab-pane fade" id="tab-rules">
                <h5 class="fw-bold mb-2">Severity Classification Rules &amp; Pre-Approval Policy</h5>
                <p class="text-muted small mb-3">Define security severity levels for sensitive paths and distinguish scheduled pre-approved changes from unexpected modifications.</p>
                <div class="table-responsive">
                  <table class="table table-sm table-bordered align-middle small mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Path Pattern / Condition</th>
                        <th>Default Severity</th>
                        <th>Handling Policy</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td><code>/etc/hosts</code> &amp; auth/privilege files</td>
                        <td><span class="badge bg-danger">Critical</span></td>
                        <td>Requires admin review/approval and baseline update</td>
                      </tr>
                      <tr>
                        <td>Service configs (<code>nginx.conf</code>, <code>sshd_config</code>)</td>
                        <td><span class="badge bg-warning text-dark">High</span></td>
                        <td>Logged as a review request unless within a pre-approved window</td>
                      </tr>
                      <tr>
                        <td>Secondary configs or comments</td>
                        <td><span class="badge bg-secondary">Low</span></td>
                        <td>Recorded in log with fast-track approval</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- Tab 4: Users, Roles & Security Controls -->
              <div class="tab-pane fade" id="tab-admin-ops">
                <h5 class="fw-bold mb-2">User Management, Roles &amp; Security Controls</h5>
                <p class="text-muted small mb-3">Account and role management aligned with session enforcement, role checks, parameterized queries, and safe output handling.</p>
                <ul class="small text-secondary mb-0 lh-lg">
                  <li><strong>User Management:</strong> View roles (<code>System Operator</code> / <code>System Administrator</code>), enable or disable accounts, and remove inactive accounts.</li>
                  <li><strong>Session &amp; Route Protection:</strong> Verify active session and role on protected views and terminate session cleanly on sign out.</li>
                  <li><strong>Security Baseline:</strong> Password hashing, prepared statements, output escaping, and uploaded file validation.</li>
                </ul>
              </div>

            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         3) Audit Log & Detailed Reports
    ========================================================= -->
    <section id="sec-reports" class="app-section d-none">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div class="d-flex align-items-center gap-2">
          <svg class="brand-mark-badge" aria-hidden="true">
            <use href="#configwatch-logo"></use>
          </svg>
          <div>
            <h4 class="fw-bold mb-1">Event Audit Log &amp; Detailed Reports</h4>
            <p class="text-muted small mb-0">Track detected events, baseline differences, approval/review status, and print or save reports</p>
          </div>
        </div>
        <div class="d-flex gap-2 no-print">
          <button type="button" class="btn btn-success btn-sm" onclick="window.print()">Print / Save PDF Report</button>
          <button type="button" class="btn btn-outline-dark btn-sm" onclick="switchSection('sec-workspace')">Back to Console</button>
        </div>
      </div>

      <!-- Severity Summary Bar -->
      <div class="card surface-card p-3 mb-4">
        <div class="card-body">
          <div class="row g-3 text-center small">
            <div class="col-6 col-md-3">
              <div class="p-2 rounded bg-danger-subtle text-danger fw-bold">Critical: <span id="rep-critical">1</span></div>
            </div>
            <div class="col-6 col-md-3">
              <div class="p-2 rounded bg-warning-subtle text-warning-emphasis fw-bold">High: <span id="rep-high">1</span></div>
            </div>
            <div class="col-6 col-md-3">
              <div class="p-2 rounded bg-primary-subtle text-primary fw-bold">Medium: <span id="rep-medium">0</span></div>
            </div>
            <div class="col-6 col-md-3">
              <div class="p-2 rounded bg-secondary-subtle text-dark fw-bold">Low: <span id="rep-low">0</span></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Detailed Events Table -->
      <div class="card surface-card p-3">
        <div class="card-body">
          <h6 class="fw-bold mb-3">Detailed Event &amp; Change Log</h6>
          <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle small mb-0" id="events-table">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>File / Path</th>
                  <th>Change Type</th>
                  <th>Severity</th>
                  <th>Status / Review</th>
                  <th>Comparison Details</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td><code>/etc/hosts</code></td>
                  <td>Modification</td>
                  <td><span class="badge bg-danger">Critical</span></td>
                  <td><span class="badge bg-warning text-dark">Review Request</span></td>
                  <td>New local host mapping added; SHA-256 compared against baseline</td>
                </tr>
                <tr>
                  <td>2</td>
                  <td><code>/etc/nginx/nginx.conf</code></td>
                  <td>Modification</td>
                  <td><span class="badge bg-warning text-dark">High</span></td>
                  <td><span class="badge bg-success">Pre-Approved Change</span></td>
                  <td>Security header tuning applied within a pre-approved maintenance window</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         4) Sign In & Registration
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
              <h5 class="fw-bold text-center mb-1">Sign In</h5>
              <p class="text-muted text-center small mb-4">Access your <?= htmlspecialchars($brandName) ?> account</p>
              <div id="auth-login-msg" class="alert alert-info d-none small" role="alert"></div>
              <form onsubmit="handleAuthLogin(event)">
                <div class="mb-3">
                  <label class="form-label small">Email Address</label>
                  <input type="email" class="form-control" id="auth-email" placeholder="admin@configwatch.local" required>
                </div>
                <div class="mb-3">
                  <label class="form-label small">Password</label>
                  <input type="password" class="form-control" id="auth-pass" placeholder="••••••••" required>
                </div>
                <div class="d-grid mt-4">
                  <button type="submit" class="btn btn-primary">Sign In</button>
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
              <h5 class="fw-bold text-center mb-1">Create Account</h5>
              <p class="text-muted text-center small mb-4">Register a new account to manage hosts and watched files</p>
              <div id="auth-reg-msg" class="alert d-none small" role="alert"></div>
              <form onsubmit="handleAuthRegister(event)">
                <div class="mb-3">
                  <label class="form-label small">Full Name</label>
                  <input type="text" class="form-control" id="reg-fullname" placeholder="Full Name" required>
                </div>
                <div class="mb-3">
                  <label class="form-label small">Email Address</label>
                  <input type="email" class="form-control" id="reg-usermail" placeholder="user@configwatch.local" required>
                </div>
                <div class="row g-2">
                  <div class="col-6">
                    <label class="form-label small">Password</label>
                    <input type="password" class="form-control" id="reg-p1" minlength="6" required>
                  </div>
                  <div class="col-6">
                    <label class="form-label small">Confirm Password</label>
                    <input type="password" class="form-control" id="reg-p2" minlength="6" required>
                  </div>
                </div>
                <div class="d-grid mt-4">
                  <button type="submit" class="btn btn-success">Create Account</button>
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
      alertBox.textContent = 'Baseline saved for (' + path + ') on host (' + host + ').';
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
        'Critical': 'bg-danger',
        'High': 'bg-warning text-dark',
        'Medium': 'bg-primary',
        'Low': 'bg-secondary'
      };
      const statusBadge = approval.includes('Pre-Approved')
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

      if (approval.includes('Pre-Approved')) {
        const appEl = document.getElementById('kpi-approved');
        appEl.textContent = String(Number(appEl.textContent) + 1);
      } else {
        const revEl = document.getElementById('kpi-reviews');
        revEl.textContent = String(Number(revEl.textContent) + 1);
      }

      const repMap = {
        'Critical': 'rep-critical',
        'High': 'rep-high',
        'Medium': 'rep-medium',
        'Low': 'rep-low'
      };
      if (repMap[severity] && document.getElementById(repMap[severity])) {
        const targetRep = document.getElementById(repMap[severity]);
        targetRep.textContent = String(Number(targetRep.textContent) + 1);
      }

      const alertBox = document.getElementById('compare-alert');
      alertBox.textContent = 'Comparison completed and event (' + severity + ') logged for ' + path + '.';
      alertBox.classList.remove('d-none');
    }

    function handleAuthLogin(e) {
      e.preventDefault();
      const email = document.getElementById('auth-email').value.trim();
      const msg = document.getElementById('auth-login-msg');
      msg.textContent = 'Initial sign-in validation passed for (' + email + ').';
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
        msg.textContent = 'Password and confirmation do not match.';
        msg.classList.remove('d-none');
        return;
      }

      msg.className = 'alert alert-success small';
      msg.textContent = 'Initial registration details validated for (' + name + ').';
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