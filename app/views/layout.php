
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>WorkSync | Task Management</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header class="app-header">
        <div class="header-inner">

            <a href="index.php?page=dashboard" class="brand">
                <span class="brand-icon">W</span>
                <span>WorkSync</span>
            </a>

            <nav class="main-nav">
                <a href="index.php?page=dashboard"
                   class="<?= $view === 'dashboard' ? 'active' : '' ?>">
                    Dashboard
                </a>

                <a href="index.php?page=tasks"
                   class="<?= str_starts_with($view, 'tasks/') ? 'active' : '' ?>">
                    My Tasks
                </a>
            </nav>

            <div class="header-label">
                Task Management System
            </div>

        </div>
    </header>

    <main class="main-container">
        <?php require __DIR__ . '/' . $view . '.php'; ?>
    </main>

    <footer class="app-footer">
        <p>&copy; <?= date('Y') ?> WorkSync. Stay organized, stay productive.</p>
    </footer>

    <script src="assets/js/script.js"></script>

</body>
</html>
