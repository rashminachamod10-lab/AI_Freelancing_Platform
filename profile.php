<?php
session_start();
require_once "php/db_connect.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$message = "";

// Save Profile
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $phone = trim($_POST["phone"]);
    $skills = trim($_POST["skills"]);
    $bio = trim($_POST["bio"]);

    $sql = "UPDATE users
            SET phone = ?, skills = ?, bio = ?
            WHERE user_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssi",
        $phone,
        $skills,
        $bio,
        $user_id
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Profile Updated Successfully!";
    } else {
        $message = "Profile Update Failed!";
    }

    mysqli_stmt_close($stmt);
}

// Get User Details
$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html>
<head>

    <title>My Profile</title>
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

    <h1>My Profile</h1>

    <p>
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST">

        <label>Full Name</label><br>
        <input
            type="text"
            value="<?php echo htmlspecialchars($user["fullname"]); ?>"
            disabled
        >

        <br><br>

        <label>Email</label><br>
        <input
            type="email"
            value="<?php echo htmlspecialchars($user["email"]); ?>"
            disabled
        >

        <br><br>

        <label>Phone Number</label><br>
        <input
            type="text"
            name="phone"
            value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>"
            placeholder="Enter Phone Number"
        >

        <br><br>

        <label>AI Skills</label><br>
        <textarea
            name="skills"
            rows="4"
            placeholder="Enter your AI skills"
        ><?php echo htmlspecialchars($user["skills"] ?? ""); ?></textarea>

        <br><br>

        <label>About Me</label><br>
        <textarea
            name="bio"
            rows="5"
            placeholder="Write something about yourself"
        ><?php echo htmlspecialchars($user["bio"] ?? ""); ?></textarea>

        <br><br>

        <button type="submit" class="btn">
            Update Profile
        </button>

    </form>
    <br><br>

<a href="profile.php" class="btn">
    My Profile
</a>

</section>

</body>
</html>