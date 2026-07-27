<?php
/**
 * CyberShield - Certificate Controller
 */

require_once APP_PATH . '/Models/Certificate.php';

class CertificateController extends Controller
{
    public function view(array $params = []): void
    {
        $certId = $params['certId'] ?? '';
        $userId = $this->userId();
        $cert   = (new Certificate())->getDetail($certId);

        if (!$cert || !$cert['is_valid']) $this->abort(404, 'Certificate not found');
        if ((int)$cert['user_id'] !== $userId) $this->abort(403, 'Access denied');

        $this->view('certificate.index', [
            'title' => 'Certificate of Completion — CyberShield',
            'cert'  => $cert,
        ]);
    }

    public function download(array $params = []): void
    {
        $certId = $params['certId'] ?? '';
        $userId = $this->userId();
        $cert   = (new Certificate())->getDetail($certId);

        if (!$cert || !$cert['is_valid']) $this->abort(404);
        if ((int)$cert['user_id'] !== $userId) $this->abort(403);

        // Generate printable HTML certificate as download
        ob_start();
        require VIEW_PATH . '/certificate/print.php';
        $html = ob_get_clean();

        Response::setHeader('Content-Type', 'text/html; charset=UTF-8');
        Response::setHeader('Content-Disposition', 'attachment; filename="CyberShield-Certificate-' . $certId . '.html"');
        echo $html;
        exit;
    }

    public function verify(array $params = []): void
    {
        $certId = $params['certId'] ?? '';
        $cert   = (new Certificate())->getDetail($certId);

        $this->view('certificate.verify', [
            'title'  => 'Verify Certificate — CyberShield',
            'cert'   => $cert,
            'certId' => $certId,
        ], 'main');
    }
}
