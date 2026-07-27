<?php
/**
 * CyberShield - Home Controller
 */

require_once APP_PATH . '/Models/Quiz.php';
require_once APP_PATH . '/Models/Category.php';
require_once APP_PATH . '/Models/LearningTip.php';

class HomeController extends Controller
{
    public function index(array $params = []): void
    {
        $quizModel     = new Quiz();
        $categoryModel = new Category();
        $tipModel      = new LearningTip();

        $data = [
            'title'          => setting('site_name', 'CyberShield') . ' — ' . setting('site_tagline', 'Cybersecurity Awareness Portal'),
            'categories'     => $categoryModel->getActiveWithCounts(),
            'popular_quizzes'=> $quizModel->getPopular(6),
            'featured_tips'  => $tipModel->getFeatured(3),
            'stats'          => $this->getPlatformStats(),
        ];

        $this->view('home.index', $data, 'main');
    }

    public function about(array $params = []): void
    {
        $this->view('home.about', ['title' => 'About CyberShield'], 'main');
    }

    public function newsletter(array $params = []): void
    {
        $this->validateCsrf();
        $email = filter_var($this->post('email', ''), FILTER_VALIDATE_EMAIL);

        if (!$email) {
            $this->json(['success' => false, 'message' => 'Invalid email address.']);
        }

        // In production, save to a mailing list table
        $this->json(['success' => true, 'message' => 'Thank you for subscribing!']);
    }

    public function contact(array $params = []): void
    {
        $this->validateCsrf();
        $name    = trim($this->post('name', ''));
        $email   = filter_var($this->post('email', ''), FILTER_VALIDATE_EMAIL);
        $message = trim($this->post('message', ''));

        if (!$name || !$email || !$message) {
            $this->json(['success' => false, 'message' => 'All fields are required.']);
        }

        // Log it
        require_once APP_PATH . '/Models/ActivityLog.php';
        (new ActivityLog())->log('contact_form', "Contact from {$name} <{$email}>: " . substr($message, 0, 100), null);

        $this->json(['success' => true, 'message' => 'Message sent! We will get back to you soon.']);
    }

    private function getPlatformStats(): array
    {
        try {
            $db = Database::getInstance();
            return [
                'users'   => (int)$db->query("SELECT COUNT(*) FROM users WHERE role_id = 2")->fetchColumn(),
                'quizzes' => (int)$db->query("SELECT COUNT(*) FROM quizzes WHERE is_active = 1")->fetchColumn(),
                'tips'    => (int)$db->query("SELECT COUNT(*) FROM learning_tips WHERE is_active = 1")->fetchColumn(),
                'results' => (int)$db->query("SELECT COUNT(*) FROM results")->fetchColumn(),
            ];
        } catch (Exception $e) {
            return ['users' => 0, 'quizzes' => 0, 'tips' => 0, 'results' => 0];
        }
    }
}
