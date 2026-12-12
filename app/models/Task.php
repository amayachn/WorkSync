<?php
class Task
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Retrieve all tasks
    public function getAll(): array
    {
        $sql = "SELECT * FROM tasks ORDER BY created_at DESC";
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    // Retrieve one task
    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM tasks WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // Create a new task
    public function create(array $data): bool
    {
        $sql = "INSERT INTO tasks
                (title, description, priority, status, due_date)
                VALUES
                (:title, :description, :priority, :status, :due_date)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'priority' => $data['priority'],
            'status' => $data['status'] ?? 'Pending',
            'due_date' => $data['due_date'] ?: null
        ]);
    }

    // Update an existing task
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE tasks SET
                title = :title,
                description = :description,
                priority = :priority,
                status = :status,
                due_date = :due_date,
                updated_at = CURRENT_TIMESTAMP
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'priority' => $data['priority'],
            'status' => $data['status'],
            'due_date' => $data['due_date'] ?: null,
            'id' => $id
        ]);
    }

    // Delete a task
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM tasks WHERE id = :id"
        );

        return $stmt->execute(['id' => $id]);
    }

    // Count tasks by status
    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM tasks WHERE status = :status"
        );

        $stmt->execute(['status' => $status]);

        return (int) $stmt->fetchColumn();
    }
}
