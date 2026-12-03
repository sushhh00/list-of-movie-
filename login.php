<?php
require __DIR__.'/includes/bootstrap.php';
require_once __DIR__.'/includes/security.php';
require __DIR__.'/authentication.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkSecurityToken();
    $email=securityEmail($_POST);
    $password=$_POST['password']??'';
    if (!checkChallenge(input($_POST,'captcha'))) { $error='Incorrect CAPTCHA.'; }
    elseif (!$email || !is_string($password) || strlen($password)>4096) { $error='Invalid credentials.'; }
    // SQL INJECTION PROTECTION and PASSWORD HASH VERIFICATION: verifyCredentials uses a prepared query and password_verify.
    elseif ($user=verifyCredentials($db,$email,$password)) { establishLogin($user); header('Location: index.php'); exit; }
    else { $error='Invalid credentials.'; }
}
echo $twig->render('login.twig',['error'=>$error,'csrf'=>securityToken(),'challenge'=>newChallenge()]);
