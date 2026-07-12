<?php
declare(strict_types=1);

abstract class Model
{
    protected string $table = '';

    protected function db(): PDO { return Database::get(); }

    public function all(string $orderBy = 'id DESC'): array
    {
        $orderBy = preg_replace('/[^a-z0-9_,. ]/i', '', $orderBy);
        return $this->db()->query("SELECT * FROM {$this->table} ORDER BY {$orderBy}")->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db()->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function insert(array $data): int
    {
        $cols = array_keys($data);
        $sql = "INSERT INTO {$this->table} (" . implode(',', $cols) . ") VALUES (" . rtrim(str_repeat('?,', count($cols)), ',') . ")";
        $this->db()->prepare($sql)->execute(array_values($data));
        return (int)$this->db()->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $set = implode(',', array_map(fn($c) => "$c = ?", array_keys($data)));
        $sql = "UPDATE {$this->table} SET {$set} WHERE id = ?";
        $this->db()->prepare($sql)->execute([...array_values($data), $id]);
    }

    public function delete(int $id): void
    {
        $this->db()->prepare("DELETE FROM {$this->table} WHERE id = ?")->execute([$id]);
    }

    public function count(): int
    {
        return (int)$this->db()->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }
}
