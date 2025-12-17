<?php
session_start();
include 'db.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validation
    if (empty($email)) {
        header("Location: index.html?error=" . urlencode("Email is required"));
        exit();
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.html?error=" . urlencode("Invalid email format"));
        exit();
    }

    if (empty($password)) {
        header("Location: index.html?error=" . urlencode("Password is required"));
        exit();
    }

    if (strlen($password) < 6) {
        header("Location: index.html?error=" . urlencode("Password must be at least 6 characters"));
        exit();
    }

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        // Login successful
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: dashboard.php");
        exit();
    } else {
        header("Location: index.html?error=" . urlencode("Invalid email or password"));
        exit();
    }
    $stmt->close();
} else {
    header("Location: index.html");
    exit();
}
?>
