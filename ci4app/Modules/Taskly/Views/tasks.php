<?php if (session()->getFlashdata('error')): ?>
  <div style="color: red;">
    <?= session()->getFlashdata('error') ?>
  </div>
<?php endif; ?>
<h1><?= $title ?></h1>

<h2>Add Tasks</h2>
<form action="<?= base_url('tasks/create') ?>" method="post">
  <input type="text" name="title" placeholder="Task title" required>
  <button type="submit">Add Task</button>
</form>
<ul>
  <?php foreach ($tasks as $task): ?>
    <li>
      <input type="checkbox" <?= $task['completed'] ? 'checked' : '' ?>>
      <?= $task['title'] ?>

      <a href="<?= base_url('tasks/delete/' . $task['id']) ?>" style="color: red; margin-left: 10px;"
        onclick="return confirm('Are you sure?')">Delete</a>


      <a href="<?= base_url('tasks/edit/' . $task['id']) ?>" style="color: blue; margin-left: 10px;">Edit</a>

    </li>
  <?php endforeach; ?>
</ul>
