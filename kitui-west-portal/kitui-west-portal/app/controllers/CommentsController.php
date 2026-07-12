<?php
declare(strict_types=1);

final class CommentsController extends Controller
{
    public function index(): void
    {
        $this->view('public/comments', [
            'comments' => (new Comment())->approved(),
            'wards' => (new Ward())->all('name ASC'),
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('comments/index'); }
        $name = mb_substr((string)$this->input('name'), 0, 120);
        $phone = preg_replace('/[^0-9+ ]/', '', (string)$this->input('phone'));
        $comment = mb_substr((string)$this->input('comment'), 0, 2000);
        $wardId = (int)$this->input('ward_id') ?: null;
        if ($name === '' || $phone === '' || $comment === '') {
            $this->flash('danger', __t('comment_required'));
            $this->redirect('comments/index');
        }
        (new Comment())->insert([
            'name' => $name, 'phone' => $phone, 'ward_id' => $wardId,
            'comment' => $comment, 'status' => 'pending',
        ]);
        $this->flash('success', __t('comment_submitted'));
        $this->redirect('comments/index');
    }
}
