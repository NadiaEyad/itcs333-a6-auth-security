<?php
declare(strict_types=1);
// ITCS333 A6 starter — registration page. See README rubric.
require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';
session_start();

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
  $token = $_POST['csrf_token'] ?? '';

  if(!is_string($token) || !csrf_validate($token)) {
    echo 'Invalid CSRF token';;
    exit;
  }

  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if(empty($username) || empty($password)) {
    $error = 'Username and password are requaired';
  }
  else{
    if(user_create($username, $password)){
      header("Location: login.php");
      exit;
    }
    else{
      $error = 'Could not create the account, try another username';
    }
  }
}

$token = csrf_token();

?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Register</title></head>
<body>
  <h1>Register</h1>
  <?php if ($error != ''): ?>
    <p><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>
  <form method="post" action="register.php">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
    <label>Username <input name="username" required></label><br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Register</button>
  </form>
</body></html>
