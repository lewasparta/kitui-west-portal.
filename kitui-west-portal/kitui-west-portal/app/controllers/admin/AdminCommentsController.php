<?php
declare(strict_types=1);

final class AdminCommentsController extends Controller
{
    public function __construct() { Auth::requireLogin(); }

    public function index(): void
    {
        $this->view('admin/comments', [
            'comments' => (new Comment())->withWard($this->input('status') ?: null),
        ], 'layouts/admin');
    }

    public function moderate(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/comments');
        $id = (int)$this->input('id');
        $action = $this->input('action');
        $m = new Comment();
        if ($action === 'approve') { $m->update($id, ['status' => 'approved']); Logger::log("Approved comment #$id"); }
        elseif ($action === 'reject') { $m->update($id, ['status' => 'rejected']); Logger::log("Rejected comment #$id"); }
        elseif ($action === 'delete') { $m->delete($id); Logger::log("Deleted comment #$id"); }
        $this->flash('success', 'Comment updated.');
        $this->redirect('admin/comments');
    }
}
