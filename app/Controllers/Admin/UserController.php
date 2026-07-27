<?php
/**
 * CyberShield - Admin User Controller
 */

require_once APP_PATH . '/Models/User.php';
require_once APP_PATH . '/Models/ActivityLog.php';

class UserController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index(array $params = []): void
    {
        $page   = max(1, (int)$this->get('page', 1));
        $search = $this->get('search', '');
        $data   = $this->userModel->getPaginated($page, 15, $search);

        $this->view('admin.users.index', [
            'title'    => 'Manage Users — CyberShield Admin',
            'paginated'=> $data,
            'search'   => $search,
        ], 'admin');
    }

    public function create(array $params = []): void
    {
        $this->view('admin.users.create', ['title' => 'Create User — CyberShield Admin'], 'admin');
    }

    public function store(array $params = []): void
    {
        $this->validateCsrf();
        $username = trim($this->post('username', ''));
        $email    = strtolower(trim($this->post('email', '')));
        $password = $this->post('password', '');
        $fullName = trim($this->post('full_name', ''));
        $roleId   = (int)$this->post('role_id', 2);

        $errors = [];
        if (strlen($username) < 3) $errors[] = 'Username must be at least 3 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';
        if ($this->userModel->usernameExists($username)) $errors[] = 'Username already taken.';
        if ($this->userModel->emailExists($email)) $errors[] = 'Email already registered.';

        if ($errors) {
            $this->flash('error', implode('<br>', $errors));
            $this->redirect(url('admin/users/create'));
        }

        $userId = $this->userModel->insert([
            'username'       => $username,
            'email'          => $email,
            'password'       => SecurityHelper::hashPassword($password ?: generate_token(8)),
            'full_name'      => $fullName ?: $username,
            'role_id'        => $roleId,
            'email_verified' => 1,
        ]);

        (new ActivityLog())->log('admin_create_user', "Admin created user: {$username}", $this->userId());
        $this->flash('success', 'User created successfully!');
        $this->redirect(url('admin/users'));
    }

    public function edit(array $params = []): void
    {
        $userId = (int)($params['id'] ?? 0);
        $user   = $this->userModel->find($userId);
        if (!$user) $this->abort(404);

        $this->view('admin.users.edit', [
            'title'     => 'Edit User — CyberShield Admin',
            'edit_user' => $user,
        ], 'admin');
    }

    public function update(array $params = []): void
    {
        $this->validateCsrf();
        $userId   = (int)($params['id'] ?? 0);
        $fullName = trim($this->post('full_name', ''));
        $email    = strtolower(trim($this->post('email', '')));
        $roleId   = (int)$this->post('role_id', 2);
        $isActive = (int)($this->post('is_active', '1') === '1');

        $updateData = ['full_name' => $fullName, 'email' => $email, 'role_id' => $roleId, 'is_active' => $isActive];

        $newPass = $this->post('new_password', '');
        if ($newPass) {
            $updateData['password'] = SecurityHelper::hashPassword($newPass);
        }

        $this->userModel->update($updateData, '`id` = ?', [$userId]);
        (new ActivityLog())->log('admin_update_user', "Admin updated user #{$userId}", $this->userId());
        $this->flash('success', 'User updated.');
        $this->redirect(url('admin/users'));
    }

    public function delete(array $params = []): void
    {
        $this->validateCsrf();
        $userId = (int)($params['id'] ?? 0);
        if ($userId === $this->userId()) {
            $this->json(['success' => false, 'message' => 'Cannot delete your own account.']);
        }
        $this->userModel->delete('`id` = ?', [$userId]);
        (new ActivityLog())->log('admin_delete_user', "Admin deleted user #{$userId}", $this->userId());
        $this->json(['success' => true]);
    }

    public function toggle(array $params = []): void
    {
        $this->validateCsrf();
        $userId  = (int)($params['id'] ?? 0);
        $user    = $this->userModel->find($userId);
        $newStatus = $user ? ($user['is_active'] ? 0 : 1) : 1;
        $this->userModel->update(['is_active' => $newStatus], '`id` = ?', [$userId]);
        $this->json(['success' => true, 'is_active' => $newStatus]);
    }
}
