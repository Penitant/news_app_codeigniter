<div class="d-flex justify-content-between mb-3">
  <h2>Articles</h2>
  <a href="<?= base_url('admin/create') ?>" class="btn btn-warning">+ Add Article</a>
</div>

<table class="table table-bordered bg-white">
  <tr>
    <th>ID</th>
    <th>Title</th>
    <th>Actions</th>
  </tr>
  <?php foreach ($articles as $article): ?>
    <tr>
      <td><?= $article['id'] ?></td>
      <td><?= $article['title'] ?></td>
      <td>
        <a href="<?= base_url('admin/edit/' . $article['id']) ?>" class="btn btn-sm btn-outline-dark">Edit</a>
        <a href="<?= base_url('admin/delete/' . $article['id']) ?>" class="btn btn-sm btn-outline-danger"
           onclick="return confirm('Delete this article?')">Delete</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
