<?php

require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/AdminController.php';
require_once __DIR__ . '/../controllers/UserController.php';

$auth = new AuthController();

$router->get('/register', [$auth, 'showRegister']);
$router->post('/register', [$auth, 'register']);

$router->get('/verify', [$auth, 'showVerify']);
$router->post('/verify', [$auth, 'verifyOtp']);

$router->get('/login', [$auth, 'showLogin']);
$router->post('/login', [$auth, 'login']);

$router->get('/logout', [$auth, 'logout']);

// Admin Dashboard
$router->get('/admin/dashboard', function() {
    $admin = new AdminController();
    $admin->dashboard();
});

// User Dashboard
$router->get('/user/dashboard', function() {
    $user = new UserController();
    $user->dashboard();
});

// Add other routes similarly
// $router->get('/admin/users', function(){ ... });
// $router->get('/admin/plans', function(){ ... });

?>