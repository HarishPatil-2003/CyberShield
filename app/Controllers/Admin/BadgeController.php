<?php
/**
 * CyberShield - Admin Badge Controller
 */

require_once APP_PATH . '/Models/Badge.php';

class BadgeController extends Controller
{
    public function index(array $params = []): void
    {
        $badges = (new Badge())->getAllActive();
        $this->view('admin.badges.index', [
            'title'  => 'Manage Badges — CyberShield Admin',
            'badges' => $badges,
        ], 'admin');
    }

    public function store(array $params = []): void
    {
        $this->validateCsrf();
        (new Badge())->insert([
            'name'          => trim($this->post('name', '')),
            'slug'          => strtolower(str_replace(' ', '-', $this->post('name', ''))),
            'description'   => trim($this->post('description', '')),
            'icon'          => trim($this->post('icon', 'fa-medal')),
            'color'         => trim($this->post('color', '#f59e0b')),
            'criteria_type' => $this->post('criteria_type', 'quiz_complete'),
            'criteria_value'=> (int)$this->post('criteria_value', 1),
            'xp_bonus'      => (int)$this->post('xp_bonus', 25),
            'rarity'        => $this->post('rarity', 'common'),
        ]);
        $this->flash('success', 'Badge created!');
        $this->redirect(url('admin/badges'));
    }

    public function update(array $params = []): void
    {
        $this->validateCsrf();
        $id = (int)($params['id'] ?? 0);
        (new Badge())->update([
            'name'          => trim($this->post('name', '')),
            'description'   => trim($this->post('description', '')),
            'icon'          => trim($this->post('icon', 'fa-medal')),
            'color'         => trim($this->post('color', '#f59e0b')),
            'criteria_type' => $this->post('criteria_type', 'quiz_complete'),
            'criteria_value'=> (int)$this->post('criteria_value', 1),
            'xp_bonus'      => (int)$this->post('xp_bonus', 25),
            'rarity'        => $this->post('rarity', 'common'),
        ], '`id` = ?', [$id]);
        $this->json(['success' => true]);
    }

    public function delete(array $params = []): void
    {
        $this->validateCsrf();
        (new Badge())->delete('`id` = ?', [(int)($params['id'] ?? 0)]);
        $this->json(['success' => true]);
    }
}
