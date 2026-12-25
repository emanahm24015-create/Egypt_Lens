<?php
$base = "";
$page_title = "About - Egypt Through Another Lens";
include "includes/header.php";
?>
<main class="block page-top">
  <div class="container narrow">
    <p class="kicker">About the project</p>
    <h1 class="block-title">Why another lens?</h1>
    <p class="lead-text">Most tourism websites show the same famous landmarks. Egypt Through Another Lens looks at the other side: the hidden places, the quiet stories, and the details that make each place special.</p>

    <h2 class="block-title small">What you can do here</h2>
    <p class="lead-text">Read stories about places across Egypt, search and filter them by category, save the ones you like, and switch between a dark and a light theme. Every story has photos, reading time, and practical notes.</p>

    <h2 class="block-title small">How it is built</h2>
    <p class="lead-text">The website is built with PHP and MySQL (two related tables: categories and posts), Bootstrap 5 for the responsive layout, and vanilla JavaScript for the interactions. An Admin Panel lets the editor add categories, add, edit and delete stories, and choose if a story is published or still a draft.</p>

    <h2 class="block-title small">Photos</h2>
    <p class="lead-text">All photos come from Wikimedia Commons under free licenses, with the name of each photographer and license on the <a class="go" href="credits.php">Credits page</a>.</p>

    <a href="stories.php" class="btn-main">Start exploring <i class="bi bi-arrow-right"></i></a>
  </div>
</main>
<?php include "includes/footer.php"; ?>
