<?php
// includes/functions.php

session_start();

// Redirect helper
function redirect($url)
{
    header("Location: $url");
    exit;
}

// Sanitize input
function clean_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if user is logged in
function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function is_admin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Check if user is public user
function is_user()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'user';
}

// Require login
function require_login()
{
    if (!is_logged_in()) {
        redirect('/restaurantmenusystem/public/login.php');
    }
}

// Require admin
function require_admin()
{
    if (!is_admin()) {
        redirect('/restaurantmenusystem/public/login.php');
    }
}

// Format price
function format_price($price)
{
    return 'Rs. ' . number_format($price, 2);
}
?>