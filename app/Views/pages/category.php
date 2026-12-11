<div class="row row-cols-1 row-cols-md-3 g-4">
  <?php foreach ($articles as $article): ?>
    <div class="col">
      <a href="<?= base_url('article/' . $article['id']) ?>" class="card h-100 text-decoration-none">
        <?php if ($article['image']): ?>
          <div class="ratio ratio-16x9">
            <img src="<?= base_url('uploads/' . $article['image']) ?>" class="card-img-top object-fit-cover">
          </div>
        <?php else: ?>
          <div class="ratio ratio-16x9 bg-secondary-subtle rounded-top"></div>
        <?php endif; ?>
        <div class="card-body">
          <h5 class="card-title"><?= $article['title'] ?></h5>
        </div>
      </a>
    </div>
  <?php endforeach; ?>
</div>
