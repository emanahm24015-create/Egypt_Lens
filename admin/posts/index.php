<?php
$adm = "../"; $root = "../../";
include __DIR__ . "/../auth.php";
$page_title = "All destinations";
include __DIR__ . "/../desk_header.php";

// Filters: ?status=draft and ?q=word
$status = isset($_GET['status']) ? $_GET['status'] : "";
$q = isset($_GET['q']) ? trim($_GET['q']) : "";

$sql = "SELECT posts.id, posts.title, posts.status, posts.created_at, categories.name AS category_name
        FROM posts JOIN categories ON posts.category_id = categories.id
        WHERE 1 = 1";
$params = [];
if ($status == "published" || $status == "draft") {
    $sql .= " AND posts.status = ?";
    $params[] = $status;
}
if ($q != "") {
    $sql .= " AND posts.title LIKE ?";
    $params[] = "%$q%";
}
$sql .= " ORDER BY posts.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();
?>
<p class="kicker">Every story in the archive</p>
<h1 class="desk-title">All destinations</h1>

<?php if (isset($_GET['deleted'])) { ?>
  <div class="alert alert-success message-box">Destination deleted.</div>
<?php } ?>
<?php if (isset($_GET['updated'])) { ?>
  <div class="alert alert-success message-box">Destination updated.</div>
<?php } ?>
<?php if (isset($_GET['added'])) { ?>
  <div class="alert alert-success message-box">Destination saved.</div>
<?php } ?>

<form method="get" class="filter-bar mb-4">
  <select name="status" class="form-select">
    <option value="">All statuses</option>
    <option value="published" <?php echo $status == "published" ? "selected" : ""; ?>>Published</option>
    <option value="draft" <?php echo $status == "draft" ? "selected" : ""; ?>>Draft</option>
  </select>
  <input type="search" name="q" class="form-control" placeholder="Search by title" value="<?php echo e($q); ?>">
  <button type="submit" class="btn-main">Filter</button>
</form>

<div class="table-responsive">
  <table class="table desk-table">
    <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if (count($posts) == 0) { ?>
        <tr><td colspan="6">No destinations found.</td></tr>
      <?php } ?>
      <?php foreach ($posts as $p) { ?>
        <tr>
          <td><?php echo $p['id']; ?></td>
          <td><?php echo e($p['title']); ?></td>
          <td><?php echo e($p['category_name']); ?></td>
          <td><span class="status status-<?php echo $p['status']; ?>"><?php echo $p['status']; ?></span></td>
          <td><?php echo nice_date($p['created_at']); ?></td>
          <td class="actions">
            <?php if ($p['status'] == "published") { ?>
              <a href="<?php echo $root; ?>destination.php?id=<?php echo $p['id']; ?>" target="_blank" class="btn-soft sm">View</a>
            <?php } ?>
            <a href="edit.php?id=<?php echo $p['id']; ?>" class="btn-soft sm">Edit</a>
            <form method="post" action="delete.php" class="d-inline delete-form" data-title="Delete this destination?" data-msg="This cannot be undone.">
              <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
              <button type="submit" class="btn-danger-soft sm">Delete</button>
            </form>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . "/../desk_footer.php"; ?>
