<?php
declare(strict_types=1);

final class MpActivity extends Model
{
    protected string $table = 'mp_activities';
    public function all(string $orderBy = 'activity_date DESC'): array { return parent::all($orderBy); }
}
