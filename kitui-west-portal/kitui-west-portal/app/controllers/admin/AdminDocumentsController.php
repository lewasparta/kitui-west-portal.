<?php
declare(strict_types=1);

final class AdminDocumentsController extends Controller
{
    public function __construct() { Auth::requireLogin(); }

    public function index(): void
    {
        $this->view('admin/documents', [
            'documents' => (new Document())->all('uploaded_at DESC'),
            'years' => (new FinancialYear())->all(),
            'wards' => (new Ward())->all('name ASC'),
        ], 'layouts/admin');
    }

    public function save(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/documents');
        try {
            $path = Upload::store('file', 'documents', ALLOWED_DOC_EXT);
            if (!$path) throw new RuntimeException('No file selected.');
            (new Document())->insert([
                'title' => (string)$this->input('title'),
                'category' => (string)$this->input('category'),
                'financial_year_id' => (int)$this->input('financial_year_id') ?: null,
                'ward_id' => (int)$this->input('ward_id') ?: null,
                'file_path' => $path,
                'original_name' => basename((string)($_FILES['file']['name'] ?? '')),
                'is_public' => $this->input('is_public') ? 1 : 0,
            ]);
            Logger::log('Uploaded document: ' . $this->input('title'));
            $this->flash('success', 'Document uploaded.');
        } catch (Throwable $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect('admin/documents');
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/documents');
        (new Document())->delete((int)$this->input('id'));
        Logger::log('Deleted document #' . $this->input('id'));
        $this->redirect('admin/documents');
    }
}
