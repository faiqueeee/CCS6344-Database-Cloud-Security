<?php

include 'admin_only.php';
include 'config.php';

$result = $conn->query(
    "SELECT * FROM logs ORDER BY log_time DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Audit Logs</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm border-bottom border-secondary">

    <div class="container">

        <a class="navbar-brand fw-bold fs-4"
           href="dashboard.php">

           Student Security Management System

        </a>

        <div class="d-flex align-items-center">

            <span class="badge bg-warning text-dark me-3 px-3 py-2">

                <?php echo strtoupper($_SESSION['role']); ?>

            </span>

            <a href="dashboard.php"
               class="btn btn-outline-light btn-sm me-2">

               Dashboard

            </a>

			<a href="view_students.php"
               class="btn btn-outline-light btn-sm me-2">

               Students

            </a>

            <a href="logout.php"
               class="btn btn-danger btn-sm">

               Logout

            </a>

        </div>

    </div>

</nav>

<!-- PAGE CONTENT -->

<div class="container py-5">

    <!-- HEADER -->

    <div class="mb-4">

        <h1 class="fw-bold">
            Security Audit Logs
        </h1>

        <p class="text-muted">

            Monitor important security and system activities.

        </p>

    </div>

    <!-- LOG TABLE -->

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <?php if ($result->num_rows > 0) { ?>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead class="table-dark">

                            <tr>

                                <th>Action Type</th>
                                <th>Activity Details</th>
                                <th>Date & Time</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php while($row = $result->fetch_assoc()) { ?>

                            <tr>

                                <!-- ACTION TYPE -->

                                <td>

                                    <?php

                                    $badge = "bg-secondary";

                                    if ($row['action_type'] == "LOGIN") {
                                        $badge = "bg-success";
                                    }

                                    elseif ($row['action_type'] == "LOGOUT") {
                                        $badge = "bg-dark";
                                    }

                                    elseif ($row['action_type'] == "ADD") {
                                        $badge = "bg-primary";
                                    }

                                    elseif ($row['action_type'] == "UPDATE") {
                                        $badge = "bg-warning text-dark";
                                    }

                                    elseif ($row['action_type'] == "DELETE") {
                                        $badge = "bg-danger";
                                    }

                                    ?>

                                    <span class="badge <?php echo $badge; ?>">

                                        <?php echo htmlspecialchars($row['action_type']); ?>

                                    </span>

                                </td>

                                <!-- DETAILS -->

                                <td class="fw-semibold">

                                    <?php echo htmlspecialchars($row['action']); ?>

                                </td>

                                <!-- TIME -->

                                <td class="text-muted">

                                    <?php echo $row['log_time']; ?>

                                </td>

                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>

            <?php } else { ?>

                <!-- EMPTY STATE -->

                <div class="text-center py-5">

                    <h4 class="fw-bold">
                        No Logs Available
                    </h4>

                    <p class="text-muted">

                        Security activities will appear here.

                    </p>

                </div>

            <?php } ?>

        </div>

    </div>

    <!-- SECURITY INFO -->

    <div class="card border-0 shadow-sm mt-4">

        <div class="card-body">

            <h5 class="fw-bold mb-3">
                Audit Logging Security
            </h5>

            <p class="text-muted mb-0">

                The system records critical activities such as
                logins,
                logouts,
                student record modifications,
                and deletion events
                to improve monitoring,
                accountability,
                and repudiation prevention.

            </p>

        </div>

    </div>

</div>

</body>
</html>