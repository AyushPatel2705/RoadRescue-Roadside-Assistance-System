<?php
require_once '../config.php';
requireRole('driver');
$uid = $_SESSION['user_id'];

$request = $conn->query("
    SELECT sr.*, g.name as garage_name
    FROM service_requests sr
    JOIN garages g ON g.id = sr.garage_id
    WHERE sr.driver_id = $uid AND sr.status NOT IN ('completed','cancelled')
    ORDER BY sr.created_at DESC LIMIT 1
")->fetch_assoc();

$steps = ['pending'=>'Request Sent','accepted'=>'Accepted by Garage','mechanic_assigned'=>'Mechanic Assigned','in_progress'=>'In Progress','completed'=>'Completed'];
$order = array_keys($steps);
$current_index = $request ? array_search($request['status'], $order) : -1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Track Request – RoadRescue</title>
  <link rel="stylesheet" href="/roadside_ally_php/assets/css/driver.css">
</head>
<body>
<?php include '../includes/sidebar.php'; ?>
<div class="main-content">
  <header class="topbar">
    <button class="sidebar-toggle" onclick="toggleSidebar()">&#9776;</button>
    <h2>Driver Panel</h2>
  </header>
  <main class="page-body">
    <h1 class="page-title">Track Your Request</h1>
    <?php if (!$request): ?>
      <div class="card"><div class="card-body text-center text-muted">No active request to track.</div></div>
    <?php else: ?>
    <div class="card" style="margin-bottom:1.5rem">
      <div class="card-header" style="text-align:left">
        <strong><?= ucfirst(str_replace('_',' ',$request['service_type'])) ?></strong>
        <p style="font-size:0.85rem;color:var(--muted-fg)"><?= htmlspecialchars($request['location']) ?></p>
      </div>
      <div class="card-body">
        <div class="timeline">
          <?php foreach ($steps as $status => $label):
            $i = array_search($status, $order);
            $done = $i <= $current_index;
            $active = $i === $current_index;
          ?>
          <div class="timeline-step">
            <div class="timeline-circle <?= $active ? 'tl-active' : ($done ? 'tl-done' : '') ?>">
              <?= $done ? '✓' : ($i + 1) ?>
            </div>
            <p class="timeline-label"><?= $label ?></p>
          </div>
          <?php if ($status !== 'completed'): ?>
            <div class="timeline-line <?= $i < $current_index ? 'tl-line-done' : '' ?>"></div>
          <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="two-col-grid">
      <div class="card">
        <div class="card-header" style="text-align:left"><strong>Request Details</strong></div>
        <div class="card-body">
          <div class="detail-row"><span>Service</span><span><?= ucfirst(str_replace('_',' ',$request['service_type'])) ?></span></div>
          <div class="detail-row"><span>Garage</span><span><?= htmlspecialchars($request['garage_name']) ?></span></div>
          <div class="detail-row"><span>Location</span><span><?= htmlspecialchars($request['location']) ?></span></div>
          <div class="detail-row"><span>Price</span><strong>₹<?= number_format($request['price'],2) ?></strong></div>
        </div>
      </div>
      <div class="card">
        <div class="card-header" style="text-align:left"><strong>Status Info</strong></div>
        <div class="card-body">
          <div class="detail-row"><span>Status</span><span><?= ucfirst(str_replace('_',' ',$request['status'])) ?></span></div>
          <div class="detail-row"><span>Requested At</span><span><?= date('M d, Y h:i A', strtotime($request['created_at'])) ?></span></div>
          <div class="detail-row"><span>Last Update</span><span><?= date('M d, Y h:i A', strtotime($request['updated_at'])) ?></span></div>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </main>
</div>
<script src="/roadside_ally_php/assets/js/main.js"></script>
<?php if ($request): ?>
<script>
// Auto-refresh every 15 seconds to check status updates
setTimeout(() => location.reload(), 15000);
</script>
<?php endif; ?>
</body>
</html>