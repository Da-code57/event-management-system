<?php
// book_event.php - users register for an event
require_once 'auth.php';
require_login();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = intval($_POST['event_id']);
    $user_id  = $_SESSION['user']['id'];

    // Check if event exists
    $stmt = $pdo->prepare("SELECT capacity FROM events WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $event_id]);
    $event = $stmt->fetch();

    if (!$event) {
        header('Location: index.php?error=noevent');
        exit;
    }

    // Check if user already registered
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE user_id = :uid AND event_id = :eid");
    $stmt->execute([':uid' => $user_id, ':eid' => $event_id]);
    if ($stmt->fetchColumn() > 0) {
        header('Location: view_event.php?id='.$event_id.'&msg=already_registered');
        exit;
    }

    // Check capacity (count current registrations)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id = :eid");
    $stmt->execute([':eid' => $event_id]);
    $current = $stmt->fetchColumn();
    if ($event['capacity'] > 0 && $current >= $event['capacity']) {
        header('Location: view_event.php?id='.$event_id.'&msg=full');
        exit;
    }

    // Register
    $stmt = $pdo->prepare("INSERT INTO registrations (user_id, event_id) VALUES (:uid, :eid)");
    $stmt->execute([':uid' => $user_id, ':eid' => $event_id]);

    header('Location: view_event.php?id='.$event_id.'&msg=registered');
    exit;
}
?>
