<?php
// admin_actions.php - create, update, delete events (admins only)
require_once 'auth.php';
require_admin(); // ensure only admin reaches this page

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'db.php';

    $action = $_POST['action'] ?? '';

    // Create event
    if ($action === 'create') {
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $date = $_POST['date'] ?? '';
        $time = $_POST['time'] ?? null;
        $venue = $_POST['venue'] ?? '';
        $capacity = intval($_POST['capacity'] ?? 0);
        $image_url = $_POST['image_url'] ?? '';

        $sql = "INSERT INTO events (name, description, date, time, venue, capacity, image_url)
                VALUES (:name, :description, :date, :time, :venue, :capacity, :image_url)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name'=>$name,
            ':description'=>$description,
            ':date'=>$date,
            ':time'=>$time,
            ':venue'=>$venue,
            ':capacity'=>$capacity,
            ':image_url'=>$image_url
        ]);
        header('Location: admin.php?msg=created');
        exit;
    }

    // Update event
    if ($action === 'update') {
        $id = intval($_POST['id']);
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $date = $_POST['date'] ?? '';
        $time = $_POST['time'] ?? null;
        $venue = $_POST['venue'] ?? '';
        $capacity = intval($_POST['capacity'] ?? 0);
        $image_url = $_POST['image_url'] ?? '';

        $sql = "UPDATE events SET name=:name, description=:description, date=:date, time=:time, venue=:venue, capacity=:capacity, image_url=:image_url WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name'=>$name,
            ':description'=>$description,
            ':date'=>$date,
            ':time'=>$time,
            ':venue'=>$venue,
            ':capacity'=>$capacity,
            ':image_url'=>$image_url,
            ':id'=>$id
        ]);
        header('Location: admin.php?msg=updated');
        exit;
    }

    // Delete event
    if ($action === 'delete') {
        $id = intval($_POST['id']);
        $sql = "DELETE FROM events WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        header('Location: admin.php?msg=deleted');
        exit;
    }
}
?>
