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

if (!isset($_GET["id"])) {
    header("Location: manage-projects.php");
    exit();
}

$project_id = intval($_GET["id"]);

// Get Project Details
$sql = "SELECT * FROM projects WHERE project_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $project_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$project = mysqli_fetch_assoc($result);

if (!$project) {
    die("Project Not Found!");
}

// Update Project
if (isset($_POST["update"])) {

    $title = trim($_POST["project_title"]);
    $description = trim($_POST["description"]);
    $budget = $_POST["budget"];
    $deadline = $_POST["deadline"];
    $status = $_POST["status"];

    if ($title == "" || $description == "" || $budget <= 0 || $deadline == "") {
        $error = "Please enter valid project details!";
    } elseif (!in_array($status, ["Open", "Assigned", "Completed"])) {
        $error = "Invalid project status!";
    } else {

        $sql = "UPDATE projects
                SET project_title = ?,
                    description = ?,
                    budget = ?,
                    deadline = ?,
                    status = ?
                WHERE project_id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssdssi",
            $title,
            $description,
            $budget,
            $deadline,
            $status,
            $project_id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: manage-projects.php?updated=1");
            exit();
        } else {
            $error = "Project Update Failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Project</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h2>AI Freelancing Platform - Admin</h2>

    <nav>
        <a href="admin-dashboard.php">Dashboard</a>
        <a href="manage-projects.php">Manage Projects</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="hero">

    <h1>Edit Project Details</h1>

    <?php if (isset($error)) { ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Project Title</label><br>
        <input type="text" name="project_title"
        value="<?php echo htmlspecialchars($project["project_title"]); ?>"
        required>

        <br><br>

        <label>Description</label><br>
        <textarea name="description" required><?php echo htmlspecialchars($project["description"]); ?></textarea>

        <br><br>

        <label>Budget</label><br>
        <input type="number" name="budget" step="0.01" min="0.01"
        value="<?php echo htmlspecialchars($project["budget"]); ?>"
        required>

        <br><br>

        <label>Deadline</label><br>
        <input type="date" name="deadline"
        value="<?php echo htmlspecialchars($project["deadline"]); ?>"
        required>

        <br><br>

        <label>Status</label><br>

        <select name="status" required>

            <option value="Open"
            <?php if ($project["status"] == "Open") echo "selected"; ?>>
                Open
            </option>

            <option value="Assigned"
            <?php if ($project["status"] == "Assigned") echo "selected"; ?>>
                Assigned
            </option>

            <option value="Completed"
            <?php if ($project["status"] == "Completed") echo "selected"; ?>>
                Completed
            </option>

        </select>

        <br><br>

        <button type="submit" name="update" class="btn">
            Update Project
        </button>

    </form>

</section>

</body>
</html>