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

// Delete User
if (isset($_GET["delete"])) {

    $user_id = intval($_GET["delete"]);

    // Prevent Admin from deleting own account
    if ($user_id == $_SESSION["user_id"]) {
        header("Location: manage-users.php?error=self");
        exit();
    }

    $sql = "DELETE FROM users WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $user_id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: manage-users.php?deleted=1");
        exit();
    } else {
        header("Location: manage-users.php?error=delete");
        exit();
    }
}

// Get All Users
$sql = "SELECT user_id, fullname, email, role, created_at
        FROM users
        ORDER BY user_id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Users</title>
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

    <h1>Manage Users</h1>

    <?php if (isset($_GET["deleted"])) { ?>
        <p style="color:green;">User Deleted Successfully!</p>
    <?php } ?>

    <?php if (isset($_GET["error"])) { ?>
        <p style="color:red;">
            <?php
            if ($_GET["error"] == "self") {
                echo "You cannot delete your own Admin account!";
            } else {
                echo "Unable to delete this user. This user may have related records.";
            }
            ?>
        </p>
    <?php } ?>

    <?php if ($result && mysqli_num_rows($result) > 0) { ?>

        <?php while ($user = mysqli_fetch_assoc($result)) { ?>

            <div class="project-card">

                <h2>
                    <?php echo htmlspecialchars($user["fullname"]); ?>
                </h2>

                <p>
                    User ID:
                    <?php echo htmlspecialchars($user["user_id"]); ?>
                </p>

                <p>
                    Email:
                    <?php echo htmlspecialchars($user["email"]); ?>
                </p>

                <p>
                    Role:
                    <?php echo htmlspecialchars($user["role"]); ?>
                </p>

                <p>
                    Registered Date:
                    <?php echo htmlspecialchars($user["created_at"]); ?>
                </p>

                <a href="edit-user.php?id=<?php echo $user["user_id"]; ?>"
                   class="btn">Edit User</a>

                <?php if ($user["user_id"] != $_SESSION["user_id"]) { ?>

                    <a href="manage-users.php?delete=<?php echo $user["user_id"]; ?>"
                       class="btn"
                       onclick="return confirm('Are you sure you want to delete this user?');">
                       Delete User
                    </a>

                <?php } ?>

            </div>

            <br><br>

        <?php } ?>

    <?php } else { ?>

        <p>No Users Found!</p>

    <?php } ?>

</section>

</body>
</html>