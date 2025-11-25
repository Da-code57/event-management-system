<?php
// auth.php - authentication helper: register, login, check auth
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

function register_user($username, $email, $password) {
    global $pdo;
    $sql = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
    $stmt = $pdo->prepare($sql);
    $hash = password_hash($password, PASSWORD_DEFAULT);
    try {
        $stmt->execute([':username'=>$username, ':email'=>$email, ':password'=>$hash]);
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        return false;
    }
}

function login_user($usernameOrEmail, $password) {
    global $pdo;
    $sql = "SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$usernameOrEmail, $usernameOrEmail]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        // set session
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
        return true;
    }
    return false;
}

function logout() {
    session_unset();
    session_destroy();
}

function require_login() {
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}

function require_admin() {
    require_login();
    if ($_SESSION['user']['role'] !== 'admin') {
        http_response_code(403);
        echo "Access denied.";
        exit;
    }
}
?>
