  <a href="<?= base_url('article/' . $featured['id']) ?>" class="card mb-5 p-3 text-decoration-none">
    <div class="row g-4 align-items-center">
      <div class="col-md-4">
        <?php if ($featured['image']): ?>
          <img src="<?= base_url('uploads/' . $featured['image']) ?>" class="img-fluid rounded">
        <?php endif; ?>
      </div>
      <div class="col-md-8">
        <h1 class="display-5 fw-bold"><?= $featured['title'] ?></h1>
      </div>
    </div>
  </a>

<h2 class="h4 mb-3">More stories</h2>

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
