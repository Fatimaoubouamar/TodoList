<?php
class Task
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Retourne les tâches, les plus récentes en premier.
     *
     * @param string $filter 'all' | 'active' | 'done'
     */
    public function getAll(string $filter = 'all'): array
    {
        $sql = 'SELECT id, title, done, created_at FROM tasks';
        if ($filter === 'active') {
            $sql .= ' WHERE done = 0';
        } elseif ($filter === 'done') {
            $sql .= ' WHERE done = 1';
        }

        $sql .= ' ORDER BY created_at DESC, id DESC';

        return $this->pdo->query($sql)->fetchAll();
    }
    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, title, done, created_at FROM tasks WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $task = $stmt->fetch();

        return $task === false ? null : $task;
    }
    public function add(string $title): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO tasks (title) VALUES (:title)');
        $stmt->execute([':title' => $title]);

        return (int) $this->pdo->lastInsertId();
    }
    public function update(int $id, string $title): bool
    {
        $stmt = $this->pdo->prepare('UPDATE tasks SET title = :title WHERE id = :id');
        return $stmt->execute([':title' => $title, ':id' => $id]);
    }
    public function toggleDone(int $id): bool
    {
        $stmt = $this->pdo->prepare('UPDATE tasks SET done = 1 - done WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM tasks WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
    public function countByState(): array
    {
        $row = $this->pdo->query(
            'SELECT COUNT(*) AS total, COALESCE(SUM(done = 0), 0) AS active, COALESCE(SUM(done = 1), 0) AS done FROM tasks'
        )->fetch();

        return [
            'all'    => (int) $row['total'],
            'active' => (int) $row['active'],
            'done'   => (int) $row['done'],
        ];
    }
}
