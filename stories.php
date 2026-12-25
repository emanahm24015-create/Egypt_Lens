<?php
$base = "";
$page_title = "Stories - Egypt Through Another Lens";
include "includes/header.php";

// The link can start with a category (?cat=3) or with the saved stories (?saved=1)
$start_cat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$start_saved = isset($_GET['saved']);
?>
<main class="block page-top">
  <div class="container">
    <p class="kicker">The archive</p>
    <h1 class="block-title">All stories</h1>
    <?php include "includes/explorer.php"; ?>
  </div>
</main>
<?php include "includes/footer.php"; ?>
