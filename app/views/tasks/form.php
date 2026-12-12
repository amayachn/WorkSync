
<?php
$task = $task ?? [];

$isEditing = !empty($task['id']);

$title = $task['title'] ?? '';
$description = $task['description'] ?? '';
$priority = $task['priority'] ?? 'Medium';
$status = $task['status'] ?? 'Pending';
$dueDate = $task['due_date'] ?? '';
?>

<section class="task-form-page">
    <div class="page-heading">
        <div>
            <h1><?= $isEditing ? 'Edit Task' : 'Create New Task' ?></h1>
            <p>
                <?= $isEditing
                    ? 'Update the details of your task.'
                    : 'Fill in the details to add a new task.' ?>
            </p>
        </div>

        <a href="index.php?page=tasks" class="btn btn-secondary">
            Back to Tasks
        </a>
    </div>

    <div class="form-container">
        <form action="index.php?page=<?= $isEditing ? 'update' : 'store' ?>"
              method="POST">

            <?php if ($isEditing): ?>
                <input type="hidden" name="id"
                       value="<?= (int) $task['id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="title">Task Title</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= htmlspecialchars($title) ?>"
                    placeholder="Enter task title"
                    maxlength="150"
                    required
                >
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Describe your task..."
                ><?= htmlspecialchars($description) ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="priority">Priority</label>
                    <select id="priority" name="priority" required>
                        <option value="Low"
                            <?= $priority === 'Low' ? 'selected' : '' ?>>
                            Low
                        </option>

                        <option value="Medium"
                            <?= $priority === 'Medium' ? 'selected' : '' ?>>
                            Medium
                        </option>

                        <option value="High"
                            <?= $priority === 'High' ? 'selected' : '' ?>>
                            High
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Pending"
                            <?= $status === 'Pending' ? 'selected' : '' ?>>
                            Pending
                        </option>

                        <option value="In Progress"
                            <?= $status === 'In Progress' ? 'selected' : '' ?>>
                            In Progress
                        </option>

                        <option value="Completed"
                            <?= $status === 'Completed' ? 'selected' : '' ?>>
                            Completed
                        </option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="due_date">Due Date</label>
                <input
                    type="date"
                    id="due_date"
                    name="due_date"
                    value="<?= htmlspecialchars($dueDate) ?>"
                >
            </div>

            <div class="form-actions">
                <a href="index.php?page=tasks" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    <?= $isEditing ? 'Update Task' : 'Save Task' ?>
                </button>
            </div>

        </form>
    </div>
</section>
