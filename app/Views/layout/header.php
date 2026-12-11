
<?php
$isLoggedIn = session()->get('user_id') !== null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($pageTitle ?? 'NewsNow') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="<?= site_url('/') ?>">
            NewsNow
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('/') ?>">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('category') ?>">Categories</a>
                </li>

            </ul>

            <form class="d-flex me-3"
                  action="<?= site_url('search') ?>"
                  method="get">

                <input class="form-control me-2"
                       type="search"
                       name="q"
                       placeholder="Search news">

                <button class="btn btn-outline-light" type="submit">
                    Search
                </button>

            </form>

            <?php if ($isLoggedIn): ?>

                <span class="text-white me-3">
                    Welcome, <?= esc(session()->get('fullname')) ?>!
                </span>

                <?php if (session()->get('role') === 'admin'): ?>
                    <a class="btn btn-outline-light me-2"
                       href="<?= site_url('admin') ?>">
                        Admin
                    </a>
                <?php endif; ?>

                <a class="btn btn-danger"
                   href="<?= site_url('logout') ?>">
                    Logout
                </a>

            <?php else: ?>

                <a class="btn btn-outline-light me-2"
                   href="<?= site_url('login') ?>">
                    Login
                </a>

                <a class="btn btn-primary"
                   href="<?= site_url('register') ?>">
                    Register
                </a>

            <?php endif; ?>

        </div>
    </div>
</nav>

<main class="container my-4">
