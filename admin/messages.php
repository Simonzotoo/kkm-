<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';
require_admin();

$pdo = getDB();

// Delete message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        redirect('/kk/admin/messages.php?error=csrf');
    }
    $pdo->prepare('DELETE FROM contact_messages WHERE id = ?')->execute([(int)$_POST['delete_id']]);
    redirect('/kk/admin/messages.php?deleted=1');
}

// Mark single message as read (GET is safe here — no destructive change)
if (isset($_GET['read']) && is_numeric($_GET['read'])) {
    $pdo->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = ?')->execute([(int)$_GET['read']]);
}

// Mark all as read
if (isset($_GET['read_all'])) {
    $pdo->exec('UPDATE contact_messages SET is_read = 1');
    redirect('/kk/admin/messages.php');
}

// Open a message (mark read + show)
$open = null;
if (isset($_GET['view']) && is_numeric($_GET['view'])) {
    $stmt = $pdo->prepare('SELECT * FROM contact_messages WHERE id = ?');
    $stmt->execute([(int)$_GET['view']]);
    $open = $stmt->fetch();
    if ($open && !$open['is_read']) {
        $pdo->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = ?')->execute([$open['id']]);
        $open['is_read'] = 1;
    }
}

// Pagination
$per_page = 20;
$page_num = max(1, (int)($_GET['page'] ?? 1));
$offset   = ($page_num - 1) * $per_page;
$total    = $pdo->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();
$unread   = $pdo->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();
$pages    = max(1, ceil($total / $per_page));

$stmt = $pdo->prepare('SELECT * FROM contact_messages ORDER BY is_read ASC, created_at DESC LIMIT ? OFFSET ?');
$stmt->execute([$per_page, $offset]);
$messages = $stmt->fetchAll();

$subject_labels = [
    'sponsorship' => 'Sponsorship / Partnership',
    'registration' => 'Event Registration',
    'media'        => 'Media & Press',
    'outreach'     => 'Outreach Partnership',
    'general'      => 'General Enquiry',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Messages — KKM Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/kk/assets/css/style.css">
<meta name="robots" content="noindex">
<style>
.msg-row { cursor: pointer; transition: background 0.15s; }
.msg-row:hover { background: rgba(255,255,255,0.04); }
.msg-row.unread td { font-weight: 600; }
.msg-row.unread td.td-muted { color: rgba(255,255,255,0.7); }
.unread-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--coral, #E85C4B); display: inline-block; margin-right: 6px; flex-shrink: 0; }
.msg-preview { max-width: 280px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 0.82rem; color: var(--text-muted); }
.msg-panel { background: var(--admin-card, #1e1e2e); border-radius: var(--radius-lg, 12px); padding: 32px; margin-bottom: 28px; border: 1px solid rgba(255,255,255,0.07); }
.msg-panel-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; margin-bottom: 24px; flex-wrap: wrap; }
.msg-meta { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 24px; padding: 18px; background: rgba(255,255,255,0.04); border-radius: 8px; }
.msg-meta-item label { font-size: 0.68rem; text-transform: uppercase; letter-spacing: 1.4px; color: var(--text-muted); display: block; margin-bottom: 3px; }
.msg-meta-item span, .msg-meta-item a { font-size: 0.88rem; font-weight: 500; color: rgba(255,255,255,0.85); }
.msg-meta-item a { color: var(--gold); }
.msg-body { line-height: 1.8; color: rgba(255,255,255,0.8); white-space: pre-wrap; font-size: 0.93rem; border-top: 1px solid rgba(255,255,255,0.07); padding-top: 20px; }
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
        <a href="/kk/admin/" class="admin-nav-item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
          Dashboard
        </a>
        <a href="/kk/admin/attendees.php" class="admin-nav-item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          Attendees
        </a>
        <a href="/kk/admin/messages.php" class="admin-nav-item active">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,12 2,6"/></svg>
          Messages<?php if ($unread > 0): ?> <span style="background:var(--coral,#E85C4B);color:#fff;font-size:0.65rem;padding:2px 7px;border-radius:20px;margin-left:6px"><?= $unread ?></span><?php endif; ?>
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
        <h1>Messages</h1>
        <p style="color:var(--text-muted);font-size:0.88rem;margin-top:4px">
          <?= number_format($total) ?> total
          <?php if ($unread > 0): ?>
            &mdash; <span style="color:var(--coral,#E85C4B)"><?= $unread ?> unread</span>
          <?php endif; ?>
        </p>
      </div>
      <div class="admin-topbar-right">
        <?php if ($unread > 0): ?>
        <a href="?read_all=1" class="btn btn-ghost btn-sm">Mark All Read</a>
        <?php endif; ?>
        <span style="font-size:0.82rem;color:var(--text-muted)"><?= date('D, M j Y') ?></span>
      </div>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success show" style="margin-bottom:24px">Message deleted.</div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
    <div class="alert alert-error show" style="margin-bottom:24px">Security check failed. Please try again.</div>
    <?php endif; ?>

    <!-- Open message panel -->
    <?php if ($open): ?>
    <div class="msg-panel">
      <div class="msg-panel-header">
        <div>
          <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:1.5px;color:var(--text-muted);margin-bottom:6px">
            <?= date('D, M j Y \a\t g:ia', strtotime($open['created_at'])) ?>
          </div>
          <h3 style="margin:0;color:rgba(255,255,255,0.9)">
            <?= htmlspecialchars($subject_labels[$open['subject']] ?? ucfirst($open['subject'])) ?>
          </h3>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
          <a href="mailto:<?= htmlspecialchars($open['email']) ?>?subject=Re: <?= urlencode($subject_labels[$open['subject']] ?? $open['subject']) ?>"
             class="btn btn-gold btn-sm">Reply by Email</a>
          <a href="/kk/admin/messages.php" class="btn btn-ghost btn-sm">Close</a>
        </div>
      </div>

      <div class="msg-meta">
        <div class="msg-meta-item">
          <label>From</label>
          <span><?= htmlspecialchars($open['full_name']) ?></span>
        </div>
        <div class="msg-meta-item">
          <label>Email</label>
          <a href="mailto:<?= htmlspecialchars($open['email']) ?>"><?= htmlspecialchars($open['email']) ?></a>
        </div>
        <?php if ($open['phone']): ?>
        <div class="msg-meta-item">
          <label>Phone</label>
          <a href="tel:<?= htmlspecialchars($open['phone']) ?>"><?= htmlspecialchars($open['phone']) ?></a>
        </div>
        <?php endif; ?>
        <div class="msg-meta-item">
          <label>Received</label>
          <span><?= date('M j, Y g:ia', strtotime($open['created_at'])) ?></span>
        </div>
      </div>

      <div class="msg-body"><?= htmlspecialchars($open['message']) ?></div>

      <div style="margin-top:20px;display:flex;justify-content:flex-end">
        <form method="POST" action="" class="inline-delete-form" data-name="message from <?= htmlspecialchars($open['full_name']) ?>">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="delete_id" value="<?= (int)$open['id'] ?>">
          <button type="submit" class="btn btn-ghost btn-sm" style="color:#e05252">Delete Message</button>
        </form>
      </div>
    </div>
    <?php endif; ?>

    <!-- Messages table -->
    <div class="admin-table-wrap">
      <div class="admin-table-header">
        <h4>All Messages</h4>
      </div>
      <div style="overflow-x:auto">
        <table>
          <thead>
            <tr>
              <th style="width:24px"></th>
              <th>From</th>
              <th>Subject</th>
              <th>Preview</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($messages)): ?>
            <tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:40px">No messages yet.</td></tr>
            <?php else: ?>
            <?php foreach ($messages as $m): ?>
            <tr class="msg-row <?= $m['is_read'] ? '' : 'unread' ?>" onclick="window.location='/kk/admin/messages.php?view=<?= $m['id'] ?>'">
              <td><?php if (!$m['is_read']): ?><span class="unread-dot"></span><?php endif; ?></td>
              <td>
                <strong><?= htmlspecialchars($m['full_name']) ?></strong>
                <div style="font-size:0.78rem;color:var(--text-muted)"><?= htmlspecialchars($m['email']) ?></div>
              </td>
              <td><?= htmlspecialchars($subject_labels[$m['subject']] ?? ucfirst($m['subject'])) ?></td>
              <td><div class="msg-preview"><?= htmlspecialchars($m['message']) ?></div></td>
              <td class="td-muted"><?= date('M j, Y', strtotime($m['created_at'])) ?></td>
              <td onclick="event.stopPropagation()">
                <form method="POST" action="" class="inline-delete-form" data-name="message from <?= htmlspecialchars($m['full_name']) ?>">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                  <input type="hidden" name="delete_id" value="<?= (int)$m['id'] ?>">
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
        <span>Page <?= $page_num ?> of <?= $pages ?></span>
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
