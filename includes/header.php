<?php
// Top of every public page. Needs $base and $page_title before it is included.
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/functions.php";
if (!isset($page_title)) { $page_title = "Egypt Through Another Lens"; }
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <?php include __DIR__ . "/head.php"; ?>
</head>
<body>
<div class="read-bar" id="readBar"></div>
<nav class="navbar navbar-expand-lg lens-nav sticky-top">
  <div class="container">
    <a class="navbar-brand brand" href="<?php echo $base; ?>index.php">
      <span class="brand-mark"><i class="bi bi-binoculars-fill"></i></span>
      <span>Egypt <em>Through Another Lens</em></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Menu">
      <i class="bi bi-list"></i>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>stories.php">Stories</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>contact.php">Contact</a></li>
        <li class="nav-item"><a class="nav-admin" href="<?php echo $base; ?>admin/index.php">Admin Panel</a></li>
      </ul>
    </div>
  </div>
</nav>
