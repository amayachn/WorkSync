<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/controllers/TaskController.php';

$controller = new TaskController($pdo);

$page = $_GET['page'] ?? 'dashboard';

function renderPage(string $view, array $data = []): void
{
    extract($data);

    require __DIR__ . '/../app/views/layout.php';
}

try {
    switch ($page) {

        case 'dashboard':
            $stats = $controller->dashboard();
            renderPage('dashboard', ['stats' => $stats]);
            break;

        case 'tasks':
            $tasks = $controller->index();
            renderPage('tasks/index', ['tasks' => $tasks]);
            break;

        case 'create':
            renderPage('tasks/form');
            break;

        case 'store':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?page=tasks');
                exit;
            }

            $data = [
                'title' => trim($_POST['title'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'priority' => $_POST['priority'] ?? 'Medium',
                'status' => $_POST['status'] ?? 'Pending',
                'due_date' => $_POST['due_date'] ?? ''
            ];

            if ($data['title'] === '') {
                throw new Exception('Task title is required.');
            }

            $controller->create($data);

            $_SESSION['success'] = 'Task created successfully!';
            header('Location: index.php?page=tasks');
            exit;

        case 'edit':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if (!$id || !($task = $controller->edit($id))) {
                throw new Exception('Task not found.');
            }

            renderPage('tasks/form', ['task' => $task]);
            break;

        case 'update':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?page=tasks');
                exit;
            }

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if (!$id) {
                throw new Exception('Invalid task ID.');
            }

            $data = [
                'title' => trim($_POST['title'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'priority' => $_POST['priority'] ?? 'Medium',
                'status' => $_POST['status'] ?? 'Pending',
                'due_date' => $_POST['due_date'] ?? ''
            ];

            if ($data['title'] === '') {
                throw new Exception('Task title is required.');
            }

            if (!$controller->update($id, $data)) {
                throw new Exception('Unable to update task.');
            }

            $_SESSION['success'] = 'Task updated successfully!';
            header('Location: index.php?page=tasks');
            exit;

        case 'delete':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?page=tasks');
                exit;
            }

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if (!$id) {
                throw new Exception('Invalid task ID.');
            }

            if (!$controller->delete($id)) {
                throw new Exception('Unable to delete task.');
            }

            $_SESSION['success'] = 'Task deleted successfully!';
            header('Location: index.php?page=tasks');
            exit;

        default:
            http_response_code(404);
            echo 'Page not found.';
            break;
    }

} catch (Throwable $e) {
    error_log($e->getMessage());

    $_SESSION['error'] = 'Something went wrong. Please try again.';

    header('Location: index.php?page=tasks');
    exit;
}
