<?php
declare(strict_types=1);

final class AdminBursariesController extends Controller
{
    public function __construct() { Auth::requireLogin(); }

    public function index(): void
    {
        $this->view('admin/bursaries', [
            'rows' => (new Bursary())->search($this->input('q') ?: null, null, null, null),
            'wards' => (new Ward())->all('name ASC'),
            'years' => (new FinancialYear())->all(),
        ], 'layouts/admin');
    }

    public function save(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/bursaries');
        $id = (int)$this->input('id');
        $data = [
            'financial_year_id' => (int)$this->input('financial_year_id'),
            'ward_id' => (int)$this->input('ward_id'),
            'student_name' => (string)$this->input('student_name'),
            'institution' => (string)$this->input('institution'),
            'admission_no' => $this->input('admission_no'),
            'category' => (string)$this->input('category'),
            'amount' => (float)$this->input('amount'),
            'approval_date' => $this->input('approval_date') ?: null,
        ];
        $m = new Bursary();
        if ($id) { $m->update($id, $data); Logger::log("Updated bursary #$id"); }
        else { $m->insert($data); Logger::log('Added bursary record'); }
        $this->flash('success', 'Bursary record saved.');
        $this->redirect('admin/bursaries');
    }

    public function upload(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/bursaries');
        try {
            $workbookPath = Upload::store('workbook', 'bursaries', ['xlsx', 'xls']);
            if ($workbookPath) {
                (new Document())->insert([
                    'title' => $this->input('title') ?: 'Bursary workbook',
                    'category' => 'Bursary',
                    'financial_year_id' => (int)$this->input('financial_year_id') ?: null,
                    'file_path' => $workbookPath,
                    'original_name' => basename((string)($_FILES['workbook']['name'] ?? 'workbook.xlsx')),
                    'is_public' => 1,
                ]);
                Logger::log('Uploaded bursary workbook');
            }
            if (!empty($_FILES['csv']['tmp_name'])) {
                $count = (new Bursary())->importCsv($_FILES['csv']['tmp_name'], $workbookPath ?? '');
                Logger::log("Imported $count bursary rows from CSV");
                $this->flash('success', "Workbook stored. Imported $count bursary records.");
            } else {
                $this->flash('success', 'Workbook stored (original preserved, view-only for citizens).');
            }
        } catch (Throwable $e) {
            $this->flash('danger', 'Upload failed: ' . $e->getMessage());
        }
        $this->redirect('admin/bursaries');
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/bursaries');
        Auth::requireRole(['superadmin', 'admin']);
        (new Bursary())->delete((int)$this->input('id'));
        Logger::log('Deleted bursary #' . $this->input('id'));
        $this->flash('success', 'Record deleted.');
        $this->redirect('admin/bursaries');
    }
}
