<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card p-4">
      <h2 class="mb-3">Sign Up</h2>

      <form action="<?= base_url('login') ?>" method="post">
        <input type="text" name="name" class="form-control mb-3" placeholder="Name" required>
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <input type="password" name="confirm" class="form-control mb-3" placeholder="Confirm Password" required>

        <button class="btn btn-warning w-100">Create Account</button>
      </form>

      <p class="mt-3 mb-0">Already have an account? <a href="<?= base_url('login') ?>">Login</a></p>
    </div>
  </div>
</div>
