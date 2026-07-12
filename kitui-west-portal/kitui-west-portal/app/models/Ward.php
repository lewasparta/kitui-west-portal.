<?php
declare(strict_types=1);

final class Ward extends Model
{
    protected string $table = 'wards';

    public function statistics(): array
    {
        return $this->db()->query('SELECT w.id, w.name,
            (SELECT COUNT(*) FROM projects p WHERE p.ward_id = w.id) AS project_count,
            (SELECT COALESCE(SUM(p.budget_allocation),0) FROM projects p WHERE p.ward_id = w.id) AS total_allocation,
            (SELECT COUNT(*) FROM projects p WHERE p.ward_id = w.id AND p.status = "Completed") AS completed_projects,
            (SELECT COUNT(*) FROM bursaries b WHERE b.ward_id = w.id) AS bursary_beneficiaries,
            (SELECT COALESCE(SUM(b.amount),0) FROM bursaries b WHERE b.ward_id = w.id) AS bursary_total
            FROM wards w ORDER BY w.name')->fetchAll();
    }
}
