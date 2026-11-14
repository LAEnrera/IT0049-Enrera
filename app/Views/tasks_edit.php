<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Edit Task</title></head>
<body>
<h1>Edit Task</h1>
<?php if (isset($validation)): ?><?= $validation->listErrors() ?><?php endif; ?>
<form method="post" action="<?= site_url('tasks/update/' . $task['id']) ?>">
    <?= csrf_field() ?>
    <p><label>Title<br><input type="text" name="title" value="<?= esc($task['title']) ?>" maxlength="150" required></label></p>
    <p><label>Status<br><select name="status">
        <option value="pending" <?= $task['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
        <option value="completed" <?= $task['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
    </select></label></p>
    <p><label>Task Date<br><input type="date" name="task_date" value="<?= esc($task['task_date']) ?>" required></label></p>
    <button type="submit">Update Task</button>
</form>
<p><a href="<?= site_url('tasks') ?>">Cancel</a></p>
</body>
</html>
