<?php
require_once __DIR__ . '/../models/AuthModel.php';

class AuthController extends Controller
{
    private AuthModel $users;

    public function __construct()
    {
        $this->users = new AuthModel();
    }
    public function registerForm(): void
    {
        $this->view('register', ['errors' => [], 'old' => []]);
    }

    public function register(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confim = $_POST['password_confirmation'] ?? '';

        $errors = [];
        if ($name === '') {
            $errors['name'] = 'Name is required';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Name > 100';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email address';
        } elseif ($this->users->findByEmail($email)) {
            $errors['email'] = 'Email is already registered';
        }
        if (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters';
        }

        if ($password !== $confim) {
            $errors['password_confirmation'] = 'Passwords do not match';
        }

        if ($errors) {
            $this->view('register', [
                'errors' => $errors,
                'old' => ['name' => $name, 'email' => $email],
            ]);
            return;
        }

        $this->users->register($name, $email, password_hash($password, PASSWORD_DEFAULT));

        header('Location: /login');
        exit;
    }

    public function loginForm(): void
    {
        $this->view('login', ['error' => null, 'email' => '']);
    }
    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->users->login($email, $password);

        if (!$user) {
            $this->view('login', ['error' => 'Invalid email or password', 'email' => $email]);
            return;
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        header('Location: /account');
        exit;
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        header('Location: /');
        exit;
    }

    public function index(): void
    {
        $this->view('account', [
            'title' => 'My Account'
        ]);
    }
}