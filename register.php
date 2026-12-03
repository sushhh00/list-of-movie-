<?php
require __DIR__.'/includes/bootstrap.php';
require_once __DIR__.'/includes/security.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkSecurityToken();
    // INPUT FILTERING: reject arrays, trim names and validate email.
    $name=input($_POST,'name'); $email=securityEmail($_POST);
    $password=$_POST['password']??null;
    if (!checkChallenge(input($_POST,'captcha'))) $error='Incorrect CAPTCHA.';
    elseif ($name==='' || strlen($name)>100 || !$email || !is_string($password) || strlen($password)<12 || strlen($password)>72 || str_contains($password,"\0")) $error='Enter valid details and a password of 12–72 bytes.';
    else {
        // PASSWORD HASHING and SQL INJECTION PROTECTION.
        $hash=password_hash($password,PASSWORD_DEFAULT);
        try {
            $stmt=$db->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,'customer')");
            $stmt->execute([$name,$email,$hash]);
            header('Location: login.php'); exit;
        } catch (PDOException $e) { if ($e->getCode()!=='23000') throw $e; $error='Unable to register with these details.'; }
    }
}
echo $twig->render('register.twig',['error'=>$error,'csrf'=>securityToken(),'challenge'=>newChallenge()]);
