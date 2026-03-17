<h2>Edit Task</h2>
<form action="<?= base_url('tasks/saveUpdate/' . $task['id']) ?>" method="post">
  <?= csrf_field() ?>
  <input type="text" name="title" value="<?= esc($task['title']) ?>" required>
  <button type="submit">Save Changes</button>
  <a href="<?= base_url('tasks') ?>">Cancel</a>
</form>
