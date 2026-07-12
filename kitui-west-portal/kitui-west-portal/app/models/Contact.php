<?php
declare(strict_types=1);

final class Contact extends Model
{
    protected string $table = 'contacts';
    public function primary(): ?array
    {
        $row = $this->db()->query('SELECT * FROM contacts ORDER BY id LIMIT 1')->fetch();
        return $row ?: null;
    }
}
