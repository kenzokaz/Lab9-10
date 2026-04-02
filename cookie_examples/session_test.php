<?php
session_start();

$_SESSION['user_name'] = 'John';

// Destroy session
session_destroy();

// Remove session cookie
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}

echo "Session and cookie fully deleted!";
?>