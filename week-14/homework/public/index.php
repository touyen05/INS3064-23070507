<?php
ini_set('display_errors','0');
ini_set('log_errors','1');
session_name('HW14_SESSION');
ini_set('session.use_strict_mode','1');
session_set_cookie_params(['path'=>dirname($_SERVER['SCRIPT_NAME']).'/', 'httponly'=>true,'secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','samesite'=>'Lax']);
session_start();

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

spl_autoload_register(function(string $class) {
    foreach (['core', 'models', 'controllers'] as $folder) {
        $path = __DIR__ . '/../app/' . $folder . '/' . $class . '.php';

        if (is_file($path)) {
            require_once $path;
            return;
        }
    }
});

try {
    Security::headers();
    Csrf::token();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') Csrf::validate();
    (new Router())->dispatch();
} catch (Throwable $e) {
    error_log((string)$e);
    http_response_code(500);
    echo 'Application error. Check database settings and PHP error log.';
}