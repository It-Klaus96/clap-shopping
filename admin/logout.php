<?php
require_once '../config.php';

// Only allow POST requests for security
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {
    logoutUser();
    
    // Clear session cookie explicitly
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
    
    header("Location: login.php?message=Vous+avez+été+déconnecté+avec+succès");
    exit;
}

header("Location: index.php");
exit;
?>
