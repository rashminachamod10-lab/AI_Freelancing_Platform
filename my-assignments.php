<?php
session_start();
require_once "php/db_connect.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] != "Freelancer") {
    die("Only Freelancers Can View Assignments!");
}

$freelancer_id = $_SESSION["user_id"];

$sql = "SELECT
            assignments.assignment_id,
            assignments.status,
            assignments.assigned_date,
            projects.project_title,
            projects.description,
            projects.budget,
            projects.deadline,
            users.fullname AS client_name
        FROM assignments
        JOIN projects
            ON assignments.project_id = projects.project_id
        JOIN users
            ON projects.client_id = users.user_id
        WHERE assignments.freelancer_id = ?
        ORDER BY assignments.assigned_date DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $freelancer_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Assignments</title>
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

    <h1>My Assigned Projects</h1>

    <?php if (mysqli_num_rows($result) > 0) { ?>

        <?php while ($assignment = mysqli_fetch_assoc($result)) { ?>

            <div class="project-card">

                <h2>
                    <?php echo htmlspecialchars($assignment["project_title"]); ?>
                </h2>

                <p>
                    Description:
                    <?php echo htmlspecialchars($assignment["description"]); ?>
                </p>

                <p>
                    Client:
                    <?php echo htmlspecialchars($assignment["client_name"]); ?>
                </p>

                <p>
                    Budget: Rs.
                    <?php echo htmlspecialchars($assignment["budget"]); ?>
                </p>

                <p>
                    Deadline:
                    <?php echo htmlspecialchars($assignment["deadline"]); ?>
                </p>

                <p>
                    Assignment Status:
                    <?php echo htmlspecialchars($assignment["status"]); ?>
                </p>

                <p>
                    Assigned Date:
                    <?php echo htmlspecialchars($assignment["assigned_date"]); ?>
                </p>

                <?php if ($assignment["status"] != "Completed") { ?>

                    <a href="update-progress.php" class="btn">
                        Update Progress
                    </a>

                <?php } ?>

            </div>

            <br><br>

        <?php } ?>

    <?php } else { ?>

        <p>No Assigned Projects Yet.</p>

    <?php } ?>

</section>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>