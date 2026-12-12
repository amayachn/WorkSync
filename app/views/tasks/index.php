
<?php
$tasks = $tasks ?? [];
?>

<section class="tasks-page">
    <div class="page-heading">
        <div>
            <h1>My Tasks</h1>
            <p>Manage and track all your tasks.</p>
        </div>

        <a href="index.php?page=create" class="btn btn-primary">
            + Add New Task
        </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="table-container">
        <table class="tasks-table">
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($tasks)): ?>
                    <tr>
                        <td colspan="5" class="empty-state">
                            No tasks yet. Add your first task!
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td>
                                <strong>
                                    <?= htmlspecialchars($task['title']) ?>
                                </strong>

                                <p class="task-description">
                                    <?= htmlspecialchars($task['description'] ?? '') ?>
                                </p>
                            </td>

                            <td>
                                <span class="priority-badge">
                                    <?= htmlspecialchars($task['priority']) ?>
                                </span>
                            </td>

                            <td>
                                <span class="status-badge">
                                    <?= htmlspecialchars($task['status']) ?>
                                </span>
                            </td>

                            <td>
                                <?= $task['due_date']
                                    ? htmlspecialchars($task['due_date'])
                                    : 'No deadline' ?>
                            </td>

                            <td class="action-buttons">
                                <a href="index.php?page=edit&id=<?= (int) $task['id'] ?>"
                                   class="btn btn-small btn-secondary">
                                    Edit
                                </a>

                                <form action="index.php?page=delete"
                                      method="POST"
                                      >

                                    <input type="hidden" name="id"
                                           value="<?= (int) $task['id'] ?>">

                                    <button type="submit"
                                            class="btn btn-small btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
