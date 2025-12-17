<?php
session_start();
include 'db.php';

/* Protect page */
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

$user_id = $_SESSION['user_id'];

/* Fetch expenses */
$query = "SELECT * FROM expenses 
          WHERE user_id='$user_id' 
          ORDER BY expense_date DESC";
$result = mysqli_query($conn, $query);

/* Calculate total */
$total = 0;
$expenses = [];

while ($row = mysqli_fetch_assoc($result)) {
    $total += $row['amount'];
    $expenses[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Expenses</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Your Expenses</h2>

    <!-- Total Expense -->
    <p style="font-size:16px; font-weight:bold; color:#66b3ff;">
        Total Spent: ₹<?php echo number_format($total, 2); ?>
    </p>

    <?php if (count($expenses) > 0) { ?>
        <table>
            <tr>
                <th>Title</th>
                <th>Amount</th>
                <th>Category</th>
                <th>Date</th>
            </tr>

            <?php foreach ($expenses as $row) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td>₹<?php echo htmlspecialchars($row['amount']); ?></td>
                <td><?php echo htmlspecialchars($row['category']); ?></td>
                <td><?php echo htmlspecialchars($row['expense_date']); ?></td>
            </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p style="margin-top:15px;">No expenses added yet.</p>
    <?php } ?>

    <div style="margin-top: 20px; text-align: center;">
        <a href="dashboard.php">🏠 Home</a><br>
        <a href="logout.php">Logout</a>
    </div>
</div>

</body>
</html>
