<?php
/**
 * CyberShield - Certificate Model
 */

class Certificate extends Model
{
    protected string $table = 'certificates';

    /**
     * Get certificate with full details.
     */
    public function getDetail(string $certId): ?array
    {
        return $this->queryOne(
            "SELECT cert.*, u.full_name, u.username, u.avatar,
                    q.title AS quiz_title, q.difficulty,
                    c.name AS category_name,
                    r.percentage, r.score, r.max_score, r.completed_at
             FROM certificates cert
             JOIN users u ON u.id = cert.user_id
             JOIN quizzes q ON q.id = cert.quiz_id
             JOIN categories c ON c.id = q.category_id
             JOIN results r ON r.id = cert.result_id
             WHERE cert.certificate_id = ?",
            [$certId]
        );
    }

    /**
     * Issue a certificate for a passed quiz.
     */
    public function issue(int $userId, int $quizId, int $resultId): string
    {
        // Check if already issued for this result
        $existing = $this->queryOne(
            "SELECT certificate_id FROM certificates WHERE result_id = ?",
            [$resultId]
        );
        if ($existing) return $existing['certificate_id'];

        $certId = SecurityHelper::certId();
        $this->insert([
            'user_id'        => $userId,
            'quiz_id'        => $quizId,
            'result_id'      => $resultId,
            'certificate_id' => $certId,
        ]);

        return $certId;
    }

    /**
     * Get all certificates for a user.
     */
    public function getUserCertificates(int $userId): array
    {
        return $this->query(
            "SELECT cert.*, q.title AS quiz_title, c.name AS category_name, r.percentage
             FROM certificates cert
             JOIN quizzes q ON q.id = cert.quiz_id
             JOIN categories c ON c.id = q.category_id
             JOIN results r ON r.id = cert.result_id
             WHERE cert.user_id = ? AND cert.is_valid = 1
             ORDER BY cert.issued_at DESC",
            [$userId]
        );
    }
}
