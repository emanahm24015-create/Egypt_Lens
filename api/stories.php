<?php
// Returns stories as JSON for the live search on the website.
// Example: api/stories.php?q=siwa&cat=1&sort=az
header("Content-Type: application/json; charset=utf-8");
require_once "../includes/db.php";
require_once "../includes/functions.php";

$q = isset($_GET['q']) ? trim($_GET['q']) : "";
$cat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$sort = isset($_GET['sort']) ? $_GET['sort'] : "new";
$ids = [];

// "ids" is the list of saved stories, for example ids=1,4,6
if (isset($_GET['ids']) && $_GET['ids'] != "") {
    foreach (explode(",", $_GET['ids']) as $id) {
        if ((int)$id > 0) { $ids[] = (int)$id; }
    }
    if (count($ids) == 0) { $ids = [0]; }
}

try {
    $rows = fetch_stories($pdo, $q, $cat, $sort, $ids);
    $items = [];
    foreach ($rows as $p) {
        $items[] = [
            "id" => (int)$p['id'],
            "title" => $p['title'],
            "intro" => intro($p['content']),
            "category" => $p['category_name'],
            "icon" => cat_icon($p['category_name']),
            "image" => image_path($p['image'], ""),
            "date" => nice_date($p['created_at']),
            "minutes" => reading_minutes($p['content'])
        ];
    }
    echo json_encode(["total" => count($items), "items" => $items]);
} catch (PDOException $ex) {
    http_response_code(500);
    echo json_encode(["total" => 0, "items" => [], "error" => "Database error"]);
}
