<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../core/Mailer.php';

class AuthController
{
    public function showRegister()
    {
        session_start();
        require __DIR__ . '/../views/auth/register.php';
    }

    public function register()
    {
        session_start();

        if (!Csrf::verify($_POST['csrf'] ?? '')) {
            echo "Invalid CSRF Token";
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $mobile = trim($_POST['mobile'] ?? '');
        $passwordRaw = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'user';

        if (empty($name) || empty($email) || empty($mobile) || empty($passwordRaw)) {
            echo "All fields are required";
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Invalid Email Format";
            return;
        }

        if (strlen($passwordRaw) < 6) {
            echo "Password must be at least 6 characters";
            return;
        }

        $password = password_hash($passwordRaw, PASSWORD_BCRYPT);

        $userModel = new User();
        if ($userModel->exists($email, $mobile)) {
            echo "Email or Mobile already exists";
            return;
        }

        $otp = rand(100000, 999999);

        $userModel->create([
            'name' => $name,
            'email' => $email,
            'mobile' => $mobile,
            'password' => $password,
            'role' => $role,
            'otp' => $otp,
            'is_verified' => 0
        ]);

        $_SESSION['verify_email'] = $email;
        Mailer::sendOtp($email, $otp);

        echo "OTP_SENT";
    }

    public function showVerify()
    {
        session_start();
        require __DIR__ . '/../views/auth/verify.php';
    }

    public function verifyOtp()
    {
        session_start();

        if (!Csrf::verify($_POST['csrf'] ?? '')) {
            echo "Invalid CSRF Token";
            return;
        }

        $enteredOtp = $_POST['otp'] ?? '';
        $email = $_SESSION['verify_email'] ?? null;

        if (!$email) {
            echo "Session expired";
            return;
        }

        $userModel = new User();
        $user = $userModel->getByEmail($email);

        if ($user && $user['otp'] == $enteredOtp) {
            $userModel->verifyUser($email);
            unset($_SESSION['verify_email']);
            echo "VERIFIED";
        } else {
            echo "Invalid OTP";
        }
    }

    public function showLogin()
    {
        session_start();
        // Redirect if already logged in
        if (isset($_SESSION['role'])) {
            if ($_SESSION['role'] === 'admin') {
                header("Location: /test/public/admin/dashboard");
                exit();
            } else {
                header("Location: /test/public/user/dashboard");
                exit();
            }
        }

        require __DIR__ . '/../views/auth/login.php';
    }

    public function login()
    {
        session_start();

        if (!Csrf::verify($_POST['csrf'] ?? '')) {
            echo "Invalid CSRF Token";
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            echo "All fields are required";
            return;
        }

        $userModel = new User();
        $user = $userModel->getByEmail($email);

        if (!$user) {
            echo "User not found";
            return;
        }

        if ($user['is_verified'] == 0) {
            echo "Please verify your email first";
            return;
        }

        if (!password_verify($password, $user['password'])) {
            echo "Invalid Password";
            return;
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        // Role-based redirect
        if ($user['role'] === 'admin') {
            header("Location: /test/public/admin/dashboard");
            exit();
        } else {
            header("Location: /test/public/user/dashboard");
            exit();
        }
    }

    public function logout()
    {
        session_start();

        $_SESSION = [];
        session_destroy();

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        header("Location: /test/public/login");
        exit();
    }
}
?>