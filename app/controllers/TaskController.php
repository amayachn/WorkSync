<?php
require_once __DIR__ . '/../models/Task.php';

class TaskController
{
    private Task $taskModel;

    public function __construct(PDO $db)
    {
        $this->taskModel = new Task($db);
    }

    // Display dashboard
    public function dashboard(): array
    {
        return [
            'total' => count($this->taskModel->getAll()),
            'pending' => $this->taskModel->countByStatus('Pending'),
            'in_progress' => $this->taskModel->countByStatus('In Progress'),
            'completed' => $this->taskModel->countByStatus('Completed')
        ];
    }

    // Display all tasks
    public function index(): array
    {
        return $this->taskModel->getAll();
    }

    // Create task
    public function create(array $data): bool
    {
        return $this->taskModel->create($data);
    }

    // Retrieve task for editing
    public function edit(int $id): array|false
    {
        return $this->taskModel->getById($id);
    }

    // Update task
    public function update(int $id, array $data): bool
    {
        return $this->taskModel->update($id, $data);
    }

    // Delete task
    public function delete(int $id): bool
    {
        return $this->taskModel->delete($id);
    }
}
