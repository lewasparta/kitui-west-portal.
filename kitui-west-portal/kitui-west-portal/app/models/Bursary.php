<?php
declare(strict_types=1);

final class Bursary extends Model
{
    protected string $table = 'bursaries';

    public function search(?string $q, ?int $wardId, ?int $fyId, ?string $category): array
    {
        $sql = 'SELECT b.*, w.name AS ward_name, fy.label AS fy_label
                FROM bursaries b JOIN wards w ON w.id = b.ward_id JOIN financial_years fy ON fy.id = b.financial_year_id
                WHERE 1=1';
        $params = [];
        if ($q)        { $sql .= ' AND (b.student_name LIKE ? OR b.institution LIKE ? OR b.admission_no LIKE ?)'; array_push($params, "%$q%", "%$q%", "%$q%"); }
        if ($wardId)   { $sql .= ' AND b.ward_id = ?'; $params[] = $wardId; }
        if ($fyId)     { $sql .= ' AND b.financial_year_id = ?'; $params[] = $fyId; }
        if ($category) { $sql .= ' AND b.category = ?'; $params[] = $category; }
        $sql .= ' ORDER BY b.student_name LIMIT 500';
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function stats(): array
    {
        return $this->db()->query('SELECT COUNT(*) AS beneficiaries, COALESCE(SUM(amount),0) AS total_amount FROM bursaries')->fetch();
    }

    public function importCsv(string $tmpPath, string $sourceFile = ''): int
    {
        $fh = fopen($tmpPath, 'r');
        if (!$fh) throw new RuntimeException('Cannot read CSV file.');
        $header = fgetcsv($fh);
        if (!$header) throw new RuntimeException('CSV file is empty.');
        $map = array_flip(array_map(fn($h) => strtolower(trim((string)$h)), $header));
        foreach (['financial_year','ward','student_name','institution','category','amount'] as $req) {
            if (!isset($map[$req])) throw new RuntimeException("CSV missing required column: {$req}");
        }
        $db = $this->db();
        $fyStmt = $db->prepare('SELECT id FROM financial_years WHERE label = ?');
        $wardStmt = $db->prepare('SELECT id FROM wards WHERE name LIKE ?');
        $ins = $db->prepare('INSERT INTO bursaries (financial_year_id, ward_id, student_name, institution, admission_no, category, amount, approval_date, source_file) VALUES (?,?,?,?,?,?,?,?,?)');
        $count = 0;
        $db->beginTransaction();
        try {
            while (($row = fgetcsv($fh)) !== false) {
                if (count(array_filter($row)) === 0) continue;
                $fyStmt->execute([trim($row[$map['financial_year']])]);
                $fyId = $fyStmt->fetchColumn();
                $wardStmt->execute(['%' . trim($row[$map['ward']]) . '%']);
                $wardId = $wardStmt->fetchColumn();
                if (!$fyId || !$wardId) continue;
                $cat = ucfirst(strtolower(trim($row[$map['category']])));
                if (!in_array($cat, ['Secondary','College','University','Tvet'], true)) $cat = 'Secondary';
                if ($cat === 'Tvet') $cat = 'TVET';
                $ins->execute([
                    $fyId, $wardId,
                    trim($row[$map['student_name']]),
                    trim($row[$map['institution']]),
                    isset($map['admission_no']) ? trim((string)($row[$map['admission_no']] ?? '')) : null,
                    $cat,
                    (float)str_replace([',', ' '], '', (string)$row[$map['amount']]),
                    isset($map['approval_date']) && !empty($row[$map['approval_date']]) ? date('Y-m-d', strtotime((string)$row[$map['approval_date']])) : null,
                    $sourceFile ?: null,
                ]);
                $count++;
            }
            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        } finally {
            fclose($fh);
        }
        return $count;
    }
}
