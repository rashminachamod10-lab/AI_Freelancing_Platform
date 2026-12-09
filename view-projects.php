<?php

session_start();

require_once "php/db_connect.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT projects.*, users.fullname
        FROM projects
        JOIN users ON projects.client_id = users.user_id
        ORDER BY projects.created_at DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>
    <title>View Projects</title>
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

    <h1>Available Projects</h1>

    <?php if (mysqli_num_rows($result) > 0) { ?>

        <?php while ($project = mysqli_fetch_assoc($result)) { ?>

            <div class="project-card">

                <h2>
                    <?php echo htmlspecialchars($project["project_title"]); ?>
                </h2>

                <p>
                    <?php echo htmlspecialchars($project["description"]); ?>
                </p>

                <p>
                    Client:
                    <?php echo htmlspecialchars($project["fullname"]); ?>
                </p>

                <p>
                    Budget: Rs.
                    <?php echo htmlspecialchars($project["budget"]); ?>
                </p>

                <p>
                    Deadline:
                    <?php echo htmlspecialchars($project["deadline"]); ?>
                </p>

                <p>
                    Status:
                    <?php echo htmlspecialchars($project["status"]); ?>
                </p>

                <br>

                <a href="submit-proposal.php?project_id=<?php echo $project["project_id"]; ?>"
                   class="btn">
                    Submit Proposal
                </a>

            </div>

            <br><br>

        <?php } ?>

    <?php } else { ?>

        <p>No Projects Available Yet.</p>

    <?php } ?>

</section>

</body>
</html>