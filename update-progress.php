<?php
session_start();
require_once "php/db_connect.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "Freelancer") {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $assignment_id = $_POST["assignment_id"];
    $status = $_POST["status"];
    $freelancer_id = $_SESSION["user_id"];

    if ($status == "In Progress" || $status == "Completed") {

        $sql = "UPDATE assignments
                SET status = ?
                WHERE assignment_id = ?
                AND freelancer_id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sii",
            $status,
            $assignment_id,
            $freelancer_id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: my-assignments.php");
            exit();
        } else {
            $message = "Update Failed!";
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = "Invalid Status!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Progress</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h2>AI Freelancing Platform</h2>
</header>

<section class="hero">
    <h1>Update Project Progress</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Assignment ID</label><br>
        <input type="number" name="assignment_id" required><br><br>

        <label>Project Status</label><br>

        <select name="status" required>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
        </select><br><br>

        <button type="submit" class="btn">
            Update Status
        </button>

    </form>

</section>

</body>
</html>