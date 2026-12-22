<?php
require_once '../config.php';
requireRole('admin');

// Handle actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id     = (int)$_GET['id'];
    $action = trim($_GET['action']);
    
    if ($action === 'approve') {
        $conn->query("UPDATE garages SET is_approved = 1 WHERE id = $id");
    } elseif ($action === 'disapprove') {
        $conn->query("UPDATE garages SET is_approved = 2 WHERE id = $id");
    } elseif ($action === 'revoke') {
        $conn->query("UPDATE garages SET is_approved = 2 WHERE id = $id"); // Revoking approval
    }
    redirect('/roadside_ally_php/admin/garages.php');
}

$garages     = $conn->query("SELECT * FROM garages ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$approved    = array_filter($garages, function($g) { return $g['is_approved'] == 1; });
$disapproved = array_filter($garages, function($g) { return $g['is_approved'] == 2; });
$pending     = array_filter($garages, function($g) { return $g['is_approved'] == 0 || $g['is_approved'] === null; });
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Garages – RoadRescue</title>
  <link rel="stylesheet" href="/roadside_ally_php/assets/css/style.css">
  <style>
    .management-container {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
      margin-top: 1.5rem;
    }
    .division-card {
      background: var(--card-bg);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 1.5rem;
      box-shadow: 0 4px 6px -1px rgba(44, 104, 123, 0.05);
    }
    .division-header {
      padding-bottom: 1rem;
      border-bottom: 1px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.25rem;
    }
    .division-header h3 {
      font-size: 1.25rem;
      font-weight: 800;
      color: var(--secondary);
    }
    .counter-badge {
      font-size: 0.75rem;
      font-weight: 700;
      padding: 0.35rem 0.75rem;
      border-radius: 999px;
    }
    .table-responsive {
      width: 100%;
      overflow-x: auto;
    }
    .styled-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
      font-size: 0.875rem;
      table-layout: fixed; /* Ensures strict column sizing */
    }
    .styled-table th {
      background: var(--muted);
      padding: 0.85rem 1rem;
      font-weight: 700;
      color: var(--secondary);
      border-bottom: 1.5px solid var(--border);
    }
    .styled-table td {
      padding: 0.95rem 1rem;
      border-bottom: 1px solid var(--border);
      color: var(--text);
      word-wrap: break-word;
    }
    .styled-table tr:last-child td {
      border-bottom: none;
    }
    .styled-table tr:hover td {
      background: var(--muted);
    }
    .action-group {
      display: flex;
      gap: 0.5rem;
    }
    .btn-table-action {
      font-size: 0.75rem;
      font-weight: 600;
      padding: 0.35rem 0.75rem;
      border-radius: var(--radius);
      text-decoration: none;
      border: none;
      cursor: pointer;
      display: inline-block;
    }
    .btn-approve {
      background: var(--secondary);
      color: #fff;
    }
    .btn-approve:hover {
      opacity: 0.9;
    }
    .btn-disapprove {
      background: var(--primary);
      color: #fff;
    }
    .btn-disapprove:hover {
      background: var(--primary-hover);
    }
  </style>
</head>
<body>
<?php include '../includes/sidebar.php'; ?>
<div class="main-content">
  <header class="topbar">
    <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
    <h2>Admin Panel</h2>
  </header>
  
  <main class="page-body">
    <h1 class="page-title">Manage Garages</h1>
    
    <div class="management-container">
      
      <div class="division-card">
        <div class="division-header">
          <h3>Approved Garages</h3>
          <span class="counter-badge badge-approved"><?= count($approved) ?></span>
        </div>
        <div class="table-responsive">
          <table class="styled-table">
            <colgroup>
              <col style="width: 30%;">
              <col style="width: 25%;">
              <col style="width: 30%;">
              <col style="width: 15%;">
            </colgroup>
            <thead>
              <tr>
                <th>Garage Name</th>
                <th>Mobile Number</th>
                <th>Address</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($approved as $g): ?>
                <tr>
                  <td><strong><?= htmlspecialchars($g['name']) ?></strong></td>
                  <td><?= htmlspecialchars($g['phone'] ?? 'N/A') ?></td>
                  <td>📍 <?= htmlspecialchars($g['address'] . ', ' . $g['city']) ?></td>
                  <td>
                    <div class="action-group">
                      <a href="?action=revoke&id=<?= $g['id'] ?>" class="btn-table-action btn-disapprove">Revoke</a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($approved)): ?>
                <tr>
                  <td colspan="4" class="text-center" style="color: var(--text-muted)">No approved garages found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="division-card">
        <div class="division-header">
          <h3>Disapproved Garages</h3>
          <span class="counter-badge badge-danger"><?= count($disapproved) ?></span>
        </div>
        <div class="table-responsive">
          <table class="styled-table">
            <colgroup>
              <col style="width: 30%;">
              <col style="width: 25%;">
              <col style="width: 30%;">
              <col style="width: 15%;">
            </colgroup>
            <thead>
              <tr>
                <th>Garage Name</th>
                <th>Mobile Number</th>
                <th>Address</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($disapproved as $g): ?>
                <tr>
                  <td><strong><?= htmlspecialchars($g['name']) ?></strong></td>
                  <td><?= htmlspecialchars($g['phone'] ?? 'N/A') ?></td>
                  <td>📍 <?= htmlspecialchars($g['address'] . ', ' . $g['city']) ?></td>
                  <td>
                    <div class="action-group">
                      <a href="?action=approve&id=<?= $g['id'] ?>" class="btn-table-action btn-approve">Approve</a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($disapproved)): ?>
                <tr>
                  <td colspan="4" class="text-center" style="color: var(--text-muted)">No disapproved garages found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="division-card">
        <div class="division-header">
          <h3>Pending Requests</h3>
          <span class="counter-badge badge-pending"><?= count($pending) ?></span>
        </div>
        <div class="table-responsive">
          <table class="styled-table">
            <colgroup>
              <col style="width: 30%;">
              <col style="width: 25%;">
              <col style="width: 30%;">
              <col style="width: 15%;">
            </colgroup>
            <thead>
              <tr>
                <th>Garage Name</th>
                <th>Mobile Number</th>
                <th>Address</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($pending as $g): ?>
                <tr>
                  <td><strong><?= htmlspecialchars($g['name']) ?></strong></td>
                  <td><?= htmlspecialchars($g['phone'] ?? 'N/A') ?></td>
                  <td>📍 <?= htmlspecialchars($g['address'] . ', ' . $g['city']) ?></td>
                  <td>
                    <div class="action-group">
                      <a href="?action=approve&id=<?= $g['id'] ?>" class="btn-table-action btn-approve">Approve</a>
                      <a href="?action=disapprove&id=<?= $g['id'] ?>" class="btn-table-action btn-disapprove">Disapprove</a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($pending)): ?>
                <tr>
                  <td colspan="4" class="text-center" style="color: var(--text-muted)">No pending requests found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
      
    </div>
  </main>
</div>
<script src="/roadside_ally_php/assets/js/main.js"></script>
</body>
</html>