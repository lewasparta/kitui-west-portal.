<?php
declare(strict_types=1);

final class BursariesController extends Controller
{
    public function index(): void
    {
        $this->view('public/bursaries', [
            'rows' => (new Bursary())->search(
                $this->input('q') ?: null,
                (int)$this->input('ward') ?: null,
                (int)$this->input('fy') ?: null,
                $this->input('category') ?: null
            ),
            'stats' => (new Bursary())->stats(),
            'wards' => (new Ward())->all('name ASC'),
            'years' => (new FinancialYear())->all(),
            'workbooks' => (new Document())->publicDocs('Bursary'),
        ]);
    }
}
