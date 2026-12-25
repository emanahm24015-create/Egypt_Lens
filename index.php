<?php
$base = "";
$page_title = "Egypt Through Another Lens - See beyond the landmarks";
include "includes/header.php";

// Fixed hero photo: Abu Simbel (same image on every visit)
$hero = ['image' => 'abu-simbel-g2.jpg'];

// Featured stories: stories from Hidden Places and Nature
$picks = $pdo->query("SELECT posts.*, categories.name AS category_name
                      FROM posts JOIN categories ON posts.category_id = categories.id
                      WHERE posts.status = 'published'
                        AND categories.name IN ('Hidden Places', 'Nature')
                      ORDER BY posts.created_at DESC")->fetchAll();

$start_cat = 0;
$start_saved = false;
?>

<!-- HERO -->
<header class="hero">
  <div class="hero-bg" style="background-image: url('<?php echo e(image_path($hero['image'], $base)); ?>');"></div>
  <div class="hero-shade"></div>
  <div class="container hero-inner">
    <span class="hero-kicker">See beyond the landmarks</span>
    <h1 class="hero-title">Egypt is more than <span class="grad">you know.</span></h1>
    <p class="hero-text">Beyond the famous landmarks lies a world of extraordinary places and untold stories, waiting to be discovered.</p>
    <div class="hero-actions">
      <a href="#explore" class="btn-main">Explore the stories <i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
  <svg class="hero-wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true">
    <path d="M0,55 C360,95 1080,15 1440,55" fill="none" stroke="#e8b86d" stroke-width="3" opacity="0.85"/>
    <path d="M0,62 C360,102 1080,22 1440,62 L1440,90 L0,90 Z" fill="#070d1a"/>
  </svg>
</header>

<!-- FEATURED STORIES -->
<section class="block" id="picks">
  <div class="container">
    <p class="kicker reveal">Handpicked for you</p>
    <h2 class="block-title reveal">Featured stories</h2>
  </div>
  <div class="picks-row">
    <?php foreach ($picks as $p) { ?>
      <a href="destination.php?id=<?php echo $p['id']; ?>" class="pick cat-<?php echo cat_slug($p['category_name']); ?>" style="background-image: url('<?php echo e(image_path($p['image'], $base)); ?>');">
        <span class="pick-shade"></span>
        <span class="pick-text">
          <span class="cat-tag"><i class="bi <?php echo cat_icon($p['category_name']); ?>"></i> <?php echo e($p['category_name']); ?></span>
          <strong><?php echo e($p['title']); ?></strong>
          <small><?php echo reading_minutes($p['content']); ?> min read</small>
        </span>
      </a>
    <?php } ?>
  </div>
</section>

<!-- EXPLORE -->
<section class="block block-alt" id="explore">
  <div class="container">
    <p class="kicker reveal">Explore</p>
    <h2 class="block-title reveal">Find your next story</h2>
    <?php include "includes/explorer.php"; ?>
  </div>
</section>

<?php include "includes/footer.php"; ?>
