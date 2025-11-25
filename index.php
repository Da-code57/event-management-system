<?php
// index.php - homepage listing upcoming events
require_once 'db.php';
session_start();

// Fetch upcoming events ordered by date
$stmt = $pdo->prepare("SELECT * FROM events WHERE date >= CURDATE() ORDER BY date ASC, time ASC");
$stmt->execute();
$events = $stmt->fetchAll();

// helper for safe output
function e($v) { return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function excerpt($text, $len = 200) {
  if (mb_strlen($text) <= $len) return e($text);
  return e(mb_substr($text, 0, $len)) . '…';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Event System - Home</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="index.css" />
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
  <h1 class="brand"><a href="index.php">Event Management</a></h1>
  <p class="tagline">Discover, attend and manage local events — concerts, meetups, workshops and more.</p>
  <nav class="main-nav" aria-label="Main navigation">
    <?php if(isset($_SESSION['user'])): ?>
    <span class="welcome">Hello, <?=e($_SESSION['user']['username'])?></span>
    <?php if($_SESSION['user']['role'] === 'admin'): ?>
      <a class="btn small" href="admin.php">Admin</a>
      <a class="btn small" href="create_event.php">Create Event</a>
    <?php endif; ?>
    <a class="btn outline small" href="logout.php">Logout</a>
    <?php else: ?>
    <a class="btn" href="login.php">Login / Register</a>
    <?php endif; ?>
  </nav>
  </div>
</header>

<main class="container">
  <section class="hero">
  <div class="hero-left">
    <h2>Upcoming Events</h2>
    <p class="lead">Find upcoming events near you. Use the search and filters to quickly find events you will love.</p>
    <div class="stats">
    <strong><?=count($events)?></strong> upcoming <?php echo (count($events) === 1 ? 'event' : 'events'); ?>
    </div>
  </div>

  <div class="hero-right">
    <div class="search-bar" role="search" aria-label="Search events">
    <input id="search-input" type="search" placeholder="Search by name, venue or city…" />
    <select id="sort-select" aria-label="Sort events">
      <option value="date">Sort: Date</option>
      <option value="name">Sort: Name (A–Z)</option>
    </select>
    </div>
  </div>
  </section>

  <?php if(!$events): ?>
  <div class="empty">
    <h3>No upcoming events</h3>
    <p>There are no scheduled events right now. Check back later or, if you're an organizer, <a href="create_event.php">create an event</a>.</p>
  </div>
  <?php else: ?>
  <section class="grid" id="events-grid" aria-live="polite">
    <?php foreach($events as $e): ?>
    <?php
      // Parse date & time for friendly display
      $dtString = trim($e['date'] . ' ' . ($e['time'] ?: '00:00:00'));
      try {
      $dt = new DateTime($dtString);
      $dateFormatted = $dt->format('F j, Y');
      $timeFormatted = $e['time'] ? $dt->format('g:i A') : '';
      $now = new DateTime();
      $diff = $now->diff(new DateTime($e['date']));
      if ($diff->invert === 0) { // upcoming
        $daysAway = (int)$diff->format('%a');
        $when = $daysAway === 0 ? 'Today' : ($daysAway === 1 ? 'Tomorrow' : "In {$daysAway} days");
      } else {
        $when = $dateFormatted;
      }
      } catch (Exception $ex) {
      $dateFormatted = e($e['date']);
      $timeFormatted = e($e['time']);
      $when = $dateFormatted;
      }
      $img = $e['image_url'] ?: 'images/placeholder.jpg';
      $nameAttr = e($e['name']);
    ?>
    <article class="card" data-name="<?=e(strtolower($e['name']))?>" data-venue="<?=e(strtolower($e['venue']))?>" data-date="<?=e($e['date'])?>">
      <figure class="card-media">
      <img src="<?=e($img)?>" alt="<?= $nameAttr ?> event image" loading="lazy" />
      <figcaption class="date-pill" style=" marginTop: '10px' " >
        <span class="date-day"><?=e($dt->format('j'))?></span>
        <span class="date-month"><?=e($dt->format('M'))?></span>
      </figcaption>
      </figure>

      <div class="card-body">
      <h3 class="event-title"><?=e($e['name'])?></h3>
      <p class="meta"><?=e($e['venue'])?> — <?=e($dateFormatted)?> <?= $timeFormatted ? '· '.$timeFormatted : '' ?></p>
      <p class="excerpt"><?=excerpt($e['description'], 180)?></p>

      <div class="card-footer">
        <div class="when"><?=e($when)?></div>
        <div class="actions">
        <a class="btn small" href="view_event.php?id=<?=$e['id']?>">View</a>
        <?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
          <a class="btn outline small" href="edit_event.php?id=<?=$e['id']?>">Edit</a>
          <a class="btn danger small" href="delete_event.php?id=<?=$e['id']?>" onclick="return confirm('Delete this event?');">Delete</a>
        <?php endif; ?>
        </div>
      </div>
      </div>
    </article>
    <?php endforeach; ?>
  </section>
  <?php endif; ?>
</main>

<footer class="site-footer">
  <div class="container">
  <p>&copy; <?=date('Y')?> Event Management — Built with care.</p>
  <small>Tip: Use the search box to filter events instantly.</small>
  </div>
</footer>

<script>
  // Client-side search and sort (non-submitting)
  (function(){
  const input = document.getElementById('search-input');
  const sortSelect = document.getElementById('sort-select');
  const grid = document.getElementById('events-grid');

  function normalize(s){ return s.trim().toLowerCase(); }
  function filterAndSort(){
    const q = normalize(input.value || '');
    const cards = Array.from(grid ? grid.children : []);
    cards.forEach(card => {
    const name = card.getAttribute('data-name') || '';
    const venue = card.getAttribute('data-venue') || '';
    const date = card.getAttribute('data-date') || '';
    const match = q === '' || name.includes(q) || venue.includes(q) || date.includes(q);
    card.style.display = match ? '' : 'none';
    });

    // simple sorting in DOM
    const sortVal = sortSelect.value;
    const visibleCards = cards.filter(c => c.style.display !== 'none');
    visibleCards.sort((a,b) => {
    if(sortVal === 'name') {
      return (a.querySelector('.event-title').textContent || '').localeCompare(b.querySelector('.event-title').textContent || '');
    }
    // default date
    return new Date(a.getAttribute('data-date')) - new Date(b.getAttribute('data-date'));
    });
    visibleCards.forEach(c => grid.appendChild(c));
  }

  input.addEventListener('input', filterAndSort);
  sortSelect.addEventListener('change', filterAndSort);
  })();
</script>
</body>
</html>
