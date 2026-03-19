<?php if (session()->getFlashdata('error')): ?>
  <div style="color: red;">
    <?= esc(session()->getFlashdata('error')) ?>
  </div>
<?php endif; ?>
<?php if (session()->getFlashdata('success')): ?>
  <div style="color: green;">
    <?= esc(session()->getFlashdata('success')) ?>
  </div>
<?php endif; ?>
<h1><?= $title ?></h1>

<h2>Add Tasks</h2>
<form action="<?= base_url('tasks/create') ?>" method="post">
  <?= csrf_field() ?>
  <input type="text" name="title" placeholder="Task title" value="<?= old('title') ?>" required>
  <button type="submit">Add Task</button>
</form>
<ul>
  <?php foreach ($tasks as $task): ?>
    <li>
      <input type="checkbox" <?= $task['completed'] ? 'checked' : '' ?> disabled>
      <?= esc($task['title']) ?>

      <form action="<?= base_url('tasks/delete/' . $task['id']) ?>" method="post" style="display: inline;">
        <?= csrf_field() ?>
        <button type="submit" style="color: red; margin-left: 10px;" onclick="return confirm('Are you sure?')">
          Delete
        </button>
      </form>


      <a href="<?= base_url('tasks/edit/' . $task['id']) ?>" style="color: blue; margin-left: 10px;">Edit</a>

    </li>
  <?php endforeach; ?>
</ul>
