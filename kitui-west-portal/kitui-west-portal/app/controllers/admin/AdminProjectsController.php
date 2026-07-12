<?php
declare(strict_types=1);

final class AdminProjectsController extends Controller
{
    public function __construct() { Auth::requireLogin(); }

    public function index(): void
    {
        $this->view('admin/projects', [
            'projects' => (new Project())->search(null, null, null, null, $this->input('q') ?: null),
        ], 'layouts/admin');
    }

    public function form(): void
    {
        $id = (int)$this->input('id');
        $m = new Project();
        $this->view('admin/project_form', [
            'project' => $id ? $m->find($id) : null,
            'images' => $id ? $m->images($id) : [],
            'documents' => $id ? $m->documents($id) : [],
            'wards' => (new Ward())->all('name ASC'),
            'years' => (new FinancialYear())->all(),
        ], 'layouts/admin');
    }

    public function save(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/projects');
        $id = (int)$this->input('id');
        $data = [
            'name' => (string)$this->input('name'),
            'description' => (string)$this->input('description'),
            'ward_id' => (int)$this->input('ward_id'),
            'financial_year_id' => (int)$this->input('financial_year_id'),
            'category' => (string)$this->input('category'),
            'location_name' => $this->input('location_name'),
            'latitude' => $this->input('latitude') !== '' ? $this->input('latitude') : null,
            'longitude' => $this->input('longitude') !== '' ? $this->input('longitude') : null,
            'budget_allocation' => (float)$this->input('budget_allocation'),
            'amount_spent' => (float)$this->input('amount_spent'),
            'contractor_name' => $this->input('contractor_name'),
            'contractor_contact' => $this->input('contractor_contact'),
            'start_date' => $this->input('start_date') ?: null,
            'completion_date' => $this->input('completion_date') ?: null,
            'status' => (string)$this->input('status'),
        ];
        if ($data['name'] === '' || !$data['ward_id'] || !$data['financial_year_id']) {
            $this->flash('danger', 'Name, ward and financial year are required.');
            $this->redirect('admin/projects/form' . ($id ? "&id=$id" : ''));
        }
        $m = new Project();
        if ($id) { $m->update($id, $data); Logger::log("Updated project #$id"); }
        else { $id = $m->insert($data); Logger::log("Created project #$id"); }

        try {
            foreach (['before', 'during', 'after'] as $phase) {
                $path = Upload::store("photo_$phase", 'projects', ALLOWED_IMAGE_EXT);
                if ($path) {
                    Database::get()->prepare('INSERT INTO project_images (project_id, phase, file_path) VALUES (?,?,?)')
                        ->execute([$id, $phase, $path]);
                }
            }
            $doc = Upload::store('document', 'projects', ALLOWED_DOC_EXT);
            if ($doc) {
                Database::get()->prepare('INSERT INTO project_documents (project_id, title, file_path) VALUES (?,?,?)')
                    ->execute([$id, $this->input('document_title') ?: 'Project document', $doc]);
            }
        } catch (RuntimeException $e) {
            $this->flash('warning', 'Project saved, but upload failed: ' . $e->getMessage());
            $this->redirect('admin/projects/form&id=' . $id);
        }
        $this->flash('success', 'Project saved.');
        $this->redirect('admin/projects');
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/projects');
        Auth::requireRole(['superadmin', 'admin']);
        $id = (int)$this->input('id');
        (new Project())->delete($id);
        Logger::log("Deleted project #$id");
        $this->flash('success', 'Project deleted.');
        $this->redirect('admin/projects');
    }
}
