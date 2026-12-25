<?php
$adm = "../"; $root = "../../";
include __DIR__ . "/../auth.php";
$page_title = "Categories";
include __DIR__ . "/../desk_header.php";

$message = "";
$ok = false;

// Messages that come back from edit.php and delete.php
if (isset($_GET['updated'])) { $message = "Category updated."; $ok = true; }
if (isset($_GET['deleted'])) { $message = "Category deleted."; $ok = true; }

// Add a new category
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = trim($_POST['name']);

    if ($name == "") {
        $message = "Please write a category name.";
    } elseif (strlen($name) > 100) {
        $message = "The name is too long (maximum 100 letters).";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->execute([$name]);
            $message = "Category added.";
            $ok = true;
        } catch (PDOException $ex) {
            // The name column is UNIQUE, so a duplicate name gives an error
            $message = "This category already exists.";
        }
    }
}

// Show all categories with the number of destinations inside
$list = $pdo->query("SELECT categories.id, categories.name, categories.created_at, COUNT(posts.id) AS total
                     FROM categories LEFT JOIN posts ON posts.category_id = categories.id
                     GROUP BY categories.id, categories.name, categories.created_at
                     ORDER BY categories.id")->fetchAll();
?>
<p class="kicker">Organise the stories</p>
<h1 class="desk-title">Categories</h1>

<?php if ($message != "") { ?>
  <div class="alert <?php echo $ok ? 'alert-success' : 'alert-danger'; ?> message-box"><?php echo e($message); ?></div>
<?php } ?>

<div class="row g-4">
  <div class="col-lg-4">
    <form method="post" action="index.php" class="desk-card">
      <h2 class="desk-sub">Add a category</h2>
      <label class="form-label">Name</label>
      <input type="text" name="name" class="form-control mb-3" maxlength="100" required>
      <button type="submit" class="btn-main">Add category</button>
    </form>
  </div>
  <div class="col-lg-8">
    <div class="table-responsive">
      <table class="table desk-table">
        <thead><tr><th>#</th><th>Name</th><th>Destinations</th><th>Created</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($list as $c) { ?>
            <tr>
              <td><?php echo $c['id']; ?></td>
              <td><?php echo e($c['name']); ?></td>
              <td><?php echo $c['total']; ?></td>
              <td><?php echo nice_date($c['created_at']); ?></td>
              <td>
                <a href="edit.php?id=<?php echo $c['id']; ?>" class="btn-soft btn-sm">Edit</a>
                <form method="post" action="delete.php" class="d-inline delete-form" data-title="Delete this category?" data-msg="All destinations inside it will be deleted too. This cannot be undone." onsubmit="return confirm('Delete this category? All destinations inside it will be deleted too.');">
                  <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                  <button type="submit" class="btn-soft btn-sm">Delete</button>
                </form>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include __DIR__ . "/../desk_footer.php"; ?>
