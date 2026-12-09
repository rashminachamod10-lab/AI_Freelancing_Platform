<?php
session_start();
require_once "php/db_connect.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] != "Freelancer") {
    die("Only Freelancers Can View Their Reviews!");
}

$freelancer_id = $_SESSION["user_id"];

$sql = "SELECT
            reviews.review_id,
            reviews.rating,
            reviews.comment,
            reviews.created_at,
            users.fullname AS client_name,
            projects.project_title
        FROM reviews
        JOIN users
            ON reviews.client_id = users.user_id
        JOIN assignments
            ON reviews.assignment_id = assignments.assignment_id
        JOIN projects
            ON assignments.project_id = projects.project_id
        WHERE reviews.freelancer_id = ?
        ORDER BY reviews.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $freelancer_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>

    <title>My Reviews</title>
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

    <h1>My Ratings & Reviews</h1>

    <?php if (mysqli_num_rows($result) > 0) { ?>

        <?php while ($review = mysqli_fetch_assoc($result)) { ?>

            <div class="project-card">

                <h2>
                    <?php echo htmlspecialchars($review["project_title"]); ?>
                </h2>

                <p>
                    Client:
                    <?php echo htmlspecialchars($review["client_name"]); ?>
                </p>

                <p>
                    Rating:
                    <?php echo htmlspecialchars($review["rating"]); ?>/5
                </p>

                <p>
                    Review:
                    <?php echo htmlspecialchars($review["comment"] ?? ""); ?>
                </p>

                <p>
                    Date:
                    <?php echo htmlspecialchars($review["created_at"]); ?>
                </p>

            </div>

            <br><br>

        <?php } ?>

    <?php } else { ?>

        <p>No Reviews Available Yet.</p>

    <?php } ?>

</section>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>