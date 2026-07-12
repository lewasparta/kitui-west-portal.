<?php
declare(strict_types=1);

final class DocumentsController extends Controller
{
    public function index(): void
    {
        $this->view('public/documents', [
            'documents' => (new Document())->publicDocs(
                $this->input('category') ?: null,
                (int)$this->input('fy') ?: null,
                (int)$this->input('ward') ?: null
            ),
            'years' => (new FinancialYear())->all(),
            'wards' => (new Ward())->all('name ASC'),
        ]);
    }
}
