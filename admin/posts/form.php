<?php
// The form used by both add.php and edit.php.
// Needs: $cats (all categories), $form (the values to show), $button (button text)
?>
<form method="post" enctype="multipart/form-data" class="desk-card" id="postForm">
  <div class="row">
    <div class="col-md-8 mb-3">
      <label class="form-label">Title *</label>
      <input type="text" name="title" class="form-control" maxlength="150" value="<?php echo e($form['title']); ?>" required>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Category *</label>
      <select name="category_id" class="form-select" required>
        <option value="">Choose...</option>
        <?php foreach ($cats as $c) { ?>
          <option value="<?php echo $c['id']; ?>" <?php echo $c['id'] == $form['category_id'] ? "selected" : ""; ?>><?php echo e($c['name']); ?></option>
        <?php } ?>
      </select>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Story * <small class="text-muted">(leave a blank line between paragraphs)</small></label>
    <textarea name="content" rows="10" class="form-control" required><?php echo e($form['content']); ?></textarea>
  </div>
  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="published" <?php echo $form['status'] == "published" ? "selected" : ""; ?>>Published</option>
        <option value="draft" <?php echo $form['status'] == "draft" ? "selected" : ""; ?>>Draft (hidden from visitors)</option>
      </select>
    </div>
    <div class="col-md-8 mb-3">
      <label class="form-label">Featured image (jpg, png, webp, max 3MB)</label>
      <?php if (!empty($current_image)) { ?>
        <div class="mb-2">
          <img src="<?php echo e(image_path($current_image, $root)); ?>" class="image-preview" alt="Current image" style="display:block;">
          <small class="img-hint d-block mt-1">Current image. Leave the file box empty to keep it, or choose a new file to replace it.</small>
        </div>
      <?php } ?>
      <input type="file" name="image" id="imageInput" class="form-control" accept="image/*">
    </div>
  </div>
  <img id="imagePreview" class="image-preview" alt="Preview" style="display:none;">
  <button type="submit" class="btn-main"><?php echo e($button); ?></button>
</form>
