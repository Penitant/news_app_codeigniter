<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card p-4">
  <h2 class="mb-3"><?= $id ? 'Edit' : 'Add' ?> Article</h2>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control mb-3" value="<?= $article['title'] ?>">

    <label class="form-label">Category</label>
    <select name="category_id" class="form-select mb-3">
      <option value="1" <?= $article['category_id'] == 1 ? 'selected' : '' ?>>Math &amp; Computing</option>
      <option value="2" <?= $article['category_id'] == 2 ? 'selected' : '' ?>>Crypto</option>
      <option value="3" <?= $article['category_id'] == 3 ? 'selected' : '' ?>>Security</option>
      <option value="4" <?= $article['category_id'] == 4 ? 'selected' : '' ?>>AI</option>
    </select>

    <label class="form-label">Content</label>
    <textarea name="body" rows="8" class="form-control mb-3"><?= $article['body'] ?></textarea>

    <label class="form-label">Image</label>
    <input type="file" name="image" accept="image/*" class="form-control mb-3">

    <button class="btn btn-warning">Save</button>
    <a href="<?= base_url('admin') ?>" class="btn btn-outline-secondary">Cancel</a>
  </form>
    </div>
  </div>
</div>
