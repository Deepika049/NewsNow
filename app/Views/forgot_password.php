
<?= $this->include('layout/header', ['pageTitle' => 'Forgot Password']) ?>

<div class="form-box">

    <h2>Forgot Password?</h2>

    <p>Enter your registered email and choose a new password.</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= esc($error) ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('reset-password') ?>" method="post">

        <?= csrf_field() ?>

        <div class="mb-3">
            <label>Email Address</label>
            <input type="email" name="email"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>New Password</label>
            <input type="password" name="password"
                   class="form-control" required minlength="6">
        </div>

        <div class="mb-3">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password"
                   class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Reset Password
        </button>

    </form>

    <p class="mt-3">
        <a href="<?= site_url('login') ?>">Back to Login</a>
    </p>

</div>

<?= $this->include('layout/footer') ?>
