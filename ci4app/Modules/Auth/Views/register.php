<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
</head>

<body>
  <?php
  if (session()->getFlashdata('error')): ?>
    <ul>
      <?php
      foreach (session()->getFlashdata('error') as $err): ?>
        <li><?= esc($err) ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>


  <form action="/register" method="post">
    <?= csrf_field() ?>
    <input type="text" name="name" placeholder="Name" value="<?= old('name') ?>"><br>
    <input type="email" name="email" placeholder="Email" value="<?= old('email') ?>"><br>
    <input type="password" name="password" placeholder="Password"><br>
    <input type="password" name="password_confirmation" placeholder="Confirm Password"><br>
    <button type="submit">Register</button>
  </form>
  <p><a href="/login">Already have an account? Login here.</a></p>
</body>


</html>
