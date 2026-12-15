<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

/**
 * AuthController handles staff login and logout sessions.
 */
class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLogin(): void
    {
        self::startSession();

        if (!empty($_SESSION['user_id'])) {
            $this->redirect(self::isAdmin() ? '/dashboard' : '/pos');
        }

        $this->render('auth/login', [
            'title'      => 'Staff Login — TUKU POS',
            'csrf_token' => $this->getCsrfToken(),
            'error'      => $_SESSION['auth_error'] ?? null,
        ]);

        unset($_SESSION['auth_error']);
    }

    public function processLogin(): void
    {
        self::startSession();

        if (!$this->validateCsrf()) {
            $_SESSION['auth_error'] = 'Invalid session token. Please try again.';
            $this->redirect('/login');
        }

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $_SESSION['auth_error'] = 'Both username and password are required.';
            $this->redirect('/login');
        }

        $user = $this->userModel->authenticate($username, $password);
        if (!$user) {
            $_SESSION['auth_error'] = 'Invalid username or password.';
            $this->redirect('/login');
        }

        session_regenerate_id(true);
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name']     = $user['name'];
        $_SESSION['role']     = $user['role'];

        setcookie('tuku_last_user', $user['name'], [
            'expires'  => time() + (86400 * 30),
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        $this->redirect($user['role'] === 'admin' ? '/dashboard' : '/pos');
    }

    public function logout(): void
    {
        self::startSession();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        $this->redirect('/login');
    }
}
