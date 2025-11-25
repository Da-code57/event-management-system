<?php
// admin.php - admin dashboard; manage events and view registrations

session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once 'auth.php';
require_admin();
require_once 'db.php';

// fetch all events
$stmt = $pdo->query("SELECT * FROM events ORDER BY date DESC");
$events = $stmt->fetchAll();

// Handle view of registrations if requested
$viewRegistrationsFor = intval($_GET['registrations_for'] ?? 0);
$registrations = [];
if ($viewRegistrationsFor) {
    $stmt = $pdo->prepare("SELECT r.*, u.username, u.email, e.name as event_name FROM registrations r
                           JOIN users u ON u.id = r.user_id
                           JOIN events e ON e.id = r.event_id
                           WHERE r.event_id = :eid ORDER BY r.registration_date DESC");
    $stmt->execute([':eid' => $viewRegistrationsFor]);
    $registrations = $stmt->fetchAll();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
<header class="site-header">
  <div class="container">
    <h1><a href="index.php">Event Management</a></h1>
    <nav>
      <span>Admin: <?=htmlspecialchars($_SESSION['user']['username'])?></span> |
      <a href="logout.php">Logout</a>
    </nav>
  </div>
</header>

<main class="container admin-page">
  <h2>Events Management</h2>

  <section class="admin-grid">
    <div class="card admin-card">
      <h3>Create Event</h3>
      <form action="admin_actions.php" method="POST" onsubmit="return validateEventForm(this);">
        <input type="hidden" name="action" value="create">
        <input name="name" placeholder="Event name" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <input type="date" name="date" required>
        <input type="time" name="time">
        <input name="venue" placeholder="Venue">
        <input type="number" name="capacity" placeholder="Capacity">
        <input name="image_url" placeholder="Image URL (optional)">
        <button class="btn" type="submit">Create</button>
      </form>
    </div>

    <div class="card admin-card">
      <h3>Existing Events</h3>
      <?php if(!$events): ?>
        <p>No events created yet.</p>
      <?php else: ?>
        <table class="admin-table">
          <thead><tr><th>ID</th><th>Name</th><th>Date</th><th>Actions</th></tr></thead>
          <tbody>
            <?php foreach($events as $ev): ?>
              <tr>
                <td><?=$ev['id']?></td>
                <td><?=htmlspecialchars($ev['name'])?></td>
                <td><?=htmlspecialchars($ev['date'])?></td>
                <td>
                  <!-- Edit triggers a simple inline update form (can be improved) -->
                  <button onclick="populateEdit(<?=htmlspecialchars(json_encode($ev), ENT_QUOTES, 'UTF-8')?>)">Edit</button>
                  <form method="POST" action="admin_actions.php" onsubmit="return confirm('Delete this event?');" style="display:inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?=$ev['id']?>">
                    <button type="submit">Delete</button>
                  </form>
                  <a href="admin.php?registrations_for=<?=$ev['id']?>">Registrations</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </section>

  <!-- Edit form modal-like -->
  <div id="edit-box" class="card" style="display:none;">
    <h3>Edit Event</h3>
    <form method="POST" action="admin_actions.php" onsubmit="return validateEventForm(this);">
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="id" id="edit-id">
      <input name="name" id="edit-name" placeholder="Event name" required>
      <textarea name="description" id="edit-description" placeholder="Description" required></textarea>
      <input type="date" name="date" id="edit-date" required>
      <input type="time" name="time" id="edit-time">
      <input name="venue" id="edit-venue" placeholder="Venue">
      <input type="number" name="capacity" id="edit-capacity" placeholder="Capacity">
      <input name="image_url" id="edit-image_url" placeholder="Image URL (optional)">
      <button class="btn" type="submit">Save</button>
      <button type="button" class="btn ghost" onclick="document.getElementById('edit-box').style.display='none'">Cancel</button>
    </form>
  </div>

  <?php if($registrations): ?>
    <section class="card">
      <h3>Registrations for Event ID <?=intval($viewRegistrationsFor)?></h3>
      <table class="admin-table">
        <thead><tr><th>User</th><th>Email</th><th>Registered At</th></tr></thead>
        <tbody>
          <?php foreach($registrations as $r): ?>
            <tr>
              <td><?=htmlspecialchars($r['username'])?></td>
              <td><?=htmlspecialchars($r['email'])?></td>
              <td><?=htmlspecialchars($r['registration_date'])?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  <?php endif; ?>

</main>

<script src="script.js"></script>
</body>
</html>
