<?php
declare(strict_types=1);

final class AdminDashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $p = new Project();
        $this->view('admin/dashboard', [
            'stats' => $p->stats(),
            'bursary' => (new Bursary())->stats(),
            'commentCount' => (new Comment())->count(),
            'pendingComments' => count((new Comment())->withWard('pending')),
            'activityCount' => (new MpActivity())->count(),
            'byCategory' => $p->byCategory(),
            'byWard' => $p->byWard(),
        ], 'layouts/admin');
    }
}
