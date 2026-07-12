<?php
declare(strict_types=1);

final class AdminActivitiesController extends Controller
{
    public function __construct() { Auth::requireLogin(); }

    public function index(): void
    {
        $this->view('admin/activities', ['activities' => (new MpActivity())->all()], 'layouts/admin');
    }

    public function save(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/activities');
        $id = (int)$this->input('id');
        $data = [
            'title' => (string)$this->input('title'),
            'description' => $this->input('description'),
            'activity_type' => (string)$this->input('activity_type'),
            'activity_date' => (string)$this->input('activity_date'),
            'location' => $this->input('location'),
        ];
        try {
            $photo = Upload::store('photo', 'activities', ALLOWED_IMAGE_EXT);
            if ($photo) $data['photo_path'] = $photo;
            $doc = Upload::store('document', 'activities', ALLOWED_DOC_EXT);
            if ($doc) $data['document_path'] = $doc;
        } catch (RuntimeException $e) {
            $this->flash('danger', 'Upload failed: ' . $e->getMessage());
            $this->redirect('admin/activities');
        }
        $m = new MpActivity();
        if ($id) { $m->update($id, $data); } else { $m->insert($data); }
        Logger::log('Saved MP activity: ' . $data['title']);
        $this->flash('success', 'Activity saved.');
        $this->redirect('admin/activities');
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/activities');
        (new MpActivity())->delete((int)$this->input('id'));
        Logger::log('Deleted activity #' . $this->input('id'));
        $this->redirect('admin/activities');
    }
}
