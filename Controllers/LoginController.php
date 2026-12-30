<?php

require_once __DIR__ . '/../Models/user.php';

class LoginController
{
    private $users;

    public function __construct(mysqli $connection)
    {
        $this->users = new User($connection);
    }

    public function login()
    {
        $errors = [];
        $email = '';
        $scriptPath = $_SERVER['SCRIPT_NAME'] ?? '/core/index.php';
        $loginUrl = $scriptPath . '?route=login';
        $appRootUrl = dirname(dirname($scriptPath));
        $loginCssUrl = rtrim($appRootUrl, '/') . '/public/css/login.css';
        $success = $_SESSION['login_success'] ?? '';
        unset($_SESSION['login_success']);

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                $errors[] = 'Enter a valid email address.';
            }

            if ($password === '') {
                $errors[] = 'Password is required.';
            }

            if ($errors === []) {
                $user = $this->users->verifyUser($email, $password);

                if ($user === null) {
                    $errors[] = 'Invalid email or password.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['UserID'];
                    $_SESSION['user_email'] = $user['Email'];
                    $_SESSION['user_name'] = $user['UserName'];
                    $_SESSION['user_role'] = $user['Role'];
                    $_SESSION['user_status'] = $user['Status'];
                    $_SESSION['user_phone'] = $user['Phone'];
                    $_SESSION['user_register_date'] = $user['CreatedAt'];
                    $_SESSION['login_success'] = 'Signed in successfully.';

                    header('Location: ' . $loginUrl);
                    exit;
                }
            }
        }

        require __DIR__ . '/../Views/login.php';
    }
}
