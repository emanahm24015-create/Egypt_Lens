<?php
// Small helper functions used in many pages

// Escape text before printing it (protects from XSS)
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// Full image path for a post. If the post has no image, use default.jpg
function image_path($image, $base) {
    if ($image == "" || !file_exists(__DIR__ . "/../uploads/" . $image)) {
        $image = "default.jpg";
    }
    return $base . "uploads/" . $image;
}

// The short intro of a story = the first paragraph, cut to $length characters
function intro($content, $length = 130) {
    $parts = explode("\n", trim($content));
    $first = trim($parts[0]);
    if (strlen($first) > $length) {
        $first = substr($first, 0, $length);
        $first = substr($first, 0, strrpos($first, " ")) . "...";
    }
    return $first;
}

// Reading time in minutes (about 200 words per minute)
function reading_minutes($content) {
    $words = str_word_count(strip_tags($content));
    return max(1, (int)ceil($words / 200));
}

// Nice date, for example: 14 Nov 2026
function nice_date($date) {
    return date("j M Y", strtotime($date));
}

// An icon for each category (Bootstrap Icons name)
function cat_slug($name) {
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', trim($name)));
    return trim($slug, '-');
}

function cat_icon($name) {
    $icons = [
        "Hidden Places" => "bi-compass",
        "Historical Places" => "bi-bank",
        "Nature" => "bi-tree",
        "Beaches" => "bi-water",
        "Culture" => "bi-buildings"
    ];
    return isset($icons[$name]) ? $icons[$name] : "bi-geo-alt";
}

// Get published stories. Used by the pages AND by api/stories.php
// $q = search word, $cat = category id (0 = all), $sort = new / old / az, $ids = list of ids (for "Saved")
function fetch_stories($pdo, $q = "", $cat = 0, $sort = "new", $ids = []) {
    $sql = "SELECT posts.*, categories.name AS category_name
            FROM posts JOIN categories ON posts.category_id = categories.id
            WHERE posts.status = 'published'";
    $params = [];

    if ($cat > 0) {
        $sql .= " AND posts.category_id = ?";
        $params[] = $cat;
    }
    if ($q != "") {
        $sql .= " AND (posts.title LIKE ? OR posts.content LIKE ? OR categories.name LIKE ?)";
        $params[] = "%$q%";
        $params[] = "%$q%";
        $params[] = "%$q%";
    }
    if (count($ids) > 0) {
        $marks = implode(",", array_fill(0, count($ids), "?"));
        $sql .= " AND posts.id IN ($marks)";
        foreach ($ids as $id) { $params[] = $id; }
    }

    if ($sort == "old") {
        $sql .= " ORDER BY posts.created_at ASC";
    } elseif ($sort == "az") {
        $sql .= " ORDER BY posts.title ASC";
    } else {
        $sql .= " ORDER BY posts.created_at DESC";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Print one story card (the JavaScript in assets/js/script.js builds the same HTML)
function story_card($p, $base) {
    $img = image_path($p['image'], $base);
    $link = $base . "destination.php?id=" . $p['id'];
    ?>
    <article class="story-card reveal cat-<?php echo cat_slug($p['category_name']); ?>" data-id="<?php echo $p['id']; ?>">
      <a class="card-media" href="<?php echo $link; ?>">
        <img src="<?php echo e($img); ?>" alt="<?php echo e($p['title']); ?>" loading="lazy">
        <span class="cat-tag"><i class="bi <?php echo cat_icon($p['category_name']); ?>"></i> <?php echo e($p['category_name']); ?></span>
      </a>
      <button type="button" class="save-btn" data-id="<?php echo $p['id']; ?>" aria-label="Save this story"><i class="bi bi-bookmark"></i></button>
      <div class="card-text">
        <h3><a href="<?php echo $link; ?>"><?php echo e($p['title']); ?></a></h3>
        <p><?php echo e(intro($p['content'])); ?></p>
        <div class="card-meta">
          <span><i class="bi bi-calendar3"></i> <?php echo nice_date($p['created_at']); ?></span>
          <span><i class="bi bi-clock"></i> <?php echo reading_minutes($p['content']); ?> min</span>
          <a href="<?php echo $link; ?>" class="go">Read <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
    </article>
    <?php
}

// Save an uploaded image safely.
// Returns an array: [file name or "", error message or ""]
function save_image($file) {
    // No file chosen is fine, the image is optional
    if (!isset($file) || $file['error'] == UPLOAD_ERR_NO_FILE) {
        return ["", ""];
    }
    if ($file['error'] != UPLOAD_ERR_OK) {
        return ["", "The image could not be uploaded."];
    }
    if ($file['size'] > 3 * 1024 * 1024) {
        return ["", "The image must be smaller than 3MB."];
    }

    // Check the real file type, not only the name
    $info = @getimagesize($file['tmp_name']);
    $types = [IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png", IMAGETYPE_WEBP => "webp"];
    if ($info === false || !isset($types[$info[2]])) {
        return ["", "Only jpg, png or webp images are allowed."];
    }

    // Make our own random file name
    $name = "story_" . time() . "_" . rand(1000, 9999) . "." . $types[$info[2]];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . "/../uploads/" . $name)) {
        return ["", "Could not save the image. Check the uploads folder."];
    }
    return [$name, ""];
}
