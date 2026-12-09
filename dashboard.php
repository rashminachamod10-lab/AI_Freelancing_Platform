<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$fullname = $_SESSION["fullname"];
$role = $_SESSION["role"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - AI Freelancing Platform</title>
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

    <h1>Welcome, <?php echo htmlspecialchars($fullname); ?>!</h1>

    <p>Your Role: <?php echo htmlspecialchars($role); ?></p>

    <h3>Welcome to your Dashboard</h3>

    <br><br>

    <?php if ($role == "Client") { ?>

        <a href="post-project.php" class="btn">Post a Project</a>

        <a href="view-projects.php" class="btn">View Projects</a>

        <a href="view-proposals.php" class="btn">View Proposals</a>

        <a href="make-payment.php" class="btn">Make Payment</a>

        <a href="payment-history.php" class="btn">Payment History</a>

        <a href="submit-review.php" class="btn">Submit Review</a>

    <?php } ?>

    <?php if ($role == "Freelancer") { ?>

        <a href="view-projects.php" class="btn">View Projects</a>

        <a href="my-assignments.php" class="btn">My Assignments</a>
        <a href="view-reviews.php" class="btn">My Reviews</a>

    <?php } ?>

    <br><br>

    <a href="profile.php" class="btn">My Profile</a>

</section>

</body>
</html>