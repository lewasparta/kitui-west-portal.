<?php
declare(strict_types=1);

final class Comment extends Model
{
    protected string $table = 'comments';

    public function approved(int $limit = 50): array
    {
        $stmt = $this->db()->prepare('SELECT c.*, w.name AS ward_name FROM comments c LEFT JOIN wards w ON w.id = c.ward_id
            WHERE c.status = "approved" ORDER BY c.created_at DESC LIMIT ' . (int)$limit);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function withWard(?string $status = null): array
    {
        $sql = 'SELECT c.*, w.name AS ward_name FROM comments c LEFT JOIN wards w ON w.id = c.ward_id';
        $params = [];
        if ($status) { $sql .= ' WHERE c.status = ?'; $params[] = $status; }
        $sql .= ' ORDER BY c.created_at DESC';
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
