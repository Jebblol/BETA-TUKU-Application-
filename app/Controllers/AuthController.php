<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

/**
 * AuthController Class
 * Manages user authentication (Login and Logout) for cashier and admin roles.
 * Utilizes $_SESSION, $_POST, and PHP's native password_verify().
 */
class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Display login form view
     */
    public function showLogin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            if (!is_dir('/tmp/php_sessions')) {
                @mkdir('/tmp/php_sessions', 0777, true);
            }
            ini_set('session.save_path', '/tmp/php_sessions');
            session_start();
        }

        // If user already logged in, redirect to POS or Dashboard
        if (!empty($_SESSION['user_id'])) {
            $this->redirect($_SESSION['role'] === 'admin' ? '/dashboard' : '/pos');
        }

        $this->render('auth/login', [
            'title'      => 'Staff Login — TUKU POS',
            'csrf_token' => $this->getCsrfToken(),
            'error'      => $_SESSION['auth_error'] ?? null,
        ]);

        unset($_SESSION['auth_error']);
    }

    /**
     * Process POST login credentials
     */
    public function processLogin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!$this->validateCsrf()) {
            $_SESSION['auth_error'] = 'Invalid session token. Please try again.';
            $this->redirect('/login');
        }

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($username) || empty($password)) {
            $_SESSION['auth_error'] = 'Both username and password are required.';
            $this->redirect('/login');
        }

        $user = $this->userModel->authenticate($username, $password);

        if (!$user) {
            $_SESSION['auth_error'] = 'Invalid username or password.';
            $this->redirect('/login');
        }

        // Regenerate session ID to prevent Session Fixation Attacks
        session_regenerate_id(true);

        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name']     = $user['name'];
        $_SESSION['role']     = $user['role'];

        // Store non-sensitive username in Cookie for convenience
        setcookie('tuku_last_user', $user['name'], [
            'expires'  => time() + (86400 * 30),
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        $this->redirect($user['role'] === 'admin' ? '/dashboard' : '/pos');
    }

    /**
     * Sign out user and destroy $_SESSION data
     */
    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();
        $this->redirect('/login');
    }
}
