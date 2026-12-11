<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ducky</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-md bg-white border-bottom">
    <div class="container">
      <a class="navbar-brand" href="<?= base_url('/') ?>"><img src="<?= base_url('images/logo.png') ?>" alt="Ducky" height="40"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <form class="d-flex flex-grow-1 mx-md-4 my-2 my-md-0" action="<?= base_url('search') ?>">
          <input class="form-control rounded-pill me-2" type="search" name="q" placeholder="Search Ducky...">
          <button class="btn btn-warning rounded-pill" type="submit">Explore</button>
        </form>
        <a class="btn btn-dark rounded-pill" href="<?= base_url('login') ?>">Login</a>
      </div>
    </div>
  </nav>

  <main class="container my-4">
