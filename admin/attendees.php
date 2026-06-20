<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';
require_admin();

$pdo = getDB();

// Handle delete (POST + CSRF only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        redirect('/kk/admin/attendees.php?error=csrf');
    }
    $stmt = $pdo->prepare('DELETE FROM attendees WHERE id = ?');
    $stmt->execute([(int)$_POST['delete_id']]);
    redirect('/kk/admin/attendees.php?deleted=1');
}

// Handle CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $rows = $pdo->query('SELECT * FROM attendees ORDER BY created_at DESC')->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="kkm_attendees_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    // UTF-8 BOM so Excel opens it correctly
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['ID','Full Name','Phone','Email','Location','Will Attend','Referral Source','Registered At']);
    foreach ($rows as $r) {
        // Tab-prefix phone so Excel/Sheets treat it as text, not a number
        fputcsv($out, [$r['id'],$r['full_name'],"\t".$r['phone_number'],$r['email'],$r['location'],strtoupper($r['will_attend']),$r['referral_source'],$r['created_at']]);
    }
    fclose($out);
    exit;
}

// Pagination
$per_page = 20;
$page_num = max(1, (int)($_GET['page'] ?? 1));
$offset   = ($page_num - 1) * $per_page;
$total    = $pdo->query('SELECT COUNT(*) FROM attendees')->fetchColumn();
$pages    = max(1, ceil($total / $per_page));

$stmt = $pdo->prepare('SELECT * FROM attendees ORDER BY created_at DESC LIMIT ? OFFSET ?');
$stmt->execute([$per_page, $offset]);
$attendees = $stmt->fetchAll();

$referral_labels = ['facebook'=>'Facebook','instagram'=>'Instagram','tiktok'=>'TikTok','whatsapp'=>'WhatsApp','friend'=>'Friend','church'=>'Church','event_flyer'=>'Event Flyer','other'=>'Other'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendees — KKM Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/kk/assets/css/style.css">
<meta name="robots" content="noindex">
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
        <a href="/kk/admin/" class="admin-nav-item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
          Dashboard
        </a>
        <a href="/kk/admin/attendees.php" class="admin-nav-item active">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          Attendees
        </a>
        <a href="/kk/admin/messages.php" class="admin-nav-item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,12 2,6"/></svg>
          Messages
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
        <h1>Attendees</h1>
        <p style="color:var(--text-muted);font-size:0.88rem;margin-top:4px"><?= number_format($total) ?> total registrations</p>
      </div>
      <div class="admin-topbar-right">
        <a href="/kk/admin/attendees.php?export=csv" class="btn btn-gold btn-sm">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          Export CSV
        </a>
      </div>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success show" style="margin-bottom:24px">Attendee deleted successfully.</div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
    <div class="alert alert-error show" style="margin-bottom:24px">Security check failed. Please try again.</div>
    <?php endif; ?>

    <div class="admin-table-wrap">
      <div class="admin-table-header">
        <div class="admin-search">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" id="adminSearch" placeholder="Search by name or email...">
        </div>
        <select id="attendFilter" class="form-control" style="width:auto;padding:8px 36px 8px 12px;font-size:0.85rem">
          <option value="">All Responses</option>
          <option value="yes">Will Attend</option>
          <option value="no">Not Attending</option>
        </select>
      </div>

      <div style="overflow-x:auto">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Full Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Location</th>
              <th>Attending</th>
              <th>Source</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($attendees)): ?>
            <tr><td colspan="9" style="text-align:center;color:var(--text-muted);padding:40px">No registrations yet.</td></tr>
            <?php else: ?>
            <?php foreach ($attendees as $a): ?>
            <tr data-name="<?= htmlspecialchars($a['full_name']) ?>" data-email="<?= htmlspecialchars($a['email']) ?>" data-attend="<?= $a['will_attend'] ?>">
              <td class="td-muted"><?= $a['id'] ?></td>
              <td><strong><?= htmlspecialchars($a['full_name']) ?></strong></td>
              <td class="td-muted"><?= htmlspecialchars($a['email']) ?></td>
              <td class="td-muted"><?= htmlspecialchars($a['phone_number']) ?></td>
              <td class="td-muted"><?= htmlspecialchars($a['location']) ?></td>
              <td><span class="badge badge-<?= $a['will_attend'] ?>"><?= strtoupper($a['will_attend']) ?></span></td>
              <td class="td-muted"><?= htmlspecialchars($referral_labels[$a['referral_source']] ?? ucfirst($a['referral_source'])) ?></td>
              <td class="td-muted"><?= date('M j, Y', strtotime($a['created_at'])) ?></td>
              <td>
                <form method="POST" action="" class="inline-delete-form" data-name="<?= htmlspecialchars($a['full_name']) ?>">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                  <input type="hidden" name="delete_id" value="<?= (int)$a['id'] ?>">
                  <button type="submit" class="btn-icon btn-icon-danger" title="Delete">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                  </button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php if ($pages > 1): ?>
      <div class="admin-table-footer">
        <span>Showing page <?= $page_num ?> of <?= $pages ?></span>
        <div class="pagination">
          <?php for ($p = 1; $p <= $pages; $p++): ?>
          <a href="?page=<?= $p ?>" class="page-btn <?= $p === $page_num ? 'active' : '' ?>"><?= $p ?></a>
          <?php endfor; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>

  </main>
</div>

<script src="/kk/assets/js/main.js"></script>
</body>
</html>
