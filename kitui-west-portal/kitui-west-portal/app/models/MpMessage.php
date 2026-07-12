<?php
declare(strict_types=1);

final class MpMessage extends Model
{
    protected string $table = 'mp_messages';

    public function active(): ?array
    {
        $row = $this->db()->query('SELECT * FROM mp_messages WHERE is_active = 1 ORDER BY published_at DESC LIMIT 1')->fetch();
        return $row ?: null;
    }
}
