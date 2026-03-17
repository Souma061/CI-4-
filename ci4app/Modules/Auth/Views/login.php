<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
</head>

<body>
  <?php
  if (session()->getFlashdata('success')): ?>
    <p><?= esc(session()->getFlashdata('success')) ?></p>
  <?php endif; ?>

  <?php if (session()->getFlashdata('error')): ?>
    <p><?= esc(session()->getFlashdata('error')) ?></p>
  <?php endif; ?>

  <?php if (session()->getFlashdata('errors')): ?>
    <ul>
      <?php foreach (session()->getFlashdata('errors') as $err): ?>
        <li><?= esc($err) ?></li>
      <?php endforeach; ?>

    </ul>
  <?php endif; ?>

  <form action="/login" method="post">
    <?= csrf_field() ?>
    <input type="email" name="email" placeholder="Email" value="<?= old('email') ?>"><br>
    <input type="password" name="password" placeholder="Password"><br>
    <button type="submit">Login</button>

  </form>
  <p><a href="/register">Don't have an account? Register here</a></p>
</body>

</html>
