<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Check credentials and redirect accordingly
    if ($username === 'admin' && $password === 'admin123') {
        // Admin credentials - redirect to Admin dashboard
        $_SESSION['user_role'] = 'admin';
        $_SESSION['username'] = 'admin';
        header('Location: /admin/dashboard');
        exit();
    } elseif ($username === 'staff' && $password === 'staff123') {
        // Staff credentials - redirect to Staff dashboard
        $_SESSION['user_role'] = 'staff';
        $_SESSION['username'] = 'staff';
        header('Location: /staff/dashboard');
        exit();
    } else {
        // Invalid credentials - redirect back to login with error
        $_SESSION['login_error'] = 'Invalid username or password';
        header('Location: /login.php');
        exit();
    }
} else {
    // If not a POST request, redirect to login page
    header('Location: /login.php');
    exit();
}