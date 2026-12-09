<?php
session_start();
require_once "php/db_connect.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] != "Client") {
    die("Only Clients Can View Payment History!");
}

$client_id = $_SESSION["user_id"];

$sql = "SELECT
            payments.payment_id,
            payments.amount,
            payments.payment_status,
            payments.payment_date,
            projects.project_title,
            users.fullname AS freelancer_name
        FROM payments
        JOIN assignments
            ON payments.assignment_id = assignments.assignment_id
        JOIN projects
            ON assignments.project_id = projects.project_id
        JOIN users
            ON payments.freelancer_id = users.user_id
        WHERE payments.client_id = ?
        ORDER BY payments.payment_date DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $client_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment History</title>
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

    <h1>My Payment History</h1>

    <?php if (mysqli_num_rows($result) > 0) { ?>

        <?php while ($payment = mysqli_fetch_assoc($result)) { ?>

            <div class="project-card">

                <h2>
                    <?php echo htmlspecialchars($payment["project_title"]); ?>
                </h2>

                <p>
                    Freelancer:
                    <?php echo htmlspecialchars($payment["freelancer_name"]); ?>
                </p>

                <p>
                    Amount: Rs.
                    <?php echo htmlspecialchars($payment["amount"]); ?>
                </p>

                <p>
                    Payment Status:
                    <?php echo htmlspecialchars($payment["payment_status"]); ?>
                </p>

                <p>
                    Payment Date:
                    <?php echo htmlspecialchars($payment["payment_date"]); ?>
                </p>

            </div>

            <br><br>

        <?php } ?>

    <?php } else { ?>

        <p>No Payment Records Available Yet.</p>

    <?php } ?>

</section>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>