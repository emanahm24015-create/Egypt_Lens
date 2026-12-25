<?php
session_start();
require_once "../includes/functions.php";
$error = "";

// Any username and any password are accepted, as long as both are not empty.
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username != "" && $password != "") {
        $_SESSION['editor'] = $username;
        header("Location: index.php");
        exit;
    } else {
        $error = "Please enter a username and a password.";
    }
}
$base = "../";
?>
<?php $page_title = "Admin Panel - Login"; ?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <?php include "../includes/head.php"; ?>
</head>
<body class="desk-body">
  <div class="login-wrap">
    <div class="login-card">
      <span class="brand-mark big"><i class="bi bi-pen-fill"></i></span>
      <p class="kicker">Egypt Through Another Lens</p>
      <h1>Admin Panel</h1>
      <?php if ($error != "") { ?>
        <div class="alert alert-danger"><?php echo e($error); ?></div>
      <?php } ?>
      <form method="post">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control mb-3" required>
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control mb-4" required>
        <button type="submit" class="btn-main w-100 justify-content-center">Enter the desk <i class="bi bi-arrow-right"></i></button>
      </form>
      <a href="../index.php" class="back-site"><i class="bi bi-arrow-left"></i> Back to the website</a>
    </div>
  </div>
  <script src="../assets/js/script.js"></script>
</body>
</html>
