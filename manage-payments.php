<?php
session_start();
require_once "php/db_connect.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] != "Admin") {
    die("Access Denied! Admin Only.");
}

// Update Payment Status
if (isset($_POST["update_status"])) {

    $payment_id = intval($_POST["payment_id"]);
    $payment_status = $_POST["payment_status"];

    $allowed_statuses = ["Pending", "Completed", "Failed"];

    if (in_array($payment_status, $allowed_statuses)) {

        $sql = "UPDATE payments
                SET payment_status = ?
                WHERE payment_id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $payment_status,
            $payment_id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: manage-payments.php?updated=1");
            exit();
        } else {
            $error = "Payment Status Update Failed!";
        }

    } else {
        $error = "Invalid Payment Status!";
    }
}

// Get All Payment Records
$sql = "SELECT
            payments.payment_id,
            payments.amount,
            payments.payment_status,
            payments.payment_date,
            projects.project_title,
            client.fullname AS client_name,
            freelancer.fullname AS freelancer_name
        FROM payments
        JOIN assignments
            ON payments.assignment_id = assignments.assignment_id
        JOIN projects
            ON assignments.project_id = projects.project_id
        JOIN users AS client
            ON payments.client_id = client.user_id
        JOIN users AS freelancer
            ON payments.freelancer_id = freelancer.user_id
        ORDER BY payments.payment_date DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Payments</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h2>AI Freelancing Platform - Admin</h2>

    <nav>
        <a href="admin-dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="hero">

    <h1>All Payment Records</h1>

    <?php if (isset($_GET["updated"])) { ?>
        <p style="color:green;">
            Payment Status Updated Successfully!
        </p>
    <?php } ?>

    <?php if (isset($error)) { ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <?php if ($result && mysqli_num_rows($result) > 0) { ?>

        <?php while ($payment = mysqli_fetch_assoc($result)) { ?>

            <div class="project-card">

                <h2>
                    Payment ID:
                    <?php echo htmlspecialchars($payment["payment_id"]); ?>
                </h2>

                <p>
                    Project:
                    <?php echo htmlspecialchars($payment["project_title"]); ?>
                </p>

                <p>
                    Client:
                    <?php echo htmlspecialchars($payment["client_name"]); ?>
                </p>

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

                <form method="POST">

                    <input type="hidden"
                           name="payment_id"
                           value="<?php echo $payment["payment_id"]; ?>">

                    <label>Update Payment Status</label>
                    <br>

                    <select name="payment_status" required>

                        <option value="Pending">Pending</option>

                        <option value="Completed">Completed</option>

                        <option value="Failed">Failed</option>

                    </select>

                    <br><br>

                    <button type="submit"
                            name="update_status"
                            class="btn">
                        Update Status
                    </button>

                </form>

            </div>

            <br><br>

        <?php } ?>

    <?php } else { ?>

        <p>No Payment Records Found!</p>

    <?php } ?>

</section>

</body>
</html>