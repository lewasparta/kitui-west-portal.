<?php
declare(strict_types=1);

final class AdminBackupsController extends Controller
{
    public function __construct() { Auth::requireRole(['superadmin', 'admin']); }

    public function index(): void
    {
        $this->view('admin/backups', ['backups' => (new Backup())->all()], 'layouts/admin');
    }

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/backups');
        try {
            $type = $this->input('type');
            $m = new Backup();
            $file = $type === 'files' ? $m->backupFiles() : $m->dumpDatabase();
            Logger::log("Created $type backup: " . basename($file));
            $this->flash('success', 'Backup created: ' . basename($file));
        } catch (Throwable $e) {
            $this->flash('danger', 'Backup failed: ' . $e->getMessage());
        }
        $this->redirect('admin/backups');
    }

    public function download(): void
    {
        $b = (new Backup())->find((int)$this->input('id'));
        if (!$b || !is_file($b['file_path'])) { $this->flash('danger', 'Backup not found.'); $this->redirect('admin/backups'); }
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($b['file_path']) . '"');
        header('Content-Length: ' . filesize($b['file_path']));
        readfile($b['file_path']);
        exit;
    }

    public function restore(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/backups');
        Auth::requireRole(['superadmin']);
        $b = (new Backup())->find((int)$this->input('id'));
        if (!$b || $b['type'] !== 'database' || !is_file($b['file_path'])) {
            $this->flash('danger', 'Only existing database backups can be restored.');
            $this->redirect('admin/backups');
        }
        (new Backup())->restoreDatabase($b['file_path']);
        Logger::log('Restored database backup: ' . basename($b['file_path']));
        $this->flash('success', 'Database restored.');
        $this->redirect('admin/backups');
    }
}
