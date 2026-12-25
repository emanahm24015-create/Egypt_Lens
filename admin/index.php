<?php
include "auth.php";
$page_title = "Overview";
include "desk_header.php";

// Four numbers for the dashboard
$total = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$published = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();
$drafts = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'draft'")->fetchColumn();
$categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();

// Stories per category, for the little bar chart
$bars = $pdo->query("SELECT categories.name, COUNT(posts.id) AS total
                     FROM categories LEFT JOIN posts ON posts.category_id = categories.id
                     GROUP BY categories.id, categories.name ORDER BY total DESC")->fetchAll();
$max_bar = 1;
foreach ($bars as $b) { if ($b['total'] > $max_bar) { $max_bar = $b['total']; } }

// Latest 5 destinations
$latest = $pdo->query("SELECT posts.id, posts.title, posts.status, posts.created_at, categories.name AS category_name
                       FROM posts JOIN categories ON posts.category_id = categories.id
                       ORDER BY posts.created_at DESC LIMIT 5")->fetchAll();
?>
<p class="kicker">Welcome back, <?php echo e($_SESSION['editor']); ?></p>
<h1 class="desk-title">Overview</h1>

<div class="row g-3 mb-5">
  <div class="col-6 col-lg-3"><div class="stat"><span><?php echo $total; ?></span>Total destinations</div></div>
  <div class="col-6 col-lg-3"><div class="stat"><span><?php echo $published; ?></span>Published</div></div>
  <div class="col-6 col-lg-3"><div class="stat"><span><?php echo $drafts; ?></span>Drafts</div></div>
  <div class="col-6 col-lg-3"><div class="stat"><span><?php echo $categories; ?></span>Categories</div></div>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
  <a href="posts/add.php" class="btn-main">New destination</a>
  <a href="categories/index.php" class="btn-soft">Manage categories</a>
  <a href="posts/index.php" class="btn-soft">All destinations</a>
</div>

<h2 class="desk-sub">Stories per category</h2>
<div class="desk-card mb-5">
  <?php foreach ($bars as $b) { ?>
    <div class="bar-row">
      <span class="bar-name"><i class="bi <?php echo cat_icon($b['name']); ?>"></i> <?php echo e($b['name']); ?></span>
      <span class="bar-track"><span class="bar-fill" style="width: <?php echo round($b['total'] / $max_bar * 100); ?>%;"></span></span>
      <span class="bar-num"><?php echo $b['total']; ?></span>
    </div>
  <?php } ?>
</div>

<h2 class="desk-sub">Latest destinations</h2>
<div class="table-responsive">
  <table class="table desk-table">
    <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
      <?php foreach ($latest as $p) { ?>
        <tr>
          <td><?php echo e($p['title']); ?></td>
          <td><?php echo e($p['category_name']); ?></td>
          <td><span class="status status-<?php echo $p['status']; ?>"><?php echo $p['status']; ?></span></td>
          <td><?php echo nice_date($p['created_at']); ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
<?php include "desk_footer.php"; ?>
