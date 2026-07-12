<?php
declare(strict_types=1);

final class FinancialYear extends Model
{
    protected string $table = 'financial_years';

    public function all(string $orderBy = 'label DESC'): array { return parent::all($orderBy); }

    public function summary(int $fyId): array
    {
        $stmt = $this->db()->prepare('SELECT
            COUNT(*) AS projects_funded,
            COALESCE(SUM(budget_allocation),0) AS allocated,
            COALESCE(SUM(amount_spent),0) AS spent
            FROM projects WHERE financial_year_id = ?');
        $stmt->execute([$fyId]);
        return $stmt->fetch();
    }
}
