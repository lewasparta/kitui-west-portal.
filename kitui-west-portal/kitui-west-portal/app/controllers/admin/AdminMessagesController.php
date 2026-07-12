<?php
declare(strict_types=1);

final class AdminMessagesController extends Controller
{
    public function __construct() { Auth::requireLogin(); }

    public function index(): void
    {
        $this->view('admin/messages', ['messages' => (new MpMessage())->all()], 'layouts/admin');
    }

    public function save(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/messages');
        $id = (int)$this->input('id');
        $data = [
            'title' => (string)$this->input('title'),
            'content' => (string)$this->input('content'),
            'signature' => (string)$this->input('signature'),
            'published_at' => $this->input('published_at') ?: date('Y-m-d'),
            'is_active' => $this->input('is_active') ? 1 : 0,
        ];
        $m = new MpMessage();
        if ($data['is_active']) Database::get()->exec('UPDATE mp_messages SET is_active = 0');
        if ($id) { $m->update($id, $data); } else { $m->insert($data); }
        Logger::log('Saved MP message');
        $this->flash('success', 'MP message saved.');
        $this->redirect('admin/messages');
    }
}
