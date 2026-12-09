<?php
session_start();
require_once "php/db_connect.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "Client") {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $assignment_id = $_POST["assignment_id"];
    $amount = $_POST["amount"];
    $client_id = $_SESSION["user_id"];

    // Check assignment belongs to this client
    $check = "SELECT assignments.freelancer_id
              FROM assignments
              JOIN projects
              ON assignments.project_id = projects.project_id
              WHERE assignments.assignment_id = ?
              AND projects.client_id = ?
              AND assignments.status = 'Completed'";

    $stmt = mysqli_prepare($conn, $check);
    mysqli_stmt_bind_param($stmt, "ii", $assignment_id, $client_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1 && $amount > 0) {

        $assignment = mysqli_fetch_assoc($result);
        $freelancer_id = $assignment["freelancer_id"];

        $sql = "INSERT INTO payments
                (assignment_id, client_id, freelancer_id, amount)
                VALUES (?, ?, ?, ?)";

        $insert = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $insert,
            "iiid",
            $assignment_id,
            $client_id,
            $freelancer_id,
            $amount
        );

        if (mysqli_stmt_execute($insert)) {
            $message = "Payment Record Created Successfully!";
        } else {
            $message = "Payment Failed!";
        }

        mysqli_stmt_close($insert);

    } else {
        $message = "Invalid Assignment or Project Not Completed!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Make Payment</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h2>AI Freelancing Platform</h2>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="hero">

    <h1>Make Payment</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Assignment ID</label><br>
        <input type="number" name="assignment_id" required><br><br>

        <label>Payment Amount (Rs.)</label><br>
        <input type="number" name="amount" min="1" step="0.01" required><br><br>

        <button type="submit" class="btn">
            Record Payment
        </button>

    </form>

</section>

</body>
</html>