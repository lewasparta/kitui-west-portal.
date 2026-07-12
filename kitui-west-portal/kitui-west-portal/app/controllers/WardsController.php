<?php
declare(strict_types=1);

final class WardsController extends Controller
{
    public function index(): void
    {
        $this->view('public/wards', ['wards' => (new Ward())->statistics()]);
    }
}
