<?php

session_start();

require_once "php/db_connect.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Only freelancers can submit proposals
if ($_SESSION["role"] !== "Freelancer") {
    die("Only freelancers can submit proposals.");
}

$freelancer_id = $_SESSION["user_id"];

$project_id = isset($_GET["project_id"])
    ? (int) $_GET["project_id"]
    : 0;

$message = "";

// Check project
$check = mysqli_prepare(
    $conn,
    "SELECT project_id FROM projects WHERE project_id = ? AND status = 'Open'"
);

mysqli_stmt_bind_param($check, "i", $project_id);
mysqli_stmt_execute($check);

$project_result = mysqli_stmt_get_result($check);

if (mysqli_num_rows($project_result) == 0) {
    die("Project not found or not available.");
}

mysqli_stmt_close($check);

// Submit proposal
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $description = trim($_POST["proposal_description"]);
    $budget = (float) $_POST["proposed_budget"];

    $sql = "INSERT INTO proposals
            (project_id, freelancer_id, proposal_description, proposed_budget)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iisd",
        $project_id,
        $freelancer_id,
        $description,
        $budget
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Proposal Submitted Successfully!";
    } else {
        if (mysqli_errno($conn) == 1062) {
            $message = "You have already submitted a proposal for this project.";
        } else {
            $message = "Proposal Submission Failed!";
        }
    }

    mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Submit Proposal</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>

    <h2>AI Freelancing Platform</h2>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="view-projects.php">Projects</a>
        <a href="logout.php">Logout</a>
    </nav>

</header>

<section class="hero">

    <h1>Submit Your Proposal</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <textarea
            name="proposal_description"
            placeholder="Explain why you are suitable for this project..."
            required
        ></textarea>

        <br><br>

        <input
            type="number"
            name="proposed_budget"
            placeholder="Your Proposed Budget"
            min="1"
            step="0.01"
            required
        >

        <br><br>

        <button type="submit" class="btn">
            Submit Proposal
        </button>

    </form>

</section>

</body>
</html>