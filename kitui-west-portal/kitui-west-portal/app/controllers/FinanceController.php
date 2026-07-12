<?php
declare(strict_types=1);

final class FinanceController extends Controller
{
    public function index(): void
    {
        $fyModel = new FinancialYear();
        $years = $fyModel->all();
        $selectedId = (int)($this->input('fy') ?: ($years[0]['id'] ?? 0));
        $selected = $fyModel->find($selectedId);
        $this->view('public/finance', [
            'years' => $years,
            'selected' => $selected,
            'summary' => $selected ? $fyModel->summary($selectedId) : null,
            'projects' => $selected ? (new Project())->byYear($selectedId) : [],
        ]);
    }
}
