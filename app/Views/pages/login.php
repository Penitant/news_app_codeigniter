<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card p-4">
      <h2 class="mb-3">Login</h2>

      <form action="<?= base_url('admin') ?>" method="post">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control mb-3" required>

        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control mb-3" required>

        <button class="btn btn-warning w-100">Login</button>
      </form>

      <p class="mt-3 mb-1 text-primary">Forgot password?</p>
      <p class="mb-0">No account? <a href="<?= base_url('signup') ?>">Sign up</a></p>
    </div>
  </div>
</div>
