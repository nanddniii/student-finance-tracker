<?php
session_start();
include 'db.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Name validation
    if (empty($name)) {
        header("Location: register.html?error=" . urlencode("Name is required"));
        exit();
    }
    
    if (strlen($name) < 2) {
        header("Location: register.html?error=" . urlencode("Name must be at least 2 characters"));
        exit();
    }

    // Email validation
    if (empty($email)) {
        header("Location: register.html?error=" . urlencode("Email is required"));
        exit();
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: register.html?error=" . urlencode("Invalid email format"));
        exit();
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        header("Location: register.html?error=" . urlencode("Email already registered"));
        exit();
    }
    $stmt->close();

    // Password validation
    if (empty($password)) {
        header("Location: register.html?error=" . urlencode("Password is required"));
        exit();
    }
    
    if (strlen($password) < 6) {
        header("Location: register.html?error=" . urlencode("Password must be at least 6 characters"));
        exit();
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashedPassword);

    if ($stmt->execute()) {
        header("Location: index.html?success=" . urlencode("Registration successful! Please login."));
        exit();
    } else {
        header("Location: register.html?error=" . urlencode("Registration failed. Please try again."));
        exit();
    }
    $stmt->close();
} else {
    // Redirect to register page if accessed directly
    header("Location: register.html");
    exit();
}
?>
