<?php
declare(strict_types=1);

final class ActivitiesController extends Controller
{
    public function index(): void
    {
        $this->view('public/activities', ['activities' => (new MpActivity())->all()]);
    }
}
