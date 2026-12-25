<?php
$adm = "../"; $root = "../../";
include __DIR__ . "/../auth.php";
require_once __DIR__ . "/../../includes/db.php";
require_once __DIR__ . "/../../includes/functions.php";
$page_title = "Edit category";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = "";

$stmt = $pdo->prepare("SELECT id, name FROM categories WHERE id = ?");
$stmt->execute([$id]);
$cat = $stmt->fetch();
if (!$cat) {
    include __DIR__ . "/../desk_header.php";
    echo "<h1 class='desk-title'>Category not found</h1><a href='index.php' class='read-link'>Back</a>";
    include __DIR__ . "/../desk_footer.php";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = trim($_POST['name']);
    $cat['name'] = $name;

    if ($name == "") {
        $message = "Please write a category name.";
    } elseif (strlen($name) > 100) {
        $message = "The name is too long (maximum 100 letters).";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
            $stmt->execute([$name, $id]);
            header("Location: index.php?updated=1");
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() == 23000) {
                $message = "Another category already has this name.";
            } else {
                $message = "Could not save: " . $ex->getMessage();
            }
        }
    }
}

// The page starts here. All redirects above happen before any HTML is sent.
include __DIR__ . "/../desk_header.php";
?>
<p class="kicker">Organise the stories</p>
<h1 class="desk-title">Edit category</h1>

<?php if ($message != "") { ?>
  <div class="alert alert-danger message-box"><?php echo e($message); ?></div>
<?php } ?>

<form method="post" action="edit.php?id=<?php echo $cat['id']; ?>" class="desk-card" style="max-width:520px;">
  <label class="form-label">Name</label>
  <input type="text" name="name" class="form-control mb-3" maxlength="100" value="<?php echo e($cat['name']); ?>" required>
  <button type="submit" class="btn-main">Save changes</button>
  <a href="index.php" class="btn-soft">Cancel</a>
</form>
<?php include __DIR__ . "/../desk_footer.php"; ?>
