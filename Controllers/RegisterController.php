<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['register_csrf_token'])) {
    $_SESSION['register_csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['register_csrf_token'];
$form = [
    'full_name' => '',
    'phone' => '',
    'email' => '',
    'address' => '',
];
$errors = [];
$success = false;
$agreePolicy = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($form) as $field) {
        $value = $_POST[$field] ?? '';
        $form[$field] = is_string($value) ? trim($value) : '';
    }

    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $password = is_string($password) ? $password : '';
    $confirmPassword = is_string($confirmPassword) ? $confirmPassword : '';
    $submittedToken = $_POST['csrf_token'] ?? '';
    $agreePolicy = isset($_POST['agree_policy'])
        && is_string($_POST['agree_policy'])
        && $_POST['agree_policy'] === '1';

    if (!is_string($submittedToken) || !hash_equals($csrfToken, $submittedToken)) {
        $errors[] = 'Phiên đăng ký không hợp lệ. Vui lòng tải lại trang và thử lại.';
    }
    if ($form['full_name'] === '' || strlen($form['full_name']) > 100) {
        $errors[] = 'Vui lòng nhập họ tên không quá 100 ký tự.';
    }
    if ($form['phone'] === '' || strlen($form['phone']) > 20) {
        $errors[] = 'Vui lòng nhập số điện thoại không quá 20 ký tự.';
    }
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 100) {
        $errors[] = 'Vui lòng nhập địa chỉ email hợp lệ (tối đa 100 ký tự).';
    }
    if ($form['address'] === '' || strlen($form['address']) > 255) {
        $errors[] = 'Vui lòng nhập địa chỉ không quá 255 ký tự.';
    }
    if (strlen($password) < 8 || strlen($password) > 72) {
        $errors[] = 'Mật khẩu phải có từ 8 đến 72 ký tự.';
    }
    if (!hash_equals($password, $confirmPassword)) {
        $errors[] = 'Mật khẩu xác nhận không khớp.';
    }
    if (!$agreePolicy) {
        $errors[] = 'Vui lòng đồng ý với chính sách mượn và trả sách.';
    }

    if (!$errors) {
        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../Models/User.php';

        $userModel = new User($conn);

        if ($userModel->emailExists($form['email'])) {
            $errors[] = 'Email này đã được sử dụng. Vui lòng đăng nhập hoặc dùng email khác.';
        } else {
            try {
                $userModel->createMember($form, password_hash($password, PASSWORD_DEFAULT));
                $success = true;
                $form = array_fill_keys(array_keys($form), '');
                $agreePolicy = false;
                $_SESSION['register_csrf_token'] = bin2hex(random_bytes(32));
                $csrfToken = $_SESSION['register_csrf_token'];
            } catch (mysqli_sql_exception $exception) {
                if ((int) $exception->getCode() === 1062) {
                    $errors[] = 'Thông tin tài khoản đã tồn tại. Vui lòng kiểm tra lại email.';
                } else {
                    throw $exception;
                }
            }
        }
    }
}

require __DIR__ . '/../Views/Register.php';
