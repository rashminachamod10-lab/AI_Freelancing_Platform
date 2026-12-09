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
$user_data = mysqli_fetch_assoc($user_query);

// Total Projects
$project_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM projects");
$project_data = mysqli_fetch_assoc($project_query);

// Total Proposals
$proposal_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM proposals");
$proposal_data = mysqli_fetch_assoc($proposal_query);

// Total Payments
$payment_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM payments");
$payment_data = mysqli_fetch_assoc($payment_query);
?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin Dashboard</title>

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

    <h1>Welcome Admin!</h1>

    <h3>Platform Overview</h3>

    <div class="project-card">

        <h2>Total Users</h2>

        <h1><?php echo $user_data["total"]; ?></h1>

    </div>

    <div class="project-card">

        <h2>Total Projects</h2>

        <h1><?php echo $project_data["total"]; ?></h1>

    </div>

    <div class="project-card">

        <h2>Total Proposals</h2>

        <h1><?php echo $proposal_data["total"]; ?></h1>

    </div>

    <div class="project-card">

        <h2>Total Payments</h2>

        <h1><?php echo $payment_data["total"]; ?></h1>

    </div>

    <br><br>

    <h3>Admin Management</h3>

    <br>

    <a href="manage-users.php" class="btn">
        Manage Users
    </a>

    <a href="manage-projects.php" class="btn">
        Manage Projects
    </a>

    <a href="manage-payments.php" class="btn">
        Manage Payments
    </a>

    <a href="reports.php" class="btn">
        View Reports
    </a>

    <br><br>

</section>

</body>

</html>