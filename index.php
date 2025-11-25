<?php
// index.php - homepage listing upcoming events
require_once 'db.php';
session_start();

// Fetch upcoming events ordered by date
$stmt = $pdo->prepare("SELECT * FROM events WHERE date >= CURDATE() ORDER BY date ASC, time ASC");
$stmt->execute();
$events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Event System - Home</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
<header class="site-header">
  <div class="container">
    <h1><a href="index.php">Event Management</a></h1>
    <nav>
      <?php if(isset($_SESSION['user'])): ?>
        <span>Welcome, <?=htmlspecialchars($_SESSION['user']['username'])?></span> |
        <?php if($_SESSION['user']['role'] === 'admin'): ?>
          <a href="admin.php">Admin</a> |
        <?php endif; ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login / Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main class="container">
  <h2>Upcoming Events</h2>

  <?php if(!$events): ?>
    <p>No upcoming events yet.</p>
  <?php else: ?>
    <section class="grid">
      <?php foreach($events as $e): ?>
        <article class="card">
          <img src="<?=htmlspecialchars($e['image_url'] ?: 'assets/images/placeholder.jpg')?>" alt="<?=htmlspecialchars($e['name'])?>" />
          <div class="card-body">
            <h3><?=htmlspecialchars($e['name'])?></h3>
            <p class="meta"><?=htmlspecialchars($e['venue'])?> — <?=htmlspecialchars($e['date'])?> <?=htmlspecialchars($e['time'])?></p>
            <p><?=nl2br(htmlspecialchars(substr($e['description'],0,150)))?>...</p>
            <div class="card-actions">
              <a class="btn" href="view_event.php?id=<?=$e['id']?>">View</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>
</main>

<script src="js/script.js"></script>
</body>
</html>
