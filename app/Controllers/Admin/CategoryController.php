<?php
/**
 * CyberShield - Admin Category Controller
 */

require_once APP_PATH . '/Models/Category.php';

class CategoryController extends Controller
{
    public function index(array $params = []): void
    {
        $categories = (new Category())->getActiveWithCounts();
        $this->view('admin.categories.index', [
            'title'      => 'Manage Categories — CyberShield Admin',
            'categories' => $categories,
        ], 'admin');
    }

    public function store(array $params = []): void
    {
        $this->validateCsrf();
        $name       = trim($this->post('name', ''));
        $slug       = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
        $description= trim($this->post('description', ''));
        $icon       = trim($this->post('icon', 'fa-shield-alt'));
        $color      = trim($this->post('color', '#6366f1'));
        $difficulty = $this->post('difficulty', 'beginner');

        if (!$name) {
            $this->flash('error', 'Category name is required.');
            $this->redirect(url('admin/categories'));
        }

        (new Category())->insert([
            'name' => $name, 'slug' => $slug, 'description' => $description,
            'icon' => $icon, 'color' => $color, 'difficulty' => $difficulty,
        ]);

        $this->flash('success', 'Category created!');
        $this->redirect(url('admin/categories'));
    }

    public function update(array $params = []): void
    {
        $this->validateCsrf();
        $id         = (int)($params['id'] ?? 0);
        $name       = trim($this->post('name', ''));
        $description= trim($this->post('description', ''));
        $icon       = trim($this->post('icon', 'fa-shield-alt'));
        $color      = trim($this->post('color', '#6366f1'));
        $difficulty = $this->post('difficulty', 'beginner');
        $isActive   = (int)($this->post('is_active', '1') === '1');

        (new Category())->update(
            ['name' => $name, 'description' => $description, 'icon' => $icon,
             'color' => $color, 'difficulty' => $difficulty, 'is_active' => $isActive],
            '`id` = ?', [$id]
        );
        $this->json(['success' => true]);
    }

    public function delete(array $params = []): void
    {
        $this->validateCsrf();
        $id = (int)($params['id'] ?? 0);
        (new Category())->delete('`id` = ?', [$id]);
        $this->json(['success' => true]);
    }

    public function toggle(array $params = []): void
    {
        $this->validateCsrf();
        $id         = (int)($params['id'] ?? 0);
        $category   = (new Category())->find($id);
        $newStatus  = $category ? ($category['is_active'] ? 0 : 1) : 1;
        (new Category())->update(['is_active' => $newStatus], '`id` = ?', [$id]);
        $this->json(['success' => true, 'is_active' => $newStatus]);
    }
}
