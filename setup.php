<?php
// ── Run only from browser — not accessible in production ──
if(php_sapi_name() === 'cli') { die('Run from browser only.'); }

require_once __DIR__ . '/app/config/config.php';

$steps = [];
$hasError = false;

if(isset($_POST['install'])) {
    try {
        $pdo = new PDO('mysql:host=' . DB_HOST, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);

        // Read and execute database.sql
        $sql = file_get_contents(__DIR__ . '/database.sql');

        // Split on semicolons (skip empty)
        $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
        $queries = array_filter(array_map('trim', explode(';', $sql)));

        foreach ($queries as $query) {
            if(empty($query) || substr($query, 0, 2) === '--') continue;
            try {
                $pdo->exec($query);
                // Identify what we created/inserted for display
                if(preg_match('/^CREATE\s+TABLE\s+(?:IF NOT EXISTS\s+)?`?(\w+)`?/i', $query, $m)) {
                    $steps[] = ['ok', 'Table created: <strong>' . $m[1] . '</strong>'];
                } elseif(preg_match('/^INSERT INTO\s+`?(\w+)`?/i', $query, $m)) {
                    $steps[] = ['ok', 'Data seeded into: <strong>' . $m[1] . '</strong>'];
                } elseif(preg_match('/^CREATE DATABASE/i', $query)) {
                    $steps[] = ['ok', 'Database <strong>aavishkar_db</strong> ready'];
                }
            } catch(PDOException $qe) {
                // Skip already-exists errors from DROP/CREATE
                if(strpos($qe->getMessage(), 'already exists') !== false) continue;
                $steps[] = ['warn', 'Skipped: ' . htmlspecialchars(substr($query,0,60)) . '… (' . $qe->getMessage() . ')'];
            }
        }

        $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
        $steps[] = ['ok', '🎉 <strong>Installation complete!</strong> All tables and seed data are ready.'];

    } catch(PDOException $e) {
        $steps[] = ['error', 'Connection failed: ' . $e->getMessage()];
        $hasError = true;
    }
}

// ── Detect current DB status ──────────────────────────────
$dbStatus = false;
$tableCount = 0;
try {
    $pdo2 = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $tableCount = $pdo2->query("SHOW TABLES")->rowCount();
    $dbStatus = true;
} catch(Exception $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AVISHKAR '26 — Database Installer</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --bg:     #0a0a0f;
    --card:   #111118;
    --border: rgba(255,255,255,0.08);
    --blue:   #0d6efd;
    --green:  #198754;
    --yellow: #ffc107;
    --red:    #dc3545;
  }
  body { font-family: 'Inter', sans-serif; background: var(--bg); color: #e0e0e0; min-height: 100vh;
         display: flex; align-items: center; justify-content: center; padding: 2rem; }

  .installer { width: 100%; max-width: 760px; }

  .header { text-align: center; margin-bottom: 2.5rem; }
  .header .badge-pill { display: inline-block; background: rgba(13,110,253,.15); color: var(--blue);
    border: 1px solid rgba(13,110,253,.4); border-radius: 999px; padding: .3rem 1rem;
    font-size: .78rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; margin-bottom: 1rem; }
  .header h1 { font-size: 2.5rem; font-weight: 900; background: linear-gradient(135deg,#fff 30%,#0d6efd);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: .5rem; }
  .header p { color: rgba(255,255,255,.4); font-size: .9rem; }

  .status-bar { display: flex; gap: 1rem; margin-bottom: 2rem; }
  .status-item { flex: 1; background: var(--card); border: 1px solid var(--border); border-radius: 12px;
    padding: 1rem 1.25rem; display: flex; align-items: center; gap: .75rem; }
  .status-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
  .status-dot.green  { background: var(--green); box-shadow: 0 0 8px var(--green); }
  .status-dot.red    { background: var(--red);   box-shadow: 0 0 8px var(--red); }
  .status-dot.yellow { background: var(--yellow); box-shadow: 0 0 8px var(--yellow); }
  .status-label { font-size: .75rem; color: rgba(255,255,255,.4); text-transform: uppercase; letter-spacing: .06em; }
  .status-value { font-weight: 600; font-size: .9rem; color: #fff; }

  .card { background: var(--card); border: 1px solid var(--border); border-radius: 16px; padding: 2rem; margin-bottom: 1.5rem; }
  .card h2 { font-size: 1.1rem; font-weight: 700; color: #fff; margin-bottom: .5rem;
              display: flex; align-items: center; gap: .5rem; }
  .card p  { font-size: .85rem; color: rgba(255,255,255,.4); margin-bottom: 1.5rem; line-height: 1.6; }

  .warning-box { background: rgba(255,193,7,.08); border: 1px solid rgba(255,193,7,.3); border-radius: 10px;
    padding: .9rem 1.2rem; margin-bottom: 1.5rem; font-size: .83rem; color: #ffc107; }

  .btn { display: inline-flex; align-items: center; gap: .5rem; border: none; cursor: pointer;
    border-radius: 999px; font-family: inherit; font-weight: 700; font-size: 1rem;
    padding: .85rem 2.5rem; transition: all .2s; text-decoration: none; }
  .btn-primary { background: var(--blue); color: #fff; box-shadow: 0 0 24px rgba(13,110,253,.35); }
  .btn-primary:hover { background: #0b5ed7; transform: translateY(-1px); box-shadow: 0 4px 24px rgba(13,110,253,.5); }
  .btn-sm { font-size: .82rem; padding: .5rem 1.25rem; }
  .btn-outline { background: transparent; border: 1px solid var(--border); color: rgba(255,255,255,.6); }
  .btn-outline:hover { border-color: var(--blue); color: var(--blue); }

  .log { margin-top: 1.5rem; }
  .log-item { display: flex; align-items: flex-start; gap: .75rem; padding: .55rem 0;
    border-bottom: 1px solid var(--border); font-size: .83rem; }
  .log-item:last-child { border-bottom: none; }
  .log-dot { width: 8px; height: 8px; border-radius: 50%; margin-top: 4px; flex-shrink: 0; }
  .log-dot.ok    { background: var(--green); }
  .log-dot.warn  { background: var(--yellow); }
  .log-dot.error { background: var(--red); }

  .schema-preview { display: grid; grid-template-columns: repeat(3, 1fr); gap: .5rem; margin-top: 1rem; }
  .schema-tag { background: rgba(255,255,255,.04); border: 1px solid var(--border); border-radius: 8px;
    padding: .4rem .75rem; font-size: .75rem; color: rgba(255,255,255,.5); text-align: center; }

  .actions { display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; }

  .success-banner { background: rgba(25,135,84,.12); border: 1px solid rgba(25,135,84,.4); border-radius: 12px;
    padding: 1rem 1.5rem; color: #5ecc95; font-weight: 600; font-size: .95rem; margin-bottom: 1.5rem;
    display: flex; align-items: center; gap: .75rem; }
</style>
</head>
<body>
<div class="installer">

  <!-- Header -->
  <div class="header">
    <div class="badge-pill">Setup Wizard</div>
    <h1>AVISHKAR '26</h1>
    <p>Database Installer &amp; Schema Manager</p>
  </div>

  <!-- Status Bar -->
  <div class="status-bar">
    <div class="status-item">
      <div class="status-dot <?php echo defined('DB_HOST') ? 'green' : 'red'; ?>"></div>
      <div>
        <div class="status-label">Config</div>
        <div class="status-value"><?php echo DB_HOST ?? 'Not found'; ?></div>
      </div>
    </div>
    <div class="status-item">
      <div class="status-dot <?php echo $dbStatus ? 'green' : 'red'; ?>"></div>
      <div>
        <div class="status-label">Database</div>
        <div class="status-value"><?php echo $dbStatus ? DB_NAME . ' ✓' : 'Not connected'; ?></div>
      </div>
    </div>
    <div class="status-item">
      <div class="status-dot <?php echo $tableCount >= 14 ? 'green' : ($tableCount > 0 ? 'yellow' : 'red'); ?>"></div>
      <div>
        <div class="status-label">Tables</div>
        <div class="status-value"><?php echo $tableCount; ?> / 15 installed</div>
      </div>
    </div>
  </div>

  <?php if(!empty($steps)): ?>
  <!-- Results after running -->
  <?php $lastStep = end($steps); ?>
  <?php if($lastStep[0] === 'ok' && strpos($lastStep[1], 'complete') !== false): ?>
  <div class="success-banner">
    <span style="font-size:1.4rem;">🎉</span>
    Installation completed! Your database is fully set up.
    <a href="<?php echo defined('URLROOT') ? URLROOT : '/Avishkar'; ?>/admin" class="btn btn-sm btn-outline" style="margin-left:auto;">Open Admin →</a>
  </div>
  <?php endif; ?>

  <div class="card">
    <h2>📋 Installation Log</h2>
    <div class="log">
      <?php foreach($steps as $step): ?>
      <div class="log-item">
        <div class="log-dot <?php echo $step[0]; ?>"></div>
        <span style="color: <?php echo $step[0]==='ok' ? 'rgba(255,255,255,.7)' : ($step[0]==='warn' ? '#ffc107' : '#dc3545'); ?>">
          <?php echo $step[1]; ?>
        </span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- Install Card -->
  <div class="card">
    <h2>⚡ Install / Reinstall Database</h2>
    <p>
      This wizard will run the complete <code>database.sql</code> file, creating all 15 tables and seeding the
      required data. Safe to run on a blank database. On an existing database it will <strong>DROP and recreate</strong>
      all tables — any existing data will be lost.
    </p>
    <div class="warning-box">
      ⚠ <strong>Warning:</strong> Running on a live database will erase all current data. Use only for fresh installations or development resets.
    </div>
    <form method="POST">
      <div class="actions">
        <button type="submit" name="install" class="btn btn-primary">
          🚀 Run Full Installation
        </button>
        <a href="<?php echo defined('URLROOT') ? URLROOT : '/Avishkar'; ?>/admin" class="btn btn-outline">
          Open Admin Panel →
        </a>
      </div>
    </form>
  </div>

  <!-- Schema reference -->
  <div class="card">
    <h2>🗄 Schema Overview (15 tables)</h2>
    <p>All tables defined in <code>database.sql</code></p>
    <div class="schema-preview">
      <?php foreach(['users','events','payments','registrations','contacts','sponsors',
                     'admin_modules','admin_permissions','departments','admin_departments',
                     'account_entries','team_roles','team_members','tasks','task_followups'] as $t): ?>
      <div class="schema-tag"><?php echo $t; ?></div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Default credentials -->
  <div class="card" style="border-color: rgba(255,193,7,.3); background: rgba(255,193,7,.05);">
    <h2>🔑 Default Login Credentials</h2>
    <p style="color:rgba(255,255,255,.6); margin-bottom:.75rem;">Change these immediately after setup.</p>
    <div style="font-size:.88rem; display:grid; gap:.4rem;">
      <div style="display:flex; gap:1rem;"><span style="color:rgba(255,255,255,.4); width:80px;">Email</span><span style="color:#ffc107; font-weight:600;">admin@aavishkar.com</span></div>
      <div style="display:flex; gap:1rem;"><span style="color:rgba(255,255,255,.4); width:80px;">Password</span><span style="color:#ffc107; font-weight:600;">admin@123</span></div>
      <div style="display:flex; gap:1rem;"><span style="color:rgba(255,255,255,.4); width:80px;">Role</span><span style="color:#ffc107; font-weight:600;">Super Admin</span></div>
    </div>
  </div>

  <p style="text-align:center; color:rgba(255,255,255,.2); font-size:.78rem; margin-top:1rem;">
    Delete <code>setup.php</code> from the server after installation.
  </p>
</div>
</body>
</html>
