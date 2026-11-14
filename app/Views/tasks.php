<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Tasks</title>
</head>
<body>

<nav>
    <a href="<?= site_url('/') ?>">Today</a> |
    <a href="<?= site_url('tasks') ?>">All Tasks</a> |
    <a href="<?= site_url('profile') ?>">Profile</a> |
    <a href="<?= site_url('about') ?>">About</a> |
    <?php if (session()->get('isLoggedIn')): ?>
        <a href="<?= site_url('tasks/new') ?>">New Task</a> |
        <a href="<?= site_url('logout') ?>">Logout</a>
    <?php else: ?>
        <a href="<?= site_url('login') ?>">Login</a>
    <?php endif; ?>
</nav>

<h1>Complete Task List</h1>
<?php if (session()->getFlashdata('success')): ?><p><?= esc(session()->getFlashdata('success')) ?></p><?php endif; ?>

<table border="1" cellpadding="8">
    <tr>
        <th>Title</th>
        <th>Status</th>
        <th>Task Date</th>
        <th>Created At</th>
        <?php if (session()->get('isLoggedIn')): ?><th>Actions</th><?php endif; ?>
    </tr>

    <?php foreach ($tasks as $task): ?>
        <tr>
            <td><?= esc($task['title']) ?></td>
            <td><?= esc($task['status']) ?></td>
            <td><?= esc($task['task_date']) ?></td>
            <td><?= esc($task['created_at']) ?></td>
            <?php if (session()->get('isLoggedIn')): ?>
                <td>
                    <a href="<?= site_url('tasks/edit/' . $task['id']) ?>">Edit</a>
                    <form method="post" action="<?= site_url('tasks/delete/' . $task['id']) ?>" style="display:inline">
                        <?= csrf_field() ?>
                        <button type="submit">Delete</button>
                    </form>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
