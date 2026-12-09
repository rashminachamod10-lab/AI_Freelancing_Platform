<?php

session_start();

require_once "php/db_connect.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Only clients can post projects
if ($_SESSION["role"] !== "Client") {
    die("Only clients can post projects.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $client_id = $_SESSION["user_id"];
    $title = trim($_POST["project_title"]);
    $description = trim($_POST["description"]);
    $budget = $_POST["budget"];
    $deadline = $_POST["deadline"];

    $sql = "INSERT INTO projects
            (client_id, project_title, description, budget, deadline)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "issds",
        $client_id,
        $title,
        $description,
        $budget,
        $deadline
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Project Posted Successfully!";
    } else {
        $message = "Project Posting Failed!";
    }

    mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Post Project</title>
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

    <h1>Post Your Project</h1>

    <p>
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST">

        <input
            type="text"
            name="project_title"
            placeholder="Project Title"
            required
        >

        <br><br>

        <textarea
            name="description"
            placeholder="Project Description"
            required
        ></textarea>

        <br><br>

        <input
            type="number"
            name="budget"
            placeholder="Project Budget"
            min="1"
            step="0.01"
            required
        >

        <br><br>

        <label>Project Deadline</label>

        <br><br>

        <input
            type="date"
            name="deadline"
            min="<?php echo date('Y-m-d'); ?>"
            required
        >

        <br><br>

        <button type="submit" class="btn">
            Post Project
        </button>

    </form>

</section>

</body>
</html>