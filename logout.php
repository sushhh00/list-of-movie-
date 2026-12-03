<?php
require __DIR__.'/includes/bootstrap.php';
require_once __DIR__.'/includes/security.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkSecurityToken();
    // SESSION PROTECTION: remove session data and cookie.
    $_SESSION=[];
    if (ini_get('session.use_cookies')) {
        $p=session_get_cookie_params();
        setcookie(session_name(),'',time()-3600,$p['path'],$p['domain'],$p['secure'],$p['httponly']);
    }
    session_destroy(); header('Location: login.php'); exit;
}
echo $twig->render('logout.twig',['csrf'=>securityToken()]);
