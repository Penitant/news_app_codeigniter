<ul class="nav nav-pills gap-2 mb-4">
  <li class="nav-item"><a class="nav-link <?= $active_id == 0 ? 'active' : '' ?>" href="<?= base_url('/') ?>">All</a></li>
  <li class="nav-item"><a class="nav-link <?= $active_id == 1 ? 'active' : '' ?>" href="<?= base_url('category/1') ?>">Math &amp; Computing</a></li>
  <li class="nav-item"><a class="nav-link <?= $active_id == 2 ? 'active' : '' ?>" href="<?= base_url('category/2') ?>">Crypto</a></li>
  <li class="nav-item"><a class="nav-link <?= $active_id == 3 ? 'active' : '' ?>" href="<?= base_url('category/3') ?>">Security</a></li>
  <li class="nav-item"><a class="nav-link <?= $active_id == 4 ? 'active' : '' ?>" href="<?= base_url('category/4') ?>">AI</a></li>
</ul>
