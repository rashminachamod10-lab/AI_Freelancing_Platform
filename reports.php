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

// Total Users
$user_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$total_users = mysqli_fetch_assoc($user_query)["total"];

// Total Freelancers
$freelancer_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM users WHERE role = 'Freelancer'"
);
$total_freelancers = mysqli_fetch_assoc($freelancer_query)["total"];

// Total Clients
$client_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM users WHERE role = 'Client'"
);
$total_clients = mysqli_fetch_assoc($client_query)["total"];

// Total Projects
$project_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM projects"
);
$total_projects = mysqli_fetch_assoc($project_query)["total"];

// Completed Projects
$completed_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM assignments WHERE status = 'Completed'"
);
$completed_projects = mysqli_fetch_assoc($completed_query)["total"];

// Total Payments
$payment_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM payments"
);
$total_payments = mysqli_fetch_assoc($payment_query)["total"];

// Total Payment Amount
$amount_query = mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(amount), 0) AS total FROM payments"
);
$total_amount = mysqli_fetch_assoc($amount_query)["total"];

?>

<!DOCTYPE html>
<html>

<head>

    <title>Platform Reports</title>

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

    <h1>Platform Reports</h1>

    <h3>System Overview</h3>

    <div class="project-card">
        <h2>Total Users</h2>
        <h1><?php echo $total_users; ?></h1>
    </div>

    <div class="project-card">
        <h2>Total Freelancers</h2>
        <h1><?php echo $total_freelancers; ?></h1>
    </div>

    <div class="project-card">
        <h2>Total Clients</h2>
        <h1><?php echo $total_clients; ?></h1>
    </div>

    <div class="project-card">
        <h2>Total Projects</h2>
        <h1><?php echo $total_projects; ?></h1>
    </div>

    <div class="project-card">
        <h2>Completed Projects</h2>
        <h1><?php echo $completed_projects; ?></h1>
    </div>

    <div class="project-card">
        <h2>Total Payments</h2>
        <h1><?php echo $total_payments; ?></h1>
    </div>

    <div class="project-card">
        <h2>Total Payment Amount</h2>
        <h1>Rs. <?php echo number_format($total_amount, 2); ?></h1>
    </div>

    <br><br>

    <a href="admin-dashboard.php" class="btn">
        Back to Dashboard
    </a>

</section>

</body>
</html>