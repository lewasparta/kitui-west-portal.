<?php
declare(strict_types=1);

final class ContactController extends Controller
{
    public function index(): void
    {
        $this->view('public/contact', ['contact' => (new Contact())->primary()]);
    }
}
