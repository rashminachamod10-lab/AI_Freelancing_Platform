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
    header("Location: manage-users.php");
    exit();
}

$user_id = intval($_GET["id"]);

// Get User Details
$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User Not Found!");
}

// Update User
if (isset($_POST["update"])) {

    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $role = $_POST["role"];

    if ($fullname == "" || $email == "") {
        $error = "Please fill all required fields!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address!";
    } elseif (!in_array($role, ["Freelancer", "Client", "Admin"])) {
        $error = "Invalid user role!";
    } else {

        $sql = "UPDATE users 
                SET fullname = ?, email = ?, role = ?
                WHERE user_id = ?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "sssi",
            $fullname,
            $email,
            $role,
            $user_id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: manage-users.php?updated=1");
            exit();
        } else {
            $error = "Update Failed! Email may already exist.";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h2>AI Freelancing Platform - Admin</h2>

    <nav>
        <a href="admin-dashboard.php">Dashboard</a>
        <a href="manage-users.php">Manage Users</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="hero">

    <h1>Edit User Details</h1>

    <?php if (isset($error)) { ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Full Name</label><br>
        <input type="text" name="fullname"
        value="<?php echo htmlspecialchars($user["fullname"]); ?>"
        required>

        <br><br>

        <label>Email</label><br>
        <input type="email" name="email"
        value="<?php echo htmlspecialchars($user["email"]); ?>"
        required>

        <br><br>

        <label>User Role</label><br>

        <select name="role" required>

            <option value="Freelancer"
            <?php if ($user["role"] == "Freelancer") echo "selected"; ?>>
                Freelancer
            </option>

            <option value="Client"
            <?php if ($user["role"] == "Client") echo "selected"; ?>>
                Client
            </option>

            <option value="Admin"
            <?php if ($user["role"] == "Admin") echo "selected"; ?>>
                Admin
            </option>

        </select>

        <br><br>

        <button type="submit" name="update" class="btn">
            Update User
        </button>

    </form>

</section>

</body>
</html>