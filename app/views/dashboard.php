
<?php
$stats = $stats ?? [
    'total' => 0,
    'pending' => 0,
    'in_progress' => 0,
    'completed' => 0
];
?>

<section class="dashboard">
    <div class="page-heading">
        <div>
            <h1>Dashboard</h1>
            <p>Welcome to WorkSync. Here's your task overview.</p>
        </div>

        <a href="index.php?page=create" class="btn btn-primary">
            + Add New Task
        </a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-label">Total Tasks</span>
            <h2><?= (int) $stats['total'] ?></h2>
        </div>

        <div class="stat-card">
            <span class="stat-label">Pending</span>
            <h2><?= (int) $stats['pending'] ?></h2>
        </div>

        <div class="stat-card">
            <span class="stat-label">In Progress</span>
            <h2><?= (int) $stats['in_progress'] ?></h2>
        </div>

        <div class="stat-card">
            <span class="stat-label">Completed</span>
            <h2><?= (int) $stats['completed'] ?></h2>
        </div>
    </div>

    <div class="dashboard-message">
        <h3>Stay organized with WorkSync</h3>
        <p>
            Create tasks, set priorities, manage deadlines,
            and track your progress in one place.
        </p>

        <a href="index.php?page=tasks" class="btn btn-secondary">
            View My Tasks
        </a>
    </div>
</section>
