<?php
require_once '../config.php';
requireRole('garage_owner');
$uid = $_SESSION['user_id'];

$garage = $conn->query("SELECT * FROM garages WHERE owner_id=$uid LIMIT 1")->fetch_assoc();
$msg = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $phone   = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $city    = trim($_POST['city']);
    $hours   = trim($_POST['operating_hours']);
    $lat     = trim($_POST['latitude']);
    $lon     = trim($_POST['longitude']);
    $desc    = trim($_POST['description']);

    if ($garage) {
        $stmt = $conn->prepare("UPDATE garages SET name=?, phone=?, address=?, city=?, operating_hours=?, latitude=?, longitude=?, description=? WHERE id=?");
        $stmt->bind_param("ssssssssi", $name, $phone, $address, $city, $hours, $lat, $lon, $desc, $garage['id']);
        $stmt->execute() ? $msg = 'Garage profile updated.' : $error = 'Update failed: ' . $stmt->error;
        $garage = $conn->query("SELECT * FROM garages WHERE owner_id=$uid LIMIT 1")->fetch_assoc();
    } else {
        $stmt = $conn->prepare("INSERT INTO garages (owner_id, name, phone, address, city, operating_hours, latitude, longitude, description, is_approved) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
        $stmt->bind_param("issssssss", $uid, $name, $phone, $address, $city, $hours, $lat, $lon, $desc);
        $stmt->execute() ? $msg = 'Garage created! Awaiting admin approval.' : $error = 'Failed to create garage: ' . $stmt->error;
        $garage = $conn->query("SELECT * FROM garages WHERE owner_id=$uid LIMIT 1")->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Garage Profile – RoadRescue</title>
  <link rel="stylesheet" href="/roadside_ally_php/assets/css/style.css">
</head>
<body>
<?php include '../includes/sidebar.php'; ?>
<div class="main-content">
  <header class="topbar"><button class="sidebar-toggle" onclick="toggleSidebar()">&#9776;</button><h2>Garage Panel</h2></header>
  <main class="page-body">
    <h1 class="page-title">Garage Profile</h1>
    <?php if ($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
    <div class="card" style="max-width:700px">
      <div class="card-header" style="text-align:left"><strong>Garage Information</strong></div>
      <div class="card-body">
        <form method="POST">
          <div class="two-col-grid">
            <div class="form-group"><label>Garage Name</label><input type="text" name="name" value="<?= htmlspecialchars($garage['name'] ?? '') ?>" required></div>
            <div class="form-group"><label>Phone</label><input type="text" name="phone" value="<?= htmlspecialchars($garage['phone'] ?? '') ?>"></div>
            <div class="form-group"><label>Address</label><input type="text" name="address" value="<?= htmlspecialchars($garage['address'] ?? '') ?>"></div>
            <div class="form-group"><label>City</label><input type="text" name="city" value="<?= htmlspecialchars($garage['city'] ?? '') ?>"></div>
            <div class="form-group"><label>Operating Hours</label><input type="text" name="operating_hours" value="<?= htmlspecialchars($garage['operating_hours'] ?? '') ?>" placeholder="e.g. 8am–8pm"></div>
            <div class="form-group"><label>Latitude</label><input type="text" name="latitude" value="<?= htmlspecialchars($garage['latitude'] ?? '') ?>" placeholder="e.g. 20.9876"></div>
            <div class="form-group"><label>Longitude</label><input type="text" name="longitude" value="<?= htmlspecialchars($garage['longitude'] ?? '') ?>" placeholder="e.g. 72.9876"></div>
          </div>
          <div class="form-group">
            <label>Description (Details for Approval)</label>
            <textarea name="description" rows="4" placeholder="Describe the garage services, specialization, capacity, etc."><?= htmlspecialchars($garage['description'] ?? '') ?></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
      </div>
    </div>
  </main>
</div>
<script src="/roadside_ally_php/assets/js/main.js"></script>
</body>
</html>