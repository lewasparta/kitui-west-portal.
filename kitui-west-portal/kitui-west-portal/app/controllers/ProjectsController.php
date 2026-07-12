<?php
declare(strict_types=1);

final class ProjectsController extends Controller
{
    public function index(): void
    {
        $m = new Project();
        $this->view('public/projects', [
            'projects' => $m->search(
                (int)$this->input('fy') ?: null,
                (int)$this->input('ward') ?: null,
                $this->input('category') ?: null,
                $this->input('status') ?: null,
                $this->input('q') ?: null
            ),
            'years' => (new FinancialYear())->all(),
            'wards' => (new Ward())->all('name ASC'),
        ]);
    }

    public function show(): void
    {
        $m = new Project();
        $project = $m->findWithRelations((int)$this->input('id'));
        if (!$project) { $this->redirect('projects/index'); }
        $this->view('public/project_detail', [
            'project' => $project,
            'images' => $m->images((int)$project['id']),
            'documents' => $m->documents((int)$project['id']),
        ]);
    }
}
