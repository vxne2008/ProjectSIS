<?php
// index.php - Main entry point for Vercel PHP

$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Get the path without query string
$path = parse_url($requestUri, PHP_URL_PATH);
$path = trim($path, '/');

// Map paths to PHP files
$routes = [
    '' => 'main_login.php',
    'main_login' => 'main_login.php',
    'login' => 'main_login.php',
    'register' => 'registration.php',
    'registered' => 'registered.php',
    'student_portal' => 'student_portal.php',
    'guidance_portal' => 'guidance_portal.php',
    'ict_stallman_adviser_portal' => 'ict_stallman_adviser_portal.php',
    'ict_zuckerberg_adviser_portal' => 'ict_zuckerberg_adviser_portal.php',
    'humss_voltaire_adviser_portal' => 'humss_voltaire_adviser_portal.php',
    'abm_maslow_adviser_portal' => 'abm_maslow_adviser_portal.php',
    'guidance_information_stallman' => 'guidance_information_stallman.php',
    'guidance_information_zuckerberg' => 'guidance_information_zuckerberg.php',
    'guidance_information_voltaire' => 'guidance_information_voltaire.php',
    'guidance_information_maslow' => 'guidance_information_maslow.php',
];

if (isset($routes[$path]) && file_exists($routes[$path])) {
    // Start session for authenticated routes
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    require_once $routes[$path];
} else {
    // Default to main_login for unknown routes
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once 'main_login.php';
}
?>
