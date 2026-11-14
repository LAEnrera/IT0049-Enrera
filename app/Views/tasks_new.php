<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>New Task</title></head>
<body>
<h1>New Task</h1>
<?php if (isset($validation)): ?><?= $validation->listErrors() ?><?php endif; ?>
<form method="post" action="<?= site_url('tasks/create') ?>">
    <?= csrf_field() ?>
    <p><label>Title<br><input type="text" name="title" value="<?= old('title') ?>" maxlength="150" required></label></p>
    <p><label>Status<br><select name="status"><option value="pending">Pending</option><option value="completed">Completed</option></select></label></p>
    <p><label>Task Date<br><input type="date" name="task_date" value="<?= old('task_date') ?>" required></label></p>
    <button type="submit">Create Task</button>
</form>
<p><a href="<?= site_url('tasks') ?>">Cancel</a></p>
</body>
</html>
