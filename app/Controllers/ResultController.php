<?php
/**
 * CyberShield - Result Controller
 */

require_once APP_PATH . '/Models/Result.php';
require_once APP_PATH . '/Models/LearningTip.php';
require_once APP_PATH . '/Models/Certificate.php';

class ResultController extends Controller
{
    public function show(array $params = []): void
    {
        $resultId    = (int)($params['resultId'] ?? 0);
        $userId      = $this->userId();
        $resultModel = new Result();

        $result = $resultModel->getDetail($resultId, $userId);
        if (!$result) $this->abort(404, 'Result not found');

        $reviewAnswers = $resultModel->getAnswerReview($result['attempt_id']);
        $weakCats      = $resultModel->getWeakCategories($userId, 3);
        $weakCatIds    = array_column($weakCats, 'id');
        $recommendations = (new LearningTip())->getRecommended($weakCatIds, 3);

        // Check for certificate
        $cert = null;
        if ($result['passed']) {
            $cert = (new Certificate())->queryOne(
                "SELECT * FROM certificates WHERE result_id = ?", [$resultId]
            );
        }

        $this->view('result.index', [
            'title'           => 'Quiz Result — CyberShield',
            'result'          => $result,
            'review_answers'  => $reviewAnswers,
            'weak_categories' => $weakCats,
            'recommendations' => $recommendations,
            'certificate'     => $cert,
        ]);
    }

    public function history(array $params = []): void
    {
        $userId  = $this->userId();
        $results = (new Result())->getUserHistory($userId, 30);

        $this->view('result.history', [
            'title'   => 'Quiz History — CyberShield',
            'results' => $results,
        ]);
    }
}
