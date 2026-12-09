<?php
session_start();
require_once "php/db_connect.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] != "Client") {
    die("Only Clients Can View Proposals!");
}

$client_id = $_SESSION["user_id"];

$sql = "SELECT 
            proposals.proposal_id,
            proposals.proposal_description,
            proposals.proposed_budget,
            proposals.status,
            proposals.submitted_at,
            users.fullname,
            projects.project_title
        FROM proposals
        JOIN users ON proposals.freelancer_id = users.user_id
        JOIN projects ON proposals.project_id = projects.project_id
        WHERE projects.client_id = ?
        ORDER BY proposals.submitted_at DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $client_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Proposals</title>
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

    <h1>Freelancer Proposals</h1>

    <?php if (mysqli_num_rows($result) > 0) { ?>

        <?php while ($proposal = mysqli_fetch_assoc($result)) { ?>

            <div class="project-card">

                <h2>
                    <?php echo htmlspecialchars($proposal["project_title"]); ?>
                </h2>

                <p>
                    Freelancer:
                    <?php echo htmlspecialchars($proposal["fullname"]); ?>
                </p>

                <p>
                    Description:
                    <?php echo htmlspecialchars($proposal["proposal_description"]); ?>
                </p>

                <p>
                    Proposed Budget: Rs.
                    <?php echo htmlspecialchars($proposal["proposed_budget"]); ?>
                </p>

                <p>
                    Status:
                    <?php echo htmlspecialchars($proposal["status"]); ?>
                </p>

                <?php if ($proposal["status"] == "Pending") { ?>

                    <form method="POST" action="accept-reject.php">

                        <input type="hidden"
                               name="proposal_id"
                               value="<?php echo $proposal['proposal_id']; ?>">

                        <button type="submit"
                                name="status"
                                value="Accepted"
                                class="btn">
                            Accept
                        </button>

                        <button type="submit"
                                name="status"
                                value="Rejected"
                                class="btn">
                            Reject
                        </button>

                    </form>

                <?php } else { ?>

                    <p>
                        Proposal Decision:
                        <?php echo htmlspecialchars($proposal["status"]); ?>
                    </p>

                <?php } ?>

            </div>

            <br><br>

        <?php } ?>

    <?php } else { ?>

        <p>No Proposals Received Yet.</p>

    <?php } ?>

</section>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>