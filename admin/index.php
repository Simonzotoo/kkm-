<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';
require_admin();

$pdo = getDB();

// Core stats
$total     = (int)$pdo->query('SELECT COUNT(*) FROM attendees')->fetchColumn();
$yes_count = (int)$pdo->query("SELECT COUNT(*) FROM attendees WHERE will_attend='yes'")->fetchColumn();
$no_count  = (int)$pdo->query("SELECT COUNT(*) FROM attendees WHERE will_attend='no'")->fetchColumn();
$messages  = (int)$pdo->query('SELECT COUNT(*) FROM contact_messages WHERE is_read=0')->fetchColumn();
$recent    = $pdo->query('SELECT * FROM attendees ORDER BY created_at DESC LIMIT 8')->fetchAll();

// Daily registrations — last 30 days
$daily_raw = $pdo->query("
    SELECT DATE(created_at) AS day, COUNT(*) AS cnt
    FROM attendees
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 29 DAY)
    GROUP BY DATE(created_at)
")->fetchAll(PDO::FETCH_KEY_PAIR);

$daily_labels = [];
$daily_values = [];
for ($i = 29; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-{$i} days"));
    $daily_labels[] = date('M j', strtotime($d));
    $daily_values[] = (int)($daily_raw[$d] ?? 0);
}

// Referral sources
$referral_data = $pdo->query(
    "SELECT referral_source, COUNT(*) AS cnt FROM attendees GROUP BY referral_source ORDER BY cnt DESC"
)->fetchAll();

$referral_map = ['facebook'=>'Facebook','instagram'=>'Instagram','tiktok'=>'TikTok',
                 'whatsapp'=>'WhatsApp','friend'=>'Friend','church'=>'Church',
                 'event_flyer'=>'Event Flyer','other'=>'Other'];

// Top locations
$locations = $pdo->query(
    "SELECT location, COUNT(*) AS cnt FROM attendees GROUP BY location ORDER BY cnt DESC LIMIT 6"
)->fetchAll();

// Registrations this week vs last week
$this_week = (int)$pdo->query("SELECT COUNT(*) FROM attendees WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();
$last_week = (int)$pdo->query("SELECT COUNT(*) FROM attendees WHERE created_at >= DATE_SUB(NOW(), INTERVAL 14 DAY) AND created_at < DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();
$week_change = $last_week > 0 ? round((($this_week - $last_week) / $last_week) * 100) : ($this_week > 0 ? 100 : 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — KKM</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/kk/assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<meta name="robots" content="noindex">
<style>
.analytics-row { display:grid; gap:24px; margin-bottom:24px; }
.analytics-row--wide { grid-template-columns: 2fr 1fr; }
.analytics-row--half { grid-template-columns: 1fr 1fr; }
.chart-card { background:var(--admin-card,#1e1e2e); border-radius:var(--radius-lg,12px); padding:24px; border:1px solid rgba(255,255,255,0.06); }
.chart-card-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
.chart-card-title { font-size:0.88rem; font-weight:600; color:rgba(255,255,255,0.85); }
.chart-card-sub { font-size:0.72rem; color:var(--text-muted); margin-top:2px; }
.chart-badge { font-size:0.72rem; padding:3px 10px; border-radius:20px; font-weight:600; }
.chart-badge.up { background:rgba(72,199,120,0.15); color:#48C778; }
.chart-badge.down { background:rgba(224,82,82,0.15); color:#e05252; }
.chart-badge.flat { background:rgba(255,255,255,0.08); color:var(--text-muted); }
.donut-center { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; pointer-events:none; }
.donut-wrap { position:relative; max-width:180px; margin:0 auto; }
.donut-legend { display:flex; flex-direction:column; gap:10px; margin-top:20px; }
.donut-legend-item { display:flex; align-items:center; gap:10px; font-size:0.82rem; }
.donut-legend-dot { width:10px; height:10px; border-radius:50%; flex-shrink:0; }
.location-list { display:flex; flex-direction:column; gap:10px; }
.location-row { display:flex; justify-content:space-between; align-items:center; gap:12px; }
.location-bar-wrap { flex:1; height:5px; background:rgba(255,255,255,0.06); border-radius:4px; overflow:hidden; }
.location-bar { height:100%; border-radius:4px; background:linear-gradient(90deg,#5BC4C9,#3AADAD); }
.location-label { font-size:0.82rem; color:rgba(255,255,255,0.75); min-width:80px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.location-count { font-size:0.78rem; color:var(--text-muted); white-space:nowrap; }
@media(max-width:900px) {
  .analytics-row--wide, .analytics-row--half { grid-template-columns:1fr; }
}
</style>
</head>
<body class="admin-body">

<div class="admin-layout">

  <!-- Sidebar -->
  <aside class="admin-sidebar">
    <div class="admin-sidebar-header">
      <div style="display:flex;align-items:center;gap:12px">
        <img src="/kk/assets/images/kkm-logo.png" alt="KKM" style="width:40px;height:40px;object-fit:contain;flex-shrink:0">
        <div>
          <div style="font-weight:700;font-size:0.9rem">KKM Admin</div>
          <div style="font-size:0.72rem;color:var(--text-muted)">Ministry Portal</div>
        </div>
      </div>
    </div>
    <nav class="admin-nav">
      <div class="admin-nav-group">
        <span class="admin-nav-label">Main</span>
        <a href="/kk/admin/" class="admin-nav-item active">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
          Dashboard
        </a>
        <a href="/kk/admin/attendees.php" class="admin-nav-item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          Attendees
        </a>
        <a href="/kk/admin/messages.php" class="admin-nav-item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,12 2,6"/></svg>
          Messages<?php if($messages > 0): ?> <span style="background:var(--coral);color:#fff;font-size:0.65rem;padding:2px 7px;border-radius:20px;margin-left:6px"><?= $messages ?></span><?php endif; ?>
        </a>
      </div>
      <div class="admin-nav-group">
        <span class="admin-nav-label">Website</span>
        <a href="/kk/" target="_blank" class="admin-nav-item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          View Website
        </a>
      </div>
      <div class="admin-nav-group" style="margin-top:auto;padding-top:24px">
        <a href="/kk/admin/logout.php" class="admin-nav-item" style="color:#e05252">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          Sign Out
        </a>
      </div>
    </nav>
  </aside>

  <!-- Main -->
  <main class="admin-main">
    <div class="admin-topbar">
      <div>
        <h1>Dashboard</h1>
        <p style="color:var(--text-muted);font-size:0.88rem;margin-top:4px">Welcome back, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></p>
      </div>
      <div class="admin-topbar-right">
        <span style="font-size:0.82rem;color:var(--text-muted)"><?= date('D, M j Y') ?></span>
        <a href="/kk/admin/logout.php" class="btn btn-ghost btn-sm">Sign Out</a>
      </div>
    </div>

    <!-- Stat cards -->
    <div class="stat-cards">
      <div class="stat-card">
        <div class="stat-card-icon" style="background:rgba(201,168,76,0.1)">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="stat-card-value text-gold" data-counter data-target="<?= $total ?>"><?= number_format($total) ?></div>
        <div class="stat-card-label">Total Registrations</div>
        <?php if ($this_week > 0): ?>
        <div style="margin-top:8px;font-size:0.72rem;color:var(--text-muted)"><?= $this_week ?> this week</div>
        <?php endif; ?>
      </div>
      <div class="stat-card">
        <div class="stat-card-icon" style="background:rgba(72,199,120,0.1)">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#48C778" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <div class="stat-card-value" style="color:#48C778" data-counter data-target="<?= $yes_count ?>"><?= number_format($yes_count) ?></div>
        <div class="stat-card-label">Will Attend</div>
        <?php if ($total > 0): ?>
        <div style="margin-top:8px;font-size:0.72rem;color:var(--text-muted)"><?= round(($yes_count/$total)*100) ?>% of registrants</div>
        <?php endif; ?>
      </div>
      <div class="stat-card">
        <div class="stat-card-icon" style="background:rgba(224,82,82,0.1)">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#e05252" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </div>
        <div class="stat-card-value" style="color:#e05252" data-counter data-target="<?= $no_count ?>"><?= number_format($no_count) ?></div>
        <div class="stat-card-label">Online Only</div>
        <?php if ($total > 0): ?>
        <div style="margin-top:8px;font-size:0.72rem;color:var(--text-muted)"><?= round(($no_count/$total)*100) ?>% of registrants</div>
        <?php endif; ?>
      </div>
      <div class="stat-card">
        <div class="stat-card-icon" style="background:rgba(91,196,201,0.1)">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#5BC4C9" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,12 2,6"/></svg>
        </div>
        <div class="stat-card-value text-gold" data-counter data-target="<?= $messages ?>"><?= number_format($messages) ?></div>
        <div class="stat-card-label">Unread Messages</div>
        <?php if ($messages > 0): ?>
        <div style="margin-top:8px"><a href="/kk/admin/messages.php" style="font-size:0.72rem;color:#5BC4C9">View inbox</a></div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Row 1: Trend line + Doughnut -->
    <div class="analytics-row analytics-row--wide">

      <div class="chart-card">
        <div class="chart-card-header">
          <div>
            <div class="chart-card-title">Registrations Over Time</div>
            <div class="chart-card-sub">Daily sign-ups — last 30 days</div>
          </div>
          <?php
            $badge_class = $week_change > 0 ? 'up' : ($week_change < 0 ? 'down' : 'flat');
            $badge_label = $week_change > 0 ? "+{$week_change}% this week" : ($week_change < 0 ? "{$week_change}% this week" : "Same as last week");
          ?>
          <span class="chart-badge <?= $badge_class ?>"><?= $badge_label ?></span>
        </div>
        <canvas id="trendChart" height="90"></canvas>
      </div>

      <div class="chart-card">
        <div class="chart-card-header">
          <div>
            <div class="chart-card-title">Attendance Split</div>
            <div class="chart-card-sub">In-person vs online</div>
          </div>
        </div>
        <div class="donut-wrap">
          <canvas id="donutChart"></canvas>
          <div class="donut-center">
            <div style="font-size:1.6rem;font-weight:700;color:rgba(255,255,255,0.9)"><?= $total ?></div>
            <div style="font-size:0.68rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px">Total</div>
          </div>
        </div>
        <div class="donut-legend">
          <div class="donut-legend-item">
            <div class="donut-legend-dot" style="background:#48C778"></div>
            <span style="flex:1;color:rgba(255,255,255,0.7)">Will Attend</span>
            <strong style="color:rgba(255,255,255,0.85)"><?= $yes_count ?></strong>
          </div>
          <div class="donut-legend-item">
            <div class="donut-legend-dot" style="background:#e05252"></div>
            <span style="flex:1;color:rgba(255,255,255,0.7)">Online Only</span>
            <strong style="color:rgba(255,255,255,0.85)"><?= $no_count ?></strong>
          </div>
        </div>
      </div>

    </div>

    <!-- Row 2: Referral bar chart + Locations & Quick actions -->
    <div class="analytics-row analytics-row--half">

      <div class="chart-card">
        <div class="chart-card-header">
          <div>
            <div class="chart-card-title">Referral Sources</div>
            <div class="chart-card-sub">How people found JTTR 2026</div>
          </div>
        </div>
        <canvas id="referralChart" height="160"></canvas>
      </div>

      <div style="display:flex;flex-direction:column;gap:24px">

        <!-- Top Locations -->
        <div class="chart-card" style="flex:1">
          <div class="chart-card-header" style="margin-bottom:16px">
            <div>
              <div class="chart-card-title">Top Locations</div>
              <div class="chart-card-sub">Where attendees are coming from</div>
            </div>
          </div>
          <?php if (empty($locations)): ?>
          <p style="color:var(--text-muted);font-size:0.85rem;text-align:center;padding:12px 0">No data yet</p>
          <?php else: ?>
          <div class="location-list">
            <?php
            $max_loc = $locations[0]['cnt'] ?? 1;
            foreach ($locations as $loc):
              $pct = round(($loc['cnt'] / $max_loc) * 100);
            ?>
            <div class="location-row">
              <div class="location-label" title="<?= htmlspecialchars($loc['location']) ?>"><?= htmlspecialchars($loc['location']) ?></div>
              <div class="location-bar-wrap">
                <div class="location-bar" style="width:<?= $pct ?>%"></div>
              </div>
              <div class="location-count"><?= $loc['cnt'] ?></div>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="chart-card">
          <div class="chart-card-title" style="margin-bottom:14px">Quick Actions</div>
          <div style="display:flex;flex-direction:column;gap:10px">
            <a href="/kk/admin/attendees.php" class="btn btn-gold" style="text-align:center">View All Attendees</a>
            <a href="/kk/admin/attendees.php?export=csv" class="btn btn-ghost" style="text-align:center">Export to CSV</a>
            <a href="/kk/register.php" target="_blank" class="btn btn-ghost" style="text-align:center">Registration Page</a>
          </div>
        </div>

      </div>

    </div>

    <!-- Recent Registrations -->
    <div class="admin-table-wrap">
      <div class="admin-table-header">
        <h4>Recent Registrations</h4>
        <a href="/kk/admin/attendees.php" class="btn btn-ghost btn-sm">View All</a>
      </div>
      <div style="overflow-x:auto">
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Location</th>
              <th>Attending</th>
              <th>Registered</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($recent)): ?>
            <tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:32px">No registrations yet.</td></tr>
            <?php else: ?>
            <?php foreach ($recent as $a): ?>
            <tr>
              <td><strong><?= htmlspecialchars($a['full_name']) ?></strong></td>
              <td class="td-muted"><?= htmlspecialchars($a['email']) ?></td>
              <td class="td-muted"><?= htmlspecialchars($a['phone_number']) ?></td>
              <td class="td-muted"><?= htmlspecialchars($a['location']) ?></td>
              <td><span class="badge badge-<?= $a['will_attend'] ?>"><?= strtoupper($a['will_attend']) ?></span></td>
              <td class="td-muted"><?= date('M j, Y', strtotime($a['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </main>
</div>

<script src="/kk/assets/js/main.js"></script>
<script>
Chart.defaults.color = 'rgba(255,255,255,0.45)';
Chart.defaults.borderColor = 'rgba(255,255,255,0.06)';
Chart.defaults.font.family = 'Inter, sans-serif';
Chart.defaults.font.size = 11;

// ── Trend line chart ──
new Chart(document.getElementById('trendChart'), {
  type: 'line',
  data: {
    labels: <?= json_encode($daily_labels) ?>,
    datasets: [{
      label: 'Registrations',
      data: <?= json_encode($daily_values) ?>,
      borderColor: '#5BC4C9',
      backgroundColor: 'rgba(91,196,201,0.08)',
      borderWidth: 2,
      pointBackgroundColor: '#5BC4C9',
      pointRadius: 3,
      pointHoverRadius: 5,
      fill: true,
      tension: 0.4,
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false }, tooltip: {
      backgroundColor: 'rgba(15,15,30,0.95)',
      titleColor: 'rgba(255,255,255,0.85)',
      bodyColor: '#5BC4C9',
      padding: 10,
      callbacks: { label: ctx => ' ' + ctx.parsed.y + ' registration' + (ctx.parsed.y !== 1 ? 's' : '') }
    }},
    scales: {
      x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { maxTicksLimit: 8 } },
      y: { grid: { color: 'rgba(255,255,255,0.04)' }, beginAtZero: true, ticks: { stepSize: 1 } }
    }
  }
});

// ── Attendance doughnut ──
new Chart(document.getElementById('donutChart'), {
  type: 'doughnut',
  data: {
    labels: ['Will Attend', 'Online Only'],
    datasets: [{
      data: [<?= $yes_count ?>, <?= $no_count ?>],
      backgroundColor: ['#48C778', '#e05252'],
      borderColor: 'transparent',
      borderWidth: 0,
      hoverOffset: 6,
    }]
  },
  options: {
    cutout: '72%',
    responsive: true,
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: 'rgba(15,15,30,0.95)',
        padding: 10,
        callbacks: {
          label: ctx => ' ' + ctx.label + ': ' + ctx.parsed + ' (' +
            (<?= $total ?> > 0 ? Math.round((ctx.parsed / <?= $total ?>) * 100) : 0) + '%)'
        }
      }
    }
  }
});

// ── Referral horizontal bar chart ──
<?php
$ref_labels = array_map(fn($r) => $referral_map[$r['referral_source']] ?? ucfirst($r['referral_source']), $referral_data);
$ref_values = array_map(fn($r) => (int)$r['cnt'], $referral_data);
$ref_colors = ['#5BC4C9','#C9A84C','#E85C4B','#48C778','#9B7FD4','#F4C935','#3AADAD','#e05252'];
?>
new Chart(document.getElementById('referralChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($ref_labels) ?>,
    datasets: [{
      label: 'Registrations',
      data: <?= json_encode($ref_values) ?>,
      backgroundColor: <?= json_encode(array_slice($ref_colors, 0, count($ref_labels))) ?>,
      borderRadius: 6,
      borderWidth: 0,
    }]
  },
  options: {
    indexAxis: 'y',
    responsive: true,
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: 'rgba(15,15,30,0.95)',
        padding: 10,
        callbacks: { label: ctx => ' ' + ctx.parsed.x + ' registrations' }
      }
    },
    scales: {
      x: { grid: { color: 'rgba(255,255,255,0.04)' }, beginAtZero: true, ticks: { stepSize: 1 } },
      y: { grid: { display: false } }
    }
  }
});
</script>
</body>
</html>
