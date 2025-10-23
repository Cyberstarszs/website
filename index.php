<?php
session_start();
require_once "config/database.php";

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

$allowed_pages = ['home', 'products', 'about', 'login', 'register'];
if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

switch($page) {
    case 'home':
        include 'pages/home.php';
        break;
    case 'products':
        include 'pages/products.php';
        break;
    case 'about':
        include 'pages/about.php';
        break;
    case 'login':
        include 'auth/login.php';
        break;
    case 'register':
        include 'auth/register.php';
        break;
    default:
        include 'pages/home.php';
}
?>