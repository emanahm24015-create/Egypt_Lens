<?php
$adm = "../"; $root = "../../";
include __DIR__ . "/../auth.php";
require_once __DIR__ . "/../../includes/db.php";

// Delete only when the request comes from the delete button (POST)
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = (int)$_POST['id'];
    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$id]);
    }
}
header("Location: index.php?deleted=1");
exit;
