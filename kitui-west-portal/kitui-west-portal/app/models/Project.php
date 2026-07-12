<?php
declare(strict_types=1);

final class Project extends Model
{
    protected string $table = 'projects';

    public function search(?int $fyId, ?int $wardId, ?string $category, ?string $status, ?string $q): array
    {
        $sql = 'SELECT p.*, w.name AS ward_name, fy.label AS fy_label
                FROM projects p
                JOIN wards w ON w.id = p.ward_id
                JOIN financial_years fy ON fy.id = p.financial_year_id
                WHERE 1=1';
        $params = [];
        if ($fyId)     { $sql .= ' AND p.financial_year_id = ?'; $params[] = $fyId; }
        if ($wardId)   { $sql .= ' AND p.ward_id = ?'; $params[] = $wardId; }
        if ($category) { $sql .= ' AND p.category = ?'; $params[] = $category; }
        if ($status)   { $sql .= ' AND p.status = ?'; $params[] = $status; }
        if ($q)        { $sql .= ' AND (p.name LIKE ? OR p.description LIKE ? OR p.location_name LIKE ?)'; array_push($params, "%$q%", "%$q%", "%$q%"); }
        $sql .= ' ORDER BY p.created_at DESC';
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findWithRelations(int $id): ?array
    {
        $stmt = $this->db()->prepare('SELECT p.*, w.name AS ward_name, fy.label AS fy_label
            FROM projects p JOIN wards w ON w.id = p.ward_id JOIN financial_years fy ON fy.id = p.financial_year_id
            WHERE p.id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function images(int $projectId): array
    {
        $stmt = $this->db()->prepare('SELECT * FROM project_images WHERE project_id = ? ORDER BY phase, id');
        $stmt->execute([$projectId]);
        return $stmt->fetchAll();
    }

    public function documents(int $projectId): array
    {
        $stmt = $this->db()->prepare('SELECT * FROM project_documents WHERE project_id = ? ORDER BY id DESC');
        $stmt->execute([$projectId]);
        return $stmt->fetchAll();
    }

    public function stats(): array
    {
        return $this->db()->query("SELECT
            COUNT(*) AS total,
            SUM(status = 'Completed') AS completed,
            SUM(status = 'Ongoing') AS ongoing,
            SUM(status = 'Planned') AS planned,
            COALESCE(SUM(budget_allocation),0) AS total_allocation,
            COALESCE(SUM(amount_spent),0) AS total_spent
            FROM projects")->fetch();
    }

    public function byCategory(): array
    {
        return $this->db()->query('SELECT category, COALESCE(SUM(budget_allocation),0) AS total FROM projects GROUP BY category ORDER BY total DESC')->fetchAll();
    }

    public function byWard(): array
    {
        return $this->db()->query('SELECT w.name, COUNT(p.id) AS projects, COALESCE(SUM(p.budget_allocation),0) AS allocation,
            SUM(p.status = "Completed") AS completed
            FROM wards w LEFT JOIN projects p ON p.ward_id = w.id GROUP BY w.id ORDER BY w.name')->fetchAll();
    }

    public function byYear(int $fyId): array
    {
        $stmt = $this->db()->prepare('SELECT p.*, w.name AS ward_name FROM projects p JOIN wards w ON w.id = p.ward_id WHERE p.financial_year_id = ? ORDER BY w.name, p.name');
        $stmt->execute([$fyId]);
        return $stmt->fetchAll();
    }
}
