<?php
session_start();
include 'db.php';

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $amount = floatval($_POST['amount']);
    $category = $_POST['category'];
    $date = $_POST['expense_date'];

    // Validation
    if (empty($title) || $amount <= 0 || empty($date)) {
        $_SESSION['error'] = "Please fill all fields correctly";
        header("Location: dashboard.php");
        exit();
    }

    // Use prepared statement
    $stmt = $conn->prepare("INSERT INTO expenses (user_id, title, amount, category, expense_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isdss", $user_id, $title, $amount, $category, $date);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit();
} else {
    header("Location: dashboard.php");
    exit();
}
?>
