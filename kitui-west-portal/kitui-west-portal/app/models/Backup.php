<?php
declare(strict_types=1);

final class Backup extends Model
{
    protected string $table = 'backup_records';

    /** Pure-PHP SQL dump of the whole database. Returns file path. */
    public function dumpDatabase(): string
    {
        if (!is_dir(BACKUP_DIR)) mkdir(BACKUP_DIR, 0775, true);
        $file = BACKUP_DIR . '/db_backup_' . date('Ymd_His') . '.sql';
        $db = $this->db();
        $out = "-- Kitui West Portal database backup " . date('c') . "\nSET FOREIGN_KEY_CHECKS=0;\n\n";
        $tables = $db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($tables as $table) {
            $create = $db->query("SHOW CREATE TABLE `{$table}`")->fetch(PDO::FETCH_NUM);
            $out .= "DROP TABLE IF EXISTS `{$table}`;\n{$create[1]};\n\n";
            $rows = $db->query("SELECT * FROM `{$table}`")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                $vals = array_map(fn($v) => $v === null ? 'NULL' : $db->quote((string)$v), array_values($row));
                $cols = implode('`,`', array_keys($row));
                $out .= "INSERT INTO `{$table}` (`{$cols}`) VALUES (" . implode(',', $vals) . ");\n";
            }
            $out .= "\n";
        }
        $out .= "SET FOREIGN_KEY_CHECKS=1;\n";
        file_put_contents($file, $out);
        $this->insert(['type' => 'database', 'file_path' => $file, 'size_bytes' => filesize($file), 'created_by' => Auth::id()]);
        return $file;
    }

    /** Zips the uploads folder. Returns file path. */
    public function backupFiles(): string
    {
        if (!is_dir(BACKUP_DIR)) mkdir(BACKUP_DIR, 0775, true);
        $file = BACKUP_DIR . '/files_backup_' . date('Ymd_His') . '.zip';
        $zip = new ZipArchive();
        if ($zip->open($file, ZipArchive::CREATE) !== true) throw new RuntimeException('Cannot create zip.');
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(UPLOAD_DIR, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $f) {
            if ($f->isFile()) $zip->addFile($f->getPathname(), 'uploads/' . substr($f->getPathname(), strlen(UPLOAD_DIR) + 1));
        }
        $zip->close();
        $this->insert(['type' => 'files', 'file_path' => $file, 'size_bytes' => filesize($file), 'created_by' => Auth::id()]);
        return $file;
    }

    /** Restores a .sql backup created by dumpDatabase(). */
    public function restoreDatabase(string $file): void
    {
        $sql = file_get_contents($file);
        if ($sql === false) throw new RuntimeException('Backup file not readable.');
        $this->db()->exec($sql);
    }
}
