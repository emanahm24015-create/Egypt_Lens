<?php
$adm = "../"; $root = "../../";
include __DIR__ . "/../auth.php";
require_once __DIR__ . "/../../includes/db.php";
require_once __DIR__ . "/../../includes/functions.php";
$page_title = "Edit destination";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = "";
$ok = false;

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) {
    include __DIR__ . "/../desk_header.php";
    echo "<h1 class='desk-title'>Destination not found</h1><a href='index.php' class='read-link'>Back</a>";
    include __DIR__ . "/../desk_footer.php";
    exit;
}

$cats = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
$form = ["title" => $post['title'], "content" => $post['content'], "category_id" => $post['category_id'], "status" => $post['status']];

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $form["title"] = trim($_POST['title']);
    $form["content"] = trim($_POST['content']);
    $form["category_id"] = (int)$_POST['category_id'];
    $form["status"] = ($_POST['status'] == "draft") ? "draft" : "published";

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE id = ?");
    $stmt->execute([$form["category_id"]]);
    $category_exists = $stmt->fetchColumn() > 0;

    if ($form["title"] == "" || $form["content"] == "") {
        $message = "Please write a title and a story.";
    } elseif (!$category_exists) {
        $message = "Please choose a category.";
    } else {
        list($image, $error) = save_image(isset($_FILES['image']) ? $_FILES['image'] : null);
        if ($error != "") {
            $message = $error;
        } else {
            // Keep the old image if no new one was uploaded
            if ($image == "") {
                $image = $post['image'];
            }
            $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, category_id = ?, status = ?, image = ? WHERE id = ?");
            $stmt->execute([$form["title"], $form["content"], $form["category_id"], $form["status"], $image, $id]);
            // Go back to the list of all destinations (before any HTML is sent)
            header("Location: index.php?updated=1");
            exit;
        }
    }
}
$button = "Save changes";
$current_image = $post['image'];
include __DIR__ . "/../desk_header.php";
?>
<p class="kicker">Edit a story</p>
<h1 class="desk-title">Edit destination</h1>

<?php if ($message != "") { ?>
  <div class="alert <?php echo $ok ? 'alert-success' : 'alert-danger'; ?> message-box"><?php echo e($message); ?></div>
<?php } ?>

<?php include __DIR__ . "/form.php"; ?>
<?php include __DIR__ . "/../desk_footer.php"; ?>
