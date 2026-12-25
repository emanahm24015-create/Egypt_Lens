<?php
$base = "";
require_once "includes/db.php";
require_once "includes/functions.php";

// The id comes from the link: destination.php?id=3
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Only published stories are public
$stmt = $pdo->prepare("SELECT posts.*, categories.name AS category_name
                       FROM posts JOIN categories ON posts.category_id = categories.id
                       WHERE posts.id = ? AND posts.status = 'published'");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    $page_title = "Story not found";
    include "includes/header.php";
    echo "<main class='block page-top'><div class='container narrow'><h1 class='block-title'>Story not found</h1>";
    echo "<p class='lead-text'>This story does not exist, or it is not published yet.</p>";
    echo "<a class='btn-main' href='stories.php'>Back to all stories</a></div></main>";
    include "includes/footer.php";
    exit;
}

// Related stories: same category first, then the newest
$stmt = $pdo->prepare("SELECT posts.*, categories.name AS category_name
                       FROM posts JOIN categories ON posts.category_id = categories.id
                       WHERE posts.status = 'published' AND posts.id <> ?
                       ORDER BY (posts.category_id = ?) DESC, posts.created_at DESC
                       LIMIT 3");
$stmt->execute([$post['id'], $post['category_id']]);
$related = $stmt->fetchAll();

// Split the story into paragraphs (blank line between them)
$paragraphs = preg_split("/\r?\n\s*\r?\n/", trim($post['content']));

// Extra facts about this place (best time, how to get there, gallery photos)
require_once "includes/facts.php";
$facts = post_facts();
$fact = isset($facts[$post['id']]) ? $facts[$post['id']] : null;

$page_title = $post['title'] . " - Egypt Through Another Lens";
include "includes/header.php";
?>
<header class="story-hero" style="background-image: url('<?php echo e(image_path($post['image'], $base)); ?>');">
  <div class="story-hero-shade"></div>
  <div class="container story-hero-inner">
    <nav class="crumbs" aria-label="breadcrumb">
      <a href="index.php">Home</a> <i class="bi bi-chevron-right"></i>
      <a href="stories.php?cat=<?php echo $post['category_id']; ?>"><?php echo e($post['category_name']); ?></a>
    </nav>
    <span class="cat-tag cat-<?php echo cat_slug($post['category_name']); ?>"><i class="bi <?php echo cat_icon($post['category_name']); ?>"></i> <?php echo e($post['category_name']); ?></span>
    <h1><?php echo e($post['title']); ?></h1>
    <p class="story-meta">
      <span><i class="bi bi-calendar3"></i> <?php echo nice_date($post['created_at']); ?></span>
      <span><i class="bi bi-clock"></i> <?php echo reading_minutes($post['content']); ?> min read</span>
    </p>
  </div>
</header>

<main class="container article-wrap">
  <div class="article-grid">
    <div class="article-main">
      <div class="article-tools">
        <button type="button" class="tool-btn" id="fontDown" aria-label="Smaller text">A-</button>
        <button type="button" class="tool-btn" id="fontUp" aria-label="Bigger text">A+</button>
        <button type="button" class="tool-btn save-btn" data-id="<?php echo $post['id']; ?>"><i class="bi bi-bookmark"></i> Save</button>
        <button type="button" class="tool-btn" id="shareBtn"><i class="bi bi-link-45deg"></i> Share</button>
      </div>
      <article class="article-body" id="articleBody">
        <?php foreach ($paragraphs as $i => $para) { ?>
          <p class="<?php echo $i == 0 ? 'article-lead' : ''; ?>"><?php echo nl2br(e($para)); ?></p>
        <?php } ?>
      </article>
      <a href="stories.php" class="back-link"><i class="bi bi-arrow-left"></i> Back to all stories</a>
    </div>

    <?php if ($fact) { ?>
    <aside class="article-side">
      <div class="glance-card">
        <h3><i class="bi bi-info-circle"></i> At a glance</h3>
        <div class="glance-row">
          <i class="bi bi-calendar2-heart"></i>
          <div><strong>Best time to go</strong><p><?php echo e($fact['best']); ?></p></div>
        </div>
        <div class="glance-row">
          <i class="bi bi-signpost-2"></i>
          <div><strong>Getting there</strong><p><?php echo e($fact['getting']); ?></p></div>
        </div>
        <div class="glance-row">
          <i class="bi bi-stars"></i>
          <div><strong>Do not miss</strong><p><?php echo e($fact['miss']); ?></p></div>
        </div>
      </div>
    </aside>
    <?php } ?>
  </div>

  <?php if ($fact && count($fact['gallery']) > 0) { ?>
  <section class="gallery-block">
    <h2 class="block-title small">More views of <?php echo e($fact['place']); ?></h2>
    <div class="gallery-grid">
      <?php foreach ($fact['gallery'] as $g) { ?>
        <button type="button" class="gallery-item" data-full="<?php echo $base . 'uploads/' . e($g); ?>" aria-label="Open photo">
          <img src="<?php echo $base . 'uploads/' . e($g); ?>" alt="<?php echo e($fact['place']); ?>" loading="lazy">
          <span class="gallery-zoom"><i class="bi bi-zoom-in"></i></span>
        </button>
      <?php } ?>
    </div>
    <p class="gallery-credit">Photos: Wikimedia Commons, free licenses - see the Credits page.</p>
  </section>
  <?php } ?>
</main>

<?php if (count($related) > 0) { ?>
<section class="block block-alt">
  <div class="container">
    <h2 class="block-title small">Keep exploring</h2>
    <div class="results">
      <?php foreach ($related as $p) { story_card($p, $base); } ?>
    </div>
  </div>
</section>
<?php } ?>

<?php include "includes/footer.php"; ?>
