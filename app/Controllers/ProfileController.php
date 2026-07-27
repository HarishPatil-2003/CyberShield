<?php
/**
 * CyberShield - Profile Controller
 */

require_once APP_PATH . '/Models/User.php';
require_once APP_PATH . '/Models/Result.php';
require_once APP_PATH . '/Models/Badge.php';
require_once APP_PATH . '/Models/Certificate.php';
require_once APP_PATH . '/Models/ActivityLog.php';

class ProfileController extends Controller
{
    public function index(array $params = []): void
    {
        $userId      = $this->userId();
        $userModel   = new User();
        $user        = $userModel->findWithRole($userId);
        $badges      = (new Badge())->getUserBadges($userId);
        $results     = (new Result())->getUserHistory($userId, 20);
        $certs       = (new Certificate())->getUserCertificates($userId);
        $activity    = (new ActivityLog())->getForUser($userId, 10);
        $stats       = $userModel->getDashboardStats($userId);

        $this->view('profile.index', [
            'title'       => 'My Profile — CyberShield',
            'profile_user'=> $user,
            'badges'      => $badges,
            'results'     => $results,
            'certificates'=> $certs,
            'activity'    => $activity,
            'stats'       => $stats,
        ]);
    }

    public function view(array $params = []): void
    {
        $username    = $params['username'] ?? '';
        $userModel   = new User();
        $profileUser = $userModel->findByUsername($username);

        if (!$profileUser || !$profileUser['is_active']) $this->abort(404, 'User not found');

        $userId  = $profileUser['id'];
        $badges  = (new Badge())->getUserBadges($userId);
        $results = (new Result())->getUserHistory($userId, 10);
        $stats   = $userModel->getDashboardStats($userId);

        $this->view('profile.view', [
            'title'        => $profileUser['username'] . "'s Profile — CyberShield",
            'profile_user' => $profileUser,
            'badges'       => $badges,
            'results'      => $results,
            'stats'        => $stats,
        ]);
    }

    public function update(array $params = []): void
    {
        $this->validateCsrf();
        $userId    = $this->userId();
        $fullName  = trim($this->post('full_name', ''));
        $bio       = trim($this->post('bio', ''));
        $username  = trim($this->post('username', ''));
        $userModel = new User();

        $errors = [];
        if (strlen($username) < 3) $errors[] = 'Username must be at least 3 characters.';
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) $errors[] = 'Invalid username format.';
        if ($userModel->usernameExists($username, $userId)) $errors[] = 'Username already taken.';

        if ($errors) {
            $this->flash('error', implode('<br>', $errors));
            $this->redirect(url('profile'));
        }

        $userModel->update(
            ['full_name' => $fullName, 'bio' => $bio, 'username' => $username],
            '`id` = ?',
            [$userId]
        );

        // Refresh session user
        $user = $userModel->findWithRole($userId);
        Session::set('user', $user);

        (new ActivityLog())->log('profile_updated', 'Profile updated', $userId);
        $this->flash('success', 'Profile updated successfully!');
        $this->redirect(url('profile'));
    }

    public function updateAvatar(array $params = []): void
    {
        $this->validateCsrf();
        $userId = $this->userId();

        if (empty($_FILES['avatar']['name'])) {
            $this->json(['success' => false, 'message' => 'No file uploaded.']);
        }

        $filename = FileHelper::uploadAvatar($_FILES['avatar']);
        if (!$filename) {
            $this->json(['success' => false, 'message' => 'Invalid file. Use JPEG, PNG, or WebP under 2MB.']);
        }

        // Delete old avatar
        $user = (new User())->find($userId);
        if ($user && $user['avatar'] !== 'default.png') {
            FileHelper::deleteFile($user['avatar']);
        }

        (new User())->update(['avatar' => $filename], '`id` = ?', [$userId]);

        // Update session
        $freshUser           = (new User())->findWithRole($userId);
        Session::set('user', $freshUser);

        $this->json(['success' => true, 'avatar_url' => avatar_url($filename)]);
    }

    public function settings(array $params = []): void
    {
        $user = (new User())->find($this->userId());
        $this->view('profile.settings', [
            'title'       => 'Settings — CyberShield',
            'profile_user'=> $user,
        ]);
    }

    public function saveSettings(array $params = []): void
    {
        $this->validateCsrf();
        $userId  = $this->userId();
        $theme   = $this->post('theme', 'dark');
        $lang    = $this->post('language', 'en');
        $notifs  = $this->post('notification_enabled', '0') === '1' ? 1 : 0;

        (new User())->update(
            ['theme' => $theme, 'language' => $lang, 'notification_enabled' => $notifs],
            '`id` = ?',
            [$userId]
        );

        $user = (new User())->findWithRole($userId);
        Session::set('user', $user);

        $this->flash('success', 'Settings saved.');
        $this->redirect(url('profile/settings'));
    }

    public function changePassword(array $params = []): void
    {
        $this->validateCsrf();
        $userId    = $this->userId();
        $current   = $this->post('current_password', '');
        $new       = $this->post('new_password', '');
        $confirm   = $this->post('confirm_password', '');
        $userModel = new User();

        $user = $userModel->find($userId);
        if (!SecurityHelper::verifyPassword($current, $user['password'])) {
            $this->flash('error', 'Current password is incorrect.');
            $this->redirect(url('profile/settings'));
        }

        if ($new !== $confirm) {
            $this->flash('error', 'New passwords do not match.');
            $this->redirect(url('profile/settings'));
        }

        $errors = SecurityHelper::validatePassword($new);
        if ($errors) {
            $this->flash('error', implode('<br>', $errors));
            $this->redirect(url('profile/settings'));
        }

        $userModel->update(['password' => SecurityHelper::hashPassword($new)], '`id` = ?', [$userId]);
        (new ActivityLog())->log('password_changed', 'Password changed', $userId);
        $this->flash('success', 'Password changed successfully!');
        $this->redirect(url('profile/settings'));
    }
}
