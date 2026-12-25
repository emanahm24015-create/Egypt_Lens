<?php
$adm = "../"; $root = "../../";
include __DIR__ . "/../auth.php";
require_once __DIR__ . "/../../includes/db.php";

// Delete only when the request comes from the delete button (POST).
// The posts in this category are deleted too (foreign key ON DELETE CASCADE).
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = (int)$_POST['id'];
    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
    }
}
header("Location: index.php?deleted=1");
exit;
