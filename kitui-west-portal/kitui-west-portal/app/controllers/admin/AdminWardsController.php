<?php
declare(strict_types=1);

final class AdminWardsController extends Controller
{
    public function __construct() { Auth::requireLogin(); }

    public function index(): void
    {
        $this->view('admin/wards', ['wards' => (new Ward())->statistics()], 'layouts/admin');
    }

    public function save(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/wards');
        $id = (int)$this->input('id');
        $data = ['name' => (string)$this->input('name'), 'description' => $this->input('description')];
        $m = new Ward();
        if ($id) { $m->update($id, $data); } else { $m->insert($data); }
        Logger::log('Saved ward: ' . $data['name']);
        $this->flash('success', 'Ward saved.');
        $this->redirect('admin/wards');
    }
}
