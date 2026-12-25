<?php
// Top of every admin page (after auth.php). Needs $page_title.
$adm = isset($adm) ? $adm : "";
$base = isset($root) ? $root : "../";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
$full_title = $page_title . " - Admin Panel";
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <?php $page_title = $full_title; include __DIR__ . "/../includes/head.php"; ?>
</head>
<body class="desk-body">
<nav class="navbar navbar-expand-lg lens-nav desk-nav sticky-top">
  <div class="container">
    <a class="navbar-brand brand" href="<?php echo $adm; ?>index.php">
      <span class="brand-mark"><i class="bi bi-pen-fill"></i></span>
      <span>Admin <em>Panel</em></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#deskMenu" aria-label="Menu"><i class="bi bi-list"></i></button>
    <div class="collapse navbar-collapse" id="deskMenu">
      <ul class="navbar-nav me-auto gap-lg-1">
        <li class="nav-item"><a class="nav-link" href="<?php echo $adm; ?>index.php"><i class="bi bi-speedometer2"></i> Overview</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $adm; ?>categories/index.php"><i class="bi bi-tags"></i> Categories</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $adm; ?>posts/add.php"><i class="bi bi-plus-circle"></i> New destination</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $adm; ?>posts/index.php"><i class="bi bi-card-list"></i> All destinations</a></li>
      </ul>
      <ul class="navbar-nav align-items-lg-center gap-lg-2">
        <li class="nav-item"><span class="desk-user"><i class="bi bi-person-circle"></i> <?php echo e($_SESSION['editor']); ?></span></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>index.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i> View site</a></li>
        <li class="nav-item"><a class="btn-soft" href="<?php echo $adm; ?>logout.php">Log out</a></li>
      </ul>
    </div>
  </div>
</nav>
<main class="container desk-main">
