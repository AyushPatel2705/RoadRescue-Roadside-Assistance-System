<?php
require_once '../config.php';
requireRole('garage_owner');

$uid = $_SESSION['user_id'];

// Fetch the garage associated with the owner
$stmt = $conn->prepare("SELECT * FROM garages WHERE owner_id = ? LIMIT 1");
$stmt->bind_param("i", $uid);
$stmt->execute();
$garage = $stmt->get_result()->fetch_assoc();

$msg = '';
$requests = [];
$mechanics = [];

if ($garage) {
    $gid = $garage['id'];

    if (isset($_POST['accept'])) {
        $rid = (int)$_POST['request_id'];
        $update_stmt = $conn->prepare("UPDATE service_requests SET status='accepted' WHERE id=? AND garage_id=?");
        $update_stmt->bind_param("ii", $rid, $gid);
        $update_stmt->execute();
        $msg = 'Request accepted.';
    }

    if (isset($_POST['assign'])) {
        $rid  = (int)$_POST['request_id'];
        $mid  = (int)$_POST['mechanic_id'];
        $assign_stmt = $conn->prepare("UPDATE service_requests SET mechanic_id=?, status='mechanic_assigned' WHERE id=? AND garage_id=?");
        $assign_stmt->bind_param("iii", $mid, $rid, $gid);
        $assign_stmt->execute();
        $msg = 'Mechanic assigned.';
    }

    // Fetch service requests
    $req_stmt = $conn->prepare("SELECT sr.*, p.full_name as driver_name 
                                FROM service_requests sr 
                                JOIN profiles p ON p.user_id = sr.driver_id 
                                WHERE sr.garage_id = ? 
                                ORDER BY sr.created_at DESC");
    $req_stmt->bind_param("i", $gid);
    $req_stmt->execute();
    $requests = $req_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // Fetch mechanics
    $mech_stmt = $conn->prepare("SELECT m.id, p.full_name 
                                 FROM mechanics m 
                                 JOIN profiles p ON p.user_id = m.user_id 
                                 WHERE m.garage_id = ? AND m.is_available = 1");
    $mech_stmt->bind_param("i", $gid);
    $mech_stmt->execute();
    $mechanics = $mech_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

$status_colors = [
    'pending'           => 'badge-pending',
    'accepted'          => 'badge-blue',
    'mechanic_assigned' => 'badge-blue',
    'in_progress'       => 'badge-yellow',
    'completed'         => 'badge-approved',
    'cancelled'         => 'badge-danger'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Incoming Requests – RoadRescue</title>
  <link rel="stylesheet" href="/roadside_ally_php/assets/css/style.css">
</head>
<body>
<?php include '../includes/sidebar.php'; ?>
<div class="main-content">
  <header class="topbar">
    <button class="sidebar-toggle" onclick="toggleSidebar()">&#9776;</button>
    <h2>Garage Panel</h2>
  </header>
  <main class="page-body">
    <h1 class="page-title">Incoming Requests</h1>
    
    <?php if ($msg): ?>
        <div class="alert alert-success"><?= $msg ?></div>
    <?php endif; ?>

    <?php if (!$garage): ?>
      <div class="alert alert-error">
        <strong>Error:</strong> No garage found linked to your account. 
        Please verify if your account is an owner and create/approve your profile on the <a href="/roadside_ally_php/garage/profile.php">Garage Profile</a> page.
      </div>
    <?php elseif (empty($requests)): ?>
      <div class="card">
        <div class="card-body text-center text-muted" style="padding: 2rem;">
          No service requests found for this garage at the moment.
        </div>
      </div>
    <?php else: ?>
      <?php foreach ($requests as $r): ?>
        <div class="card" style="margin-bottom:1rem">
          <div class="card-body">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem">
              <div>
                <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.25rem">
                  <strong style="font-size:1.05rem"><?= ucfirst(str_replace('_',' ',$r['service_type'])) ?></strong>
                  <span class="badge <?= $status_colors[$r['status']] ?? 'badge-pending' ?>"><?= ucfirst(str_replace('_',' ',$r['status'])) ?></span>
                </div>
                <p style="font-size:0.85rem;color:var(--text-muted)">Driver: <?= htmlspecialchars($r['driver_name'] ?? 'Unknown') ?> &nbsp;·&nbsp; ₹<?= number_format($r['price'] ?? 0, 2) ?></p>
                <p style="font-size:0.85rem;color:var(--text-muted)">📍 <?= htmlspecialchars($r['location']) ?></p>
                <p style="font-size:0.78rem;color:var(--text-muted)"><?= date('M d, Y h:i A', strtotime($r['created_at'])) ?></p>
              </div>
              <div style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap">
                <?php if ($r['status'] === 'pending'): ?>
                  <form method="POST">
                    <input type="hidden" name="request_id" value="<?= $r['id'] ?>">
                    <button type="submit" name="accept" class="btn btn-primary btn-sm">Accept</button>
                  </form>
                <?php endif; ?>
                <?php if (in_array($r['status'], ['pending', 'accepted']) && !empty($mechanics)): ?>
                  <form method="POST" style="display:flex;gap:0.5rem">
                    <input type="hidden" name="request_id" value="<?= $r['id'] ?>">
                    <select name="mechanic_id" class="filter-select" required>
                      <option value="">Assign mechanic</option>
                      <?php foreach ($mechanics as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['full_name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" name="assign" class="btn btn-primary btn-sm">Assign</button>
                  </form>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </main>
</div>
<script src="/roadside_ally_php/assets/js/main.js"></script>
</body>
</html>