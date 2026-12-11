<h2 class="h4 mb-3">Results for "<?= esc($q) ?>"</h2>

<div class="list-group">
  <?php foreach ($articles as $article): ?>
    <a href="<?= base_url('article/' . $article['id']) ?>" class="list-group-item list-group-item-action">
      <?= $article['title'] ?>
    </a>
  <?php endforeach; ?>
</div>
