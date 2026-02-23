<?php
session_start();

require_once __DIR__ . '/../app/core/Router.php';

$router = new Router();

require_once __DIR__ . '/../app/routes/api.php';

$router->dispatch();
?>