
<?= $this->include('layout/header', ['pageTitle' => 'Login']) ?>

<h2>Login</h2>

<?php if (session()->getFlashdata('success')): ?>
    <p class="text-success">
        <?= esc(session()->getFlashdata('success')) ?>
    </p>
<?php endif; ?>

<?php if (isset($error)): ?>
    <p class="text-danger"><?= esc($error) ?></p>
<?php endif; ?>

<?php if (isset($validation)): ?>
    <div class="text-danger">
        <?= $validation->listErrors() ?>
    </div>
<?php endif; ?>

<form action="<?= site_url('login') ?>" method="post">

    <?= csrf_field() ?>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <p>
<a href="<?= site_url('forgot-password') ?>">
        Forgot Password?
    </a>
</p>

    <button type="submit" class="btn btn-primary">Login</button>

</form>

<p class="mt-3">
    Don't have an account?
    <a href="<?= site_url('register') ?>">Register here</a>
</p>

<?= $this->include('layout/footer') ?>
