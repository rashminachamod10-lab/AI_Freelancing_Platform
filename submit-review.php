<?php
session_start();
require_once "php/db_connect.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] != "Client") {
    die("Only Clients Can Submit Reviews!");
}

$client_id = $_SESSION["user_id"];
$message = "";

// Submit Review
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $assignment_id = intval($_POST["assignment_id"]);
    $rating = intval($_POST["rating"]);
    $comment = trim($_POST["comment"]);

    if ($rating < 1 || $rating > 5) {
        $message = "Rating must be between 1 and 5!";
    } else {

        $sql = "SELECT assignments.freelancer_id
                FROM assignments
                JOIN projects
                ON assignments.project_id = projects.project_id
                WHERE assignments.assignment_id = ?
                AND projects.client_id = ?
                AND assignments.status = 'Completed'";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $assignment_id, $client_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {

            $assignment = mysqli_fetch_assoc($result);
            $freelancer_id = $assignment["freelancer_id"];

            $insert = "INSERT INTO reviews
                       (assignment_id, client_id, freelancer_id, rating, comment)
                       VALUES (?, ?, ?, ?, ?)";

            $insert_stmt = mysqli_prepare($conn, $insert);

            mysqli_stmt_bind_param(
                $insert_stmt,
                "iiiis",
                $assignment_id,
                $client_id,
                $freelancer_id,
                $rating,
                $comment
            );

            if (mysqli_stmt_execute($insert_stmt)) {
                $message = "Review Submitted Successfully!";
            } else {
                if (mysqli_errno($conn) == 1062) {
                    $message = "You Have Already Reviewed This Project!";
                } else {
                    $message = "Review Submission Failed!";
                }
            }

            mysqli_stmt_close($insert_stmt);

        } else {
            $message = "Invalid Assignment! Only Completed Projects Can Be Reviewed.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Review</title>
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

    <h1>Submit Freelancer Review</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Assignment ID</label><br>

        <input
            type="number"
            name="assignment_id"
            placeholder="Enter Assignment ID"
            required
        >

        <br><br>

        <label>Rating</label><br>

        <select name="rating" required>

            <option value="">Select Rating</option>
            <option value="1">1 - Poor</option>
            <option value="2">2 - Fair</option>
            <option value="3">3 - Good</option>
            <option value="4">4 - Very Good</option>
            <option value="5">5 - Excellent</option>

        </select>

        <br><br>

        <label>Your Review</label><br>

        <textarea
            name="comment"
            rows="5"
            placeholder="Write your review..."
        ></textarea>

        <br><br>

        <button type="submit" class="btn">
            Submit Review
        </button>

    </form>

</section>

</body>
</html>