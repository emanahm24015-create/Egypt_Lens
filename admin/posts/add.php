<?php
$adm = "../"; $root = "../../";
include __DIR__ . "/../auth.php";
require_once __DIR__ . "/../../includes/db.php";
require_once __DIR__ . "/../../includes/functions.php";
$page_title = "New destination";

$message = "";
$ok = false;
$cats = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
$form = ["title" => "", "content" => "", "category_id" => 0, "status" => "published"];

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $form["title"] = trim($_POST['title']);
    $form["content"] = trim($_POST['content']);
    $form["category_id"] = (int)$_POST['category_id'];
    $form["status"] = ($_POST['status'] == "draft") ? "draft" : "published";

    // Check that the category really exists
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
            try {
                $stmt = $pdo->prepare("INSERT INTO posts (title, content, category_id, status, image)
                                       VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$form["title"], $form["content"], $form["category_id"], $form["status"], $image == "" ? null : $image]);
                header("Location: index.php?added=1");
                exit;
            } catch (PDOException $ex) {
                $message = "Could not save the destination.";
            }
        }
    }
}
$button = "Save destination";
include __DIR__ . "/../desk_header.php";
?>
<p class="kicker">Write a new story</p>
<h1 class="desk-title">New destination</h1>

<?php if ($message != "") { ?>
  <div class="alert <?php echo $ok ? 'alert-success' : 'alert-danger'; ?> message-box"><?php echo e($message); ?></div>
<?php } ?>

<?php include __DIR__ . "/form.php"; ?>
<?php include __DIR__ . "/../desk_footer.php"; ?>
