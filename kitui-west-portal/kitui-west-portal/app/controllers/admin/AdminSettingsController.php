<?php
declare(strict_types=1);

final class AdminSettingsController extends Controller
{
    public function __construct() { Auth::requireRole(['superadmin', 'admin']); }

    public function index(): void
    {
        $this->view('admin/settings', [
            'logs' => Database::get()->query('SELECT l.*, a.username FROM activity_logs l LEFT JOIN admins a ON a.id = l.admin_id ORDER BY l.created_at DESC LIMIT 100')->fetchAll(),
            'contact' => (new Contact())->primary(),
        ], 'layouts/admin');
    }

    public function save(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/settings');
        foreach (['site_name', 'mp_name', 'mp_position', 'mp_bio', 'mp_vision', 'mp_goals'] as $key) {
            $v = $this->input($key);
            if ($v !== null) Setting::set($key, $v);
        }
        try {
            $photo = Upload::store('mp_photo', 'mp', ALLOWED_IMAGE_EXT);
            if ($photo) Setting::set('mp_photo', $photo);
        } catch (RuntimeException $e) {
            $this->flash('danger', 'Photo upload failed: ' . $e->getMessage());
            $this->redirect('admin/settings');
        }
        $contact = (new Contact())->primary();
        if ($contact) {
            (new Contact())->update((int)$contact['id'], [
                'phone' => $this->input('phone') ?: $contact['phone'],
                'whatsapp' => $this->input('whatsapp') ?: $contact['whatsapp'],
                'office_location' => $this->input('office_location') ?: $contact['office_location'],
                'office_hours' => $this->input('office_hours') ?: $contact['office_hours'],
            ]);
        }
        Logger::log('Updated site settings');
        $this->flash('success', 'Settings saved.');
        $this->redirect('admin/settings');
    }

    public function password(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/settings');
        $current = (string)$this->input('current_password');
        $new = (string)$this->input('new_password');
        if (strlen($new) < 8) { $this->flash('danger', 'New password must be at least 8 characters.'); $this->redirect('admin/settings'); }
        $stmt = Database::get()->prepare('SELECT password_hash FROM admins WHERE id = ?');
        $stmt->execute([Auth::id()]);
        $hash = $stmt->fetchColumn();
        if (!password_verify($current, (string)$hash)) { $this->flash('danger', 'Current password is incorrect.'); $this->redirect('admin/settings'); }
        Database::get()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($new, PASSWORD_BCRYPT), Auth::id()]);
        Logger::log('Changed own password');
        $this->flash('success', 'Password changed.');
        $this->redirect('admin/settings');
    }
}
