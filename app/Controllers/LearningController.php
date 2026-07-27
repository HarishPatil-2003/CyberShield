<?php
/**
 * CyberShield - Learning Controller
 */

require_once APP_PATH . '/Models/LearningTip.php';
require_once APP_PATH . '/Models/Category.php';

class LearningController extends Controller
{
    public function index(array $params = []): void
    {
        $tipModel = new LearningTip();
        $page     = max(1, (int)$this->get('page', 1));
        $search   = $this->get('search', '');
        $category = $this->get('category', '');
        $difficulty = $this->get('difficulty', '');
        $type     = $this->get('type', '');
        $perPage  = (int)setting('tips_per_page', 12);

        $paginated   = $tipModel->getPaginated($page, $perPage, $search, $category, $difficulty, $type);
        $categories  = (new Category())->getActiveWithCounts();
        $featured    = $tipModel->getFeatured(3);

        $this->view('learning.index', [
            'title'      => 'Learning Center — CyberShield',
            'paginated'  => $paginated,
            'categories' => $categories,
            'featured'   => $featured,
            'filters'    => compact('search', 'category', 'difficulty', 'type'),
        ]);
    }

    public function tip(array $params = []): void
    {
        $tipId    = (int)($params['id'] ?? 0);
        $userId   = $this->userId();
        $tipModel = new LearningTip();
        $tip      = $tipModel->getDetail($tipId, $userId);

        if (!$tip) $this->abort(404, 'Learning tip not found');

        $this->view('learning.article', [
            'title'  => $tip['title'] . ' — CyberShield',
            'tip'    => $tip,
        ]);
    }

    public function article(array $params = []): void
    {
        $this->tip($params);
    }

    public function video(array $params = []): void
    {
        $videoId = (int)($params['id'] ?? 0);
        $db      = Database::getInstance();
        $stmt    = $db->prepare(
            "SELECT v.*, c.name AS category_name FROM videos v
             LEFT JOIN categories c ON c.id = v.category_id
             WHERE v.id = ? AND v.is_active = 1"
        );
        $stmt->execute([$videoId]);
        $video = $stmt->fetch();

        if (!$video) $this->abort(404, 'Video not found');

        // Increment views
        $db->prepare("UPDATE videos SET views = views + 1 WHERE id = ?")->execute([$videoId]);

        $this->view('learning.video', [
            'title' => $video['title'] . ' — CyberShield',
            'video' => $video,
        ]);
    }

    public function bookmarks(array $params = []): void
    {
        $userId = $this->userId();
        $db     = Database::getInstance();
        $stmt   = $db->prepare(
            "SELECT bm.*, lt.title, lt.content, lt.tip_type, lt.icon, lt.color,
                    lt.read_time, lt.difficulty
             FROM bookmarks bm
             JOIN learning_tips lt ON lt.id = bm.content_id AND bm.content_type = 'tip'
             WHERE bm.user_id = ?
             ORDER BY bm.created_at DESC"
        );
        $stmt->execute([$userId]);
        $bookmarks = $stmt->fetchAll();

        $this->view('learning.bookmarks', [
            'title'     => 'Bookmarks — CyberShield',
            'bookmarks' => $bookmarks,
        ]);
    }

    public function bookmark(array $params = []): void
    {
        $this->validateCsrf();
        $userId      = $this->userId();
        $contentType = $this->post('content_type', 'tip');
        $contentId   = (int)$this->post('content_id', 0);
        $db          = Database::getInstance();

        // Toggle bookmark
        $existing = $db->prepare(
            "SELECT id FROM bookmarks WHERE user_id = ? AND content_type = ? AND content_id = ?"
        );
        $existing->execute([$userId, $contentType, $contentId]);

        if ($existing->fetch()) {
            $db->prepare("DELETE FROM bookmarks WHERE user_id = ? AND content_type = ? AND content_id = ?")
               ->execute([$userId, $contentType, $contentId]);
            $this->json(['success' => true, 'bookmarked' => false]);
        } else {
            $db->prepare("INSERT INTO bookmarks (user_id, content_type, content_id) VALUES (?, ?, ?)")
               ->execute([$userId, $contentType, $contentId]);
            $this->json(['success' => true, 'bookmarked' => true]);
        }
    }

    public function like(array $params = []): void
    {
        $this->validateCsrf();
        $tipId  = (int)$this->post('tip_id', 0);
        $userId = $this->userId();
        $result = (new LearningTip())->toggleLike($tipId, $userId);
        $this->json(['success' => true, ...$result]);
    }

    public function search(array $params = []): void
    {
        $query   = trim($this->get('q', ''));
        $tipModel = new LearningTip();

        if (strlen($query) < 2) {
            $this->json(['results' => []]);
        }

        $results = $tipModel->getPaginated(1, 10, $query);
        $this->json(['results' => $results['data']]);
    }
}
