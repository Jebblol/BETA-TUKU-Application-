<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

/**
 * UserController Class
 * Manages user accounts for TUKU POS (Admin only):
 * Registering cashiers/admins, role assignment, and active status toggling.
 */
class UserController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * List all registered staff accounts
     */
    public function index(): void
    {
        $this->requireAdmin();

        $users = $this->userModel->getAll();

        $this->render('users/index', [
            'title'      => 'Manage Staff Users — TUKU POS',
            'users'      => $users,
            'csrf_token' => $this->getCsrfToken(),
            'message'    => $_SESSION['flash_message'] ?? null,
            'error'      => $_SESSION['form_error'] ?? null,
        ]);

        unset($_SESSION['flash_message'], $_SESSION['form_error']);
    }

    /**
     * Create new staff user
     */
    public function store(): void
    {
        $this->requireAdmin();

        if (!$this->validateCsrf()) {
            $_SESSION['form_error'] = 'Invalid session token.';
            $this->redirect('/users');
        }

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $name     = trim($_POST['name'] ?? '');
        $role     = in_array($_POST['role'] ?? '', ['admin', 'cashier']) ? $_POST['role'] : 'cashier';

        if (empty($username) || empty($password) || empty($name)) {
            $_SESSION['form_error'] = 'All fields are required.';
            $this->redirect('/users');
        }

        // Check if username already exists
        if ($this->userModel->findByUsername($username)) {
            $_SESSION['form_error'] = 'Username is already taken by another staff member.';
            $this->redirect('/users');
        }

        $this->userModel->create([
            'username'  => $username,
            'password'  => $password,
            'name'      => $name,
            'role'      => $role,
            'is_active' => 1,
        ]);

        $_SESSION['flash_message'] = 'New staff member registered successfully!';
        $this->redirect('/users');
    }
}
