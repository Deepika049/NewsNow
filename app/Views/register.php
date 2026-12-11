
<?= $this->include('layout/header', ['pageTitle' => 'Register']) ?>

<h2>Register</h2>

<?php if (isset($validation)): ?>
    <div class="text-danger">
        <?= $validation->listErrors() ?>
    </div>
<?php endif; ?>

<form action="<?= site_url('register') ?>" method="post">

    <?= csrf_field() ?>

    <div class="mb-3">
        <label>Full Name</label>
        <input type="text" name="fullname" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Confirm Password</label>
        <input type="password" name="confirm_password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Register</button>

</form>

<p class="mt-3">
    Already have an account?
    <a href="<?= site_url('login') ?>">Login here</a>
</p>

<?= $this->include('layout/footer') ?>
