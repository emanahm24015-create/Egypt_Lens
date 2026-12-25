<?php
// The live explorer: search box, category chips, sort, view switch, and the cards.
// Needs: $base, $pdo, $start_cat (category id to start with), $start_saved (true/false)
$chips = $pdo->query("SELECT categories.id, categories.name, COUNT(posts.id) AS total
                      FROM categories
                      LEFT JOIN posts ON posts.category_id = categories.id AND posts.status = 'published'
                      GROUP BY categories.id, categories.name
                      ORDER BY categories.name")->fetchAll();
$all_total = 0;
foreach ($chips as $c) { $all_total += $c['total']; }

// First load: PHP prints the cards, so the page also works without JavaScript
$first = $start_saved ? [] : fetch_stories($pdo, "", $start_cat, "new");
?>
<div class="explorer" id="explorer" data-base="<?php echo $base; ?>" data-cat="<?php echo (int)$start_cat; ?>" data-saved="<?php echo $start_saved ? 1 : 0; ?>">
  <div class="explorer-top">
    <label class="search-box">
      <i class="bi bi-search"></i>
      <input type="search" id="searchInput" placeholder="Search stories, places, experiences...  (press / to focus)" autocomplete="off">
    </label>
    <div class="explorer-tools">
      <select id="sortSelect" class="form-select sort-select" aria-label="Sort stories">
        <option value="new">Newest first</option>
        <option value="old">Oldest first</option>
        <option value="az">Title A to Z</option>
      </select>
    </div>
  </div>

  <div class="chips" id="chips">
    <button type="button" class="chip" data-cat="0">All <span><?php echo $all_total; ?></span></button>
    <?php foreach ($chips as $c) { ?>
      <button type="button" class="chip cat-<?php echo cat_slug($c['name']); ?>" data-cat="<?php echo $c['id']; ?>"><i class="bi <?php echo cat_icon($c['name']); ?>"></i> <?php echo e($c['name']); ?> <span><?php echo $c['total']; ?></span></button>
    <?php } ?>
    <button type="button" class="chip chip-saved" data-cat="saved"><i class="bi bi-bookmark-heart"></i> Saved <span id="chipSaved">0</span></button>
  </div>

  <p class="result-count"><span id="resultCount"><?php echo count($first); ?></span> stories</p>

  <div class="results" id="results">
    <?php foreach ($first as $p) { story_card($p, $base); } ?>
  </div>

  <div class="empty-state" id="emptyState" style="display:none;">
    <i class="bi bi-compass"></i>
    <h3>No stories found</h3>
    <p>Try another word, or pick another experience.</p>
    <button type="button" class="btn-main" id="resetBtn">Reset filters</button>
  </div>
</div>
