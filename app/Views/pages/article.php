<div class="row">
  <article class="col-lg-8">
    <h1 class="fw-bold"><?= $article['title'] ?></h1>
    <p class="text-secondary"><?= $article['created_at'] ?></p>
    <?php if ($article['image']): ?>
      <img src="<?= base_url('uploads/' . $article['image']) ?>" class="img-fluid rounded mb-4">
    <?php endif; ?>
    <p><?= nl2br($article['body']) ?></p>
  </article>
</div>
