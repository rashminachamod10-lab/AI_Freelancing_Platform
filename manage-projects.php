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

// Delete Project
if (isset($_GET["delete"])) {

    $project_id = intval($_GET["delete"]);

    $sql = "DELETE FROM projects WHERE project_id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $project_id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: manage-projects.php?deleted=1");
        exit();
    } else {
        header("Location: manage-projects.php?error=delete");
        exit();
    }
}

// Get All Projects
$sql = "SELECT
            projects.project_id,
            projects.project_title,
            projects.description,
            projects.budget,
            projects.deadline,
            projects.status,
            projects.created_at,
            users.fullname AS client_name
        FROM projects
        JOIN users ON projects.client_id = users.user_id
        ORDER BY projects.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Projects</title>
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

    <h1>Manage Projects</h1>

    <?php if (isset($_GET["deleted"])) { ?>
        <p style="color:green;">Project Deleted Successfully!</p>
    <?php } ?>

    <?php if (isset($_GET["error"])) { ?>
        <p style="color:red;">
            Unable to delete this project.
            It may have related proposals, assignments or payments.
        </p>
    <?php } ?>

    <?php if ($result && mysqli_num_rows($result) > 0) { ?>

        <?php while ($project = mysqli_fetch_assoc($result)) { ?>

            <div class="project-card">

                <h2>
                    <?php echo htmlspecialchars($project["project_title"]); ?>
                </h2>

                <p>
                    Project ID:
                    <?php echo htmlspecialchars($project["project_id"]); ?>
                </p>

                <p>
                    Client:
                    <?php echo htmlspecialchars($project["client_name"]); ?>
                </p>

                <p>
                    Description:
                    <?php echo htmlspecialchars($project["description"]); ?>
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

                <p>
                    Created Date:
                    <?php echo htmlspecialchars($project["created_at"]); ?>
                </p>

                <a href="edit-project.php?id=<?php echo $project["project_id"]; ?>"
                   class="btn">
                    Edit Project
                </a>

                <a href="manage-projects.php?delete=<?php echo $project["project_id"]; ?>"
                   class="btn"
                   onclick="return confirm('Are you sure you want to delete this project?');">
                    Delete Project
                </a>

            </div>

            <br><br>

        <?php } ?>

    <?php } else { ?>

        <p>No Projects Found!</p>

    <?php } ?>

</section>

</body>
</html>