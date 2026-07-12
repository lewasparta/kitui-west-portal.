<?php
declare(strict_types=1);

final class HomeController extends Controller
{
    public function index(): void
    {
        $projects = new Project();
        $this->view('public/home', [
            'message'   => (new MpMessage())->active(),
            'stats'     => $projects->stats(),
            'bursary'   => (new Bursary())->stats(),
            'latest'    => array_slice($projects->search(null, null, null, null, null), 0, 6),
            'activities'=> array_slice((new MpActivity())->all(), 0, 3),
            'contact'   => (new Contact())->primary(),
        ]);
    }

    public function mpProfile(): void
    {
        $this->view('public/mp_profile', ['message' => (new MpMessage())->active()]);
    }
}
