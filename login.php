<?php
session_start();
require_once "php/db_connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["fullname"] = $user["fullname"];
            $_SESSION["role"] = $user["role"];

            if ($user["role"] == "Admin") {
                header("Location: admin-dashboard.php");
            } else {
                header("Location: dashboard.php");
            }

            exit();

        } else {
            $message = "Incorrect Password!";
        }

    } else {
        $message = "Email Not Found!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - AI Freelancing Platform</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h2>AI Freelancing Platform</h2>

    <nav>
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
    </nav>
</header>

<section class="hero">

    <h1>Login</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Email Address</label><br>

        <input type="email" name="email"
               placeholder="Enter Your Email" required>

        <br><br>

        <label>Password</label><br>

        <input type="password" name="password"
               placeholder="Enter Your Password" required>

        <br><br>

        <button type="submit" class="btn">Login</button>

    </form>

    <br>

    <p>
        Don't have an account?
        <a href="register.php">Register Here</a>
    </p>

</section>

</body>
</html>