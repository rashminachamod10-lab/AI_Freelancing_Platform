<?php

require_once "php/db_connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $role = $_POST["role"];

    // Password Hash
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert User Details
    $sql = "INSERT INTO users (fullname, email, password, role)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $fullname,
        $email,
        $hashed_password,
        $role
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Registration Successful!";
    } else {
        $message = "Registration Failed! Email may already exist.";
    }

    mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - AI Freelancing Platform</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h2>AI Freelancing Platform</h2>
    <nav>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<section class="hero">

    <h1>Create Your Account</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST" action="">

        <input type="text" name="fullname"
               placeholder="Full Name" required>
        <br><br>

        <input type="email" name="email"
               placeholder="Email Address" required>
        <br><br>

        <input type="password" name="password"
               placeholder="Password" required>
        <br><br>

        <select name="role" required>
            <option value="">Select User Type</option>
            <option value="Freelancer">Freelancer</option>
            <option value="Client">Client</option>
        </select>
        <br><br>

        <button type="submit" class="btn">
            Register
        </button>

    </form>

    <p>Already have an account?
        <a href="login.php">Login</a>
    </p>

</section>

</body>
</html>