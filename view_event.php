<?php
// view_event.php - show event details and register button
require_once 'db.php';
session_start();

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM events WHERE id = :id LIMIT 1");
$stmt->execute([':id'=>$id]);
$e = $stmt->fetch();
if (!$e) {
    header('Location: index.php');
    exit;
}

// Count registrations
$stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM registrations WHERE event_id = :id");
$stmt->execute([':id'=>$id]);
$regCount = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title><?=htmlspecialchars($e['name'])?> - Event</title>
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
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login / Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main class="container single-event">
  <div class="event-detail">
    <img src="<?=htmlspecialchars($e['image_url'] ?: 'assets/images/placeholder.jpg')?>" alt="<?=htmlspecialchars($e['name'])?>" />
    <div class="event-info">
      <h2><?=htmlspecialchars($e['name'])?></h2>
      <p class="meta"><?=htmlspecialchars($e['venue'])?> — <?=htmlspecialchars($e['date'])?> <?=htmlspecialchars($e['time'])?></p>
      <p><?=nl2br(htmlspecialchars($e['description']))?></p>
      <p>Capacity: <?=intval($e['capacity']) ?: 'Unlimited'?> • Registered: <?=intval($regCount)?></p>

      <?php if(isset($_GET['msg'])): ?>
        <p class="notice"><?=htmlspecialchars($_GET['msg'])?></p>
      <?php endif; ?>

      <?php if(isset($_SESSION['user'])): ?>
        <form action="book_event.php" method="POST" onsubmit="return confirm('Confirm registration?');">
          <input type="hidden" name="event_id" value="<?=$e['id']?>">
          <button type="submit" class="btn">Register</button>
        </form>
      <?php else: ?>
        <p><a href="login.php">Login</a> to register for this event.</p>
      <?php endif; ?>
    </div>
  </div>
</main>

<script src="js/script.js"></script>
</body>
</html>
