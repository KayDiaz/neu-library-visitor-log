<?php
session_start();
require_once 'google_config.php';

$role = isset($_GET['role']) ? $_GET['role'] : 'visitor';
$_SESSION['google_login_role'] = $role;

$authUrl = $googleClient->createAuthUrl();
header('Location: ' . $authUrl);
exit();
?>