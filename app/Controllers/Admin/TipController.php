<?php
/**
 * CyberShield - Admin Tip Controller
 */

require_once APP_PATH . '/Models/LearningTip.php';
require_once APP_PATH . '/Models/Category.php';

class TipController extends Controller
{
    private LearningTip $tipModel;

    public function __construct()
    {
        $this->tipModel = new LearningTip();
    }

    public function index(array $params = []): void
    {
        $page   = max(1, (int)$this->get('page', 1));
        $search = $this->get('search', '');
        $data   = $this->tipModel->getPaginated($page, 15, $search);

        $this->view('admin.tips.index', [
            'title'     => 'Manage Tips — CyberShield Admin',
            'paginated' => $data,
            'search'    => $search,
        ], 'admin');
    }

    public function create(array $params = []): void
    {
        $this->view('admin.tips.create', [
            'title'      => 'Create Tip — CyberShield Admin',
            'categories' => (new Category())->all(),
        ], 'admin');
    }

    public function store(array $params = []): void
    {
        $this->validateCsrf();
        $data = [
            'category_id' => ($this->post('category_id', '') ?: null),
            'title'       => trim($this->post('title', '')),
            'content'     => trim($this->post('content', '')),
            'tip_type'    => $this->post('tip_type', 'tip'),
            'difficulty'  => $this->post('difficulty', 'beginner'),
            'icon'        => trim($this->post('icon', 'fa-lightbulb')),
            'color'       => trim($this->post('color', '#6366f1')),
            'read_time'   => (int)$this->post('read_time', 3),
            'is_featured' => (int)($this->post('is_featured', '0') === '1'),
            'created_by'  => $this->userId(),
        ];

        $this->tipModel->insert($data);
        $this->flash('success', 'Learning tip created!');
        $this->redirect(url('admin/tips'));
    }

    public function edit(array $params = []): void
    {
        $tipId = (int)($params['id'] ?? 0);
        $tip   = $this->tipModel->find($tipId);
        if (!$tip) $this->abort(404);

        $this->view('admin.tips.edit', [
            'title'      => 'Edit Tip — CyberShield Admin',
            'tip'        => $tip,
            'categories' => (new Category())->all(),
        ], 'admin');
    }

    public function update(array $params = []): void
    {
        $this->validateCsrf();
        $tipId = (int)($params['id'] ?? 0);
        $data  = [
            'category_id' => ($this->post('category_id', '') ?: null),
            'title'       => trim($this->post('title', '')),
            'content'     => trim($this->post('content', '')),
            'tip_type'    => $this->post('tip_type', 'tip'),
            'difficulty'  => $this->post('difficulty', 'beginner'),
            'icon'        => trim($this->post('icon', 'fa-lightbulb')),
            'color'       => trim($this->post('color', '#6366f1')),
            'read_time'   => (int)$this->post('read_time', 3),
            'is_featured' => (int)($this->post('is_featured', '0') === '1'),
            'is_active'   => (int)($this->post('is_active', '1') === '1'),
        ];
        $this->tipModel->update($data, '`id` = ?', [$tipId]);
        $this->flash('success', 'Tip updated!');
        $this->redirect(url('admin/tips'));
    }

    public function delete(array $params = []): void
    {
        $this->validateCsrf();
        $tipId = (int)($params['id'] ?? 0);
        $this->tipModel->delete('`id` = ?', [$tipId]);
        $this->json(['success' => true]);
    }

    public function toggle(array $params = []): void
    {
        $this->validateCsrf();
        $tipId     = (int)($params['id'] ?? 0);
        $tip       = $this->tipModel->find($tipId);
        $newStatus = $tip ? ($tip['is_active'] ? 0 : 1) : 1;
        $this->tipModel->update(['is_active' => $newStatus], '`id` = ?', [$tipId]);
        $this->json(['success' => true, 'is_active' => $newStatus]);
    }
}
