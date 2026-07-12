<?php
declare(strict_types=1);

final class Document extends Model
{
    protected string $table = 'documents';

    public function publicDocs(?string $category = null, ?int $fyId = null, ?int $wardId = null): array
    {
        $sql = 'SELECT d.*, fy.label AS fy_label, w.name AS ward_name FROM documents d
                LEFT JOIN financial_years fy ON fy.id = d.financial_year_id
                LEFT JOIN wards w ON w.id = d.ward_id
                WHERE d.is_public = 1';
        $params = [];
        if ($category) { $sql .= ' AND d.category = ?'; $params[] = $category; }
        if ($fyId)     { $sql .= ' AND d.financial_year_id = ?'; $params[] = $fyId; }
        if ($wardId)   { $sql .= ' AND d.ward_id = ?'; $params[] = $wardId; }
        $sql .= ' ORDER BY d.uploaded_at DESC';
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
