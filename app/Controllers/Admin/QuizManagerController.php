<?php
/**
 * CyberShield - Admin Quiz Manager Controller
 */

require_once APP_PATH . '/Models/Quiz.php';
require_once APP_PATH . '/Models/Category.php';

class QuizManagerController extends Controller
{
    private Quiz $quizModel;

    public function __construct()
    {
        $this->quizModel = new Quiz();
    }

    public function index(array $params = []): void
    {
        $page   = max(1, (int)$this->get('page', 1));
        $search = $this->get('search', '');
        $data   = $this->quizModel->getPaginated($page, 15, $search);

        $this->view('admin.quizzes.index', [
            'title'     => 'Manage Quizzes — CyberShield Admin',
            'paginated' => $data,
            'search'    => $search,
        ], 'admin');
    }

    public function create(array $params = []): void
    {
        $this->view('admin.quizzes.create', [
            'title'      => 'Create Quiz — CyberShield Admin',
            'categories' => (new Category())->all(),
        ], 'admin');
    }

    public function store(array $params = []): void
    {
        $this->validateCsrf();
        $data = [
            'category_id'     => (int)$this->post('category_id', 0),
            'title'           => trim($this->post('title', '')),
            'description'     => trim($this->post('description', '')),
            'difficulty'      => $this->post('difficulty', 'beginner'),
            'time_limit'      => (int)$this->post('time_limit', 600),
            'pass_score'      => (int)$this->post('pass_score', 60),
            'xp_reward'       => (int)$this->post('xp_reward', 50),
            'attempts_allowed'=> (int)$this->post('attempts_allowed', 0),
            'show_answers'    => (int)($this->post('show_answers', '1') === '1'),
            'is_active'       => 1,
            'created_by'      => $this->userId(),
        ];

        $quizId = $this->quizModel->insert($data);
        $this->flash('success', 'Quiz created! Now add questions to it.');
        $this->redirect(url('admin/questions?quiz_id=' . $quizId));
    }

    public function edit(array $params = []): void
    {
        $quizId = (int)($params['id'] ?? 0);
        $quiz   = $this->quizModel->find($quizId);
        if (!$quiz) $this->abort(404);

        $this->view('admin.quizzes.edit', [
            'title'      => 'Edit Quiz — CyberShield Admin',
            'quiz'       => $quiz,
            'categories' => (new Category())->all(),
        ], 'admin');
    }

    public function update(array $params = []): void
    {
        $this->validateCsrf();
        $quizId = (int)($params['id'] ?? 0);
        $data   = [
            'category_id' => (int)$this->post('category_id', 0),
            'title'       => trim($this->post('title', '')),
            'description' => trim($this->post('description', '')),
            'difficulty'  => $this->post('difficulty', 'beginner'),
            'time_limit'  => (int)$this->post('time_limit', 600),
            'pass_score'  => (int)$this->post('pass_score', 60),
            'xp_reward'   => (int)$this->post('xp_reward', 50),
            'is_active'   => (int)($this->post('is_active', '1') === '1'),
            'show_answers'=> (int)($this->post('show_answers', '1') === '1'),
        ];
        $this->quizModel->update($data, '`id` = ?', [$quizId]);
        $this->flash('success', 'Quiz updated!');
        $this->redirect(url('admin/quizzes'));
    }

    public function delete(array $params = []): void
    {
        $this->validateCsrf();
        $quizId = (int)($params['id'] ?? 0);
        $this->quizModel->delete('`id` = ?', [$quizId]);
        $this->json(['success' => true]);
    }

    public function toggle(array $params = []): void
    {
        $this->validateCsrf();
        $quizId = (int)($params['id'] ?? 0);
        $quiz   = $this->quizModel->find($quizId);
        $newStatus = $quiz ? ($quiz['is_active'] ? 0 : 1) : 1;
        $this->quizModel->update(['is_active' => $newStatus], '`id` = ?', [$quizId]);
        $this->json(['success' => true, 'is_active' => $newStatus]);
    }
}
