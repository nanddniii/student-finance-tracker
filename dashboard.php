<?php
session_start();
include 'db.php';

// Protect page - redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($userName); ?>!</h2>

    <form action="add_expense.php" method="POST">
        <input type="text" name="title" placeholder="Expense Title" required>
        <input type="number" name="amount" step="0.01" placeholder="Amount" required>
        <select name="category" required>
            <option value="" disabled selected>Choose a category</option>
            <option value="Food">Food</option>
            <option value="Travel">Travel</option>
            <option value="Books">Books</option>
            <option value="Other">Other</option>
        </select>
        <input type="date" name="expense_date" required>
        <button type="submit">Add Expense</button>
    </form>

    <div style="margin-top: 20px; text-align: center;">
        <a href="view_expense.php">View Expenses</a><br>
        <a href="logout.php">Logout</a>
    </div>
</div>
</body>
</html>
