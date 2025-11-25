<?php
// login.php - login and registration handling
require_once 'db.php';
session_start();
$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'auth.php';

    if (isset($_POST['register'])) {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm'] ?? '';

        if (!$username || !$email || !$password || !$confirm) {
            $errors[] = 'All fields are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email.';
        } elseif ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        } else {
            // Attempt registration
            $res = register_user($username, $email, $password);
            if ($res) {
                $success = 'Registration successful. You can now log in.';
            } else {
                $errors[] = 'Registration failed. Username or email may already exist.';
            }
        }
    }

    if (isset($_POST['login'])) {
        $identifier = trim($_POST['identifier'] ?? '');
        $password = trim($_POST['password'] ?? '');
        if (!$identifier || !$password) {
            $errors[] = 'Provide username/email and password.';
        } else {
          /*
          echo '<pre>'; // format output nicely
var_dump($identifier);   // what you typed in the form
var_dump($password);     // what you typed in the form

// fetch the user manually to see what DB returns
global $pdo;
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
$stmt->execute([$identifier, $identifier]);
$user = $stmt->fetch();
var_dump($user);
if ($user) {
    $check = password_verify($password, $user['password']);
    var_dump($check); // should return bool(true)
}

  // the row fetched from DB
echo '</pre>';
*/

            if (login_user($identifier, $password)) {
              //if admin, redirect to admin panel
              if ($_SESSION['user']['role'] === 'admin') {
                header('Location: admin.php');
                exit;
              }
              //if normal user, redirect to homepage
              header('Location: index.php');
              exit;
            } else {
                $errors[] = 'Invalid credentials.';
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Login / Register</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
<header class="site-header">
  <div class="container">
    <h1><a href="index.php">Event Management</a></h1>
  </div>
</header>

<main class="container auth-page">
  <div class="auth-box">
    <div class="tabs">
      <button id="show-login" class="tab active">Login</button>
      <button id="show-register" class="tab">Register</button>
    </div>

    <div id="login-form" class="form">
      <?php if($errors): foreach($errors as $err): ?>
        <p class="error"><?=htmlspecialchars($err)?></p>
      <?php endforeach; endif; ?>
      <?php if($success): ?>
        <p class="success"><?=htmlspecialchars($success)?></p>
      <?php endif; ?>

      <form method="POST" onsubmit="return validateLogin();">
        <input type="text" name="identifier" id="identifier" placeholder="Username or Email" required>
        <input type="password" name="password" id="login-password" placeholder="Password" required>
        <button type="submit" name="login" class="btn">Login</button>
      </form>
    </div>

    <div id="register-form" class="form" style="display:none;">
      <form method="POST" onsubmit="return validateRegister();">
        <input type="text" name="username" id="reg-username" placeholder="Username" required>
        <input type="email" name="email" id="reg-email" placeholder="Email" required>
        <input type="password" name="password" id="reg-password" placeholder="Password" required>
        <input type="password" name="confirm" id="reg-confirm" placeholder="Confirm Password" required>
        <button type="submit" name="register" class="btn">Register</button>
      </form>
    </div>

  </div>
</main>

<script src="script.js" defer></script>
</body>
</html>
