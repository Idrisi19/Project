<?php
// Web routes
$router->get('/register', 'AuthController@showRegister');
$router->post('/register', 'AuthController@register');

$router->get('/verify', 'AuthController@showVerify');
$router->post('/verify', 'AuthController@verifyOtp');

$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');

$router->get('/logout', 'AuthController@logout');

// Forgot password
$router->get('/forgot-password', 'AuthController@showForgotPassword');
$router->post('/forgot-password', 'AuthController@sendResetOtp');

$router->get('/reset-password', 'AuthController@showResetPassword');
$router->post('/reset-password', 'AuthController@resetPassword');

// Admin Routes
$router->get('/admin/dashboard', 'AdminController@dashboard');

// Admin Plans Routes
$router->get('/admin/plans', 'AdminController@plans');
$router->get('/admin/plans/add', 'AdminController@addPlan');
$router->post('/admin/plans/add', 'AdminController@addPlan');
$router->get('/admin/plans/view', 'AdminController@viewPlan');
$router->get('/admin/plans/edit', 'AdminController@editPlan');
$router->post('/admin/plans/edit', 'AdminController@editPlan');
$router->get('/admin/plans/delete', 'AdminController@deletePlan');

// User Routes
$router->get('/user/dashboard', 'UserController@dashboard');
$router->post('/user/subscribe', 'UserController@subscribe');
$router->post('/user/cancel-subscription', 'UserController@cancelSubscription');
$router->get('/user/subscription/view', 'UserController@viewSubscription');

// Payment Routes 
$router->post('/user/subscribe', 'UserController@subscribe');
$router->post('/user/pay', 'UserController@pay');             // sends OTP
$router->get('/user/payment-form', 'UserController@paymentForm'); // shows payment_form.php
$router->post('/user/pay-submit', 'UserController@paySubmit');    // submits form
?>