<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Login</title></head>
<body>
<h1>Login</h1>

<?php if (! empty($error)): ?><p><?= esc($error) ?></p><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><p><?= esc(session()->getFlashdata('error')) ?></p><?php endif; ?>
<?php if (isset($validation)): ?><?= $validation->listErrors() ?><?php endif; ?>

<form method="post" action="<?= site_url('login') ?>">
    <?= csrf_field() ?>
    <p><label>Username<br><input type="text" name="username" value="<?= old('username') ?>" required></label></p>
    <p><label>Password<br><input type="password" name="password" required></label></p>
    <button type="submit">Log In</button>
</form>
<p><a href="<?= site_url('/') ?>">Back to Welcome</a></p>
</body>
</html>
