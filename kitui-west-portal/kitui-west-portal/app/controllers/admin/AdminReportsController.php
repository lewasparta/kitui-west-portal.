<?php
declare(strict_types=1);

final class AdminReportsController extends Controller
{
    public function __construct() { Auth::requireLogin(); }

    public function index(): void
    {
        $this->view('admin/reports', ['years' => (new FinancialYear())->all()], 'layouts/admin');
    }

    public function development(): void
    {
        $fyId = (int)$this->input('fy');
        $fy = (new FinancialYear())->find($fyId);
        if (!$fy) $this->redirect('admin/reports');
        $this->view('admin/report_development', [
            'fy' => $fy,
            'summary' => (new FinancialYear())->summary($fyId),
            'projects' => (new Project())->byYear($fyId),
            'wards' => (new Ward())->statistics(),
            'message' => (new MpMessage())->active(),
            'bursaryStats' => (new Bursary())->stats(),
        ], 'layouts/print');
    }

    public function excel(): void
    {
        $fyId = (int)$this->input('fy');
        $fy = (new FinancialYear())->find($fyId);
        if (!$fy) $this->redirect('admin/reports');
        $projects = (new Project())->byYear($fyId);
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="kitui_west_report_' . str_replace('/', '-', $fy['label']) . '.xls"');
        echo "<table border='1'><tr><th colspan='6'>KITUI WEST DEVELOPMENT REPORT " . htmlspecialchars($fy['label']) . "</th></tr>";
        echo "<tr><th>Project Name</th><th>Ward</th><th>Category</th><th>Amount Allocated</th><th>Amount Spent</th><th>Status</th></tr>";
        foreach ($projects as $p) {
            echo '<tr><td>' . htmlspecialchars($p['name']) . '</td><td>' . htmlspecialchars($p['ward_name']) . '</td><td>' . htmlspecialchars($p['category']) . '</td><td>' . $p['budget_allocation'] . '</td><td>' . $p['amount_spent'] . '</td><td>' . $p['status'] . '</td></tr>';
        }
        echo '</table>';
        Logger::log('Exported Excel report for ' . $fy['label']);
        exit;
    }
}
