<?php
session_start();
require_once "php/db_connect.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "Client") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $proposal_id = $_POST["proposal_id"];
    $status = $_POST["status"];
    $client_id = $_SESSION["user_id"];

    if ($status != "Accepted" && $status != "Rejected") {
        die("Invalid Status!");
    }

    // Check proposal belongs to this client's project
    $sql = "SELECT proposals.project_id, proposals.freelancer_id
            FROM proposals
            JOIN projects ON proposals.project_id = projects.project_id
            WHERE proposals.proposal_id = ?
            AND projects.client_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $proposal_id, $client_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $proposal = mysqli_fetch_assoc($result);

        $project_id = $proposal["project_id"];
        $freelancer_id = $proposal["freelancer_id"];

        if ($status == "Accepted") {

            // Update proposal status
            $update = "UPDATE proposals SET status = 'Accepted'
                       WHERE proposal_id = ?";

            $update_stmt = mysqli_prepare($conn, $update);
            mysqli_stmt_bind_param($update_stmt, "i", $proposal_id);
            mysqli_stmt_execute($update_stmt);

            // Create assignment
            $insert = "INSERT INTO assignments
                       (project_id, freelancer_id)
                       VALUES (?, ?)";

            $insert_stmt = mysqli_prepare($conn, $insert);
            mysqli_stmt_bind_param(
                $insert_stmt,
                "ii",
                $project_id,
                $freelancer_id
            );

            if (mysqli_stmt_execute($insert_stmt)) {

                // Reject other pending proposals
                $reject = "UPDATE proposals
                           SET status = 'Rejected'
                           WHERE project_id = ?
                           AND proposal_id != ?
                           AND status = 'Pending'";

                $reject_stmt = mysqli_prepare($conn, $reject);
                mysqli_stmt_bind_param(
                    $reject_stmt,
                    "ii",
                    $project_id,
                    $proposal_id
                );
                mysqli_stmt_execute($reject_stmt);

                // Update project status
                $project_update = "UPDATE projects
                                   SET status = 'Assigned'
                                   WHERE project_id = ?";

                $project_stmt = mysqli_prepare($conn, $project_update);
                mysqli_stmt_bind_param($project_stmt, "i", $project_id);
                mysqli_stmt_execute($project_stmt);

                header("Location: view-proposals.php");
                exit();

            } else {
                echo "Assignment Failed: " . mysqli_error($conn);
            }

        } else {

            $update = "UPDATE proposals SET status = 'Rejected'
                       WHERE proposal_id = ?";

            $update_stmt = mysqli_prepare($conn, $update);
            mysqli_stmt_bind_param($update_stmt, "i", $proposal_id);

            if (mysqli_stmt_execute($update_stmt)) {
                header("Location: view-proposals.php");
                exit();
            }
        }

    } else {
        echo "Proposal Not Found!";
    }

} else {
    header("Location: view-proposals.php");
    exit();
}
?>