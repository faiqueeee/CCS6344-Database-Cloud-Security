<?php

include 'auth.php';
include 'config.php';

/*
-------------------------------------
TOTAL STUDENTS
-------------------------------------
*/

$totalStudentsQuery =
    $conn->query(
        "SELECT COUNT(*) AS total
         FROM students"
    );

$totalStudents =
    $totalStudentsQuery
    ->fetch_assoc()['total'];

/*
-------------------------------------
TOTAL LOGS
-------------------------------------
*/

$totalLogs = 0;

if ($_SESSION['role'] == 'admin') {

    $totalLogsQuery =
        $conn->query(
            "SELECT COUNT(*) AS total
             FROM logs"
        );

    $totalLogs =
        $totalLogsQuery
        ->fetch_assoc()['total'];
}

/*
-------------------------------------
RECENT STUDENTS
-------------------------------------
*/

$recentStudents =
    $conn->query(
        "SELECT *
         FROM students
         ORDER BY student_id DESC
         LIMIT 4"
    );

/*
-------------------------------------
RECENT LOGS
-------------------------------------
*/

$recentLogs = null;

if ($_SESSION['role'] == 'admin') {

    $recentLogs =
        $conn->query(
            "SELECT *
             FROM logs
             ORDER BY log_time DESC
             LIMIT 4"
        );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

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

            <a href="view_students.php"
               class="btn btn-outline-light btn-sm me-2">

               Students

            </a>

            <?php if ($_SESSION['role'] == 'admin') { ?>

			<a href="view_logs.php"
			   class="btn btn-outline-light btn-sm me-2">

			   Logs

			</a>

			<?php } ?>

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

    <div class="mb-5">

        <h1 class="fw-bold">
            Welcome back,
            <?php echo htmlspecialchars($_SESSION['username']); ?>
        </h1>

        <p class="text-muted fs-5">

            Monitor student records and system activities securely.

        </p>

    </div>

    <!-- STATS -->

    <div class="row g-4 mb-5">

        <!-- TOTAL STUDENTS -->

        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h6 class="text-muted">
                        Total Students
                    </h6>

                    <h1 class="fw-bold">

                        <?php echo $totalStudents; ?>

                    </h1>

                </div>

            </div>

        </div>

        <!-- TOTAL LOGS -->

        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h6 class="text-muted">
                        Audit Logs
                    </h6>

                    <h1 class="fw-bold">

                        <?php
                        echo ($_SESSION['role'] == 'admin')
                             ? $totalLogs
                             : 'Restricted';
                        ?>

                    </h1>

                </div>

            </div>

        </div>

        <!-- ROLE -->

        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h6 class="text-muted">
                        Current Role
                    </h6>

                    <h3 class="fw-bold">

                        <?php
                        echo strtoupper($_SESSION['role']);
                        ?>

                    </h3>

                </div>

            </div>

        </div>

        <!-- STATUS -->

        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h6 class="text-muted">
                        System Status
                    </h6>

                    <h3 class="fw-bold text-success">

                        Secure

                    </h3>

                </div>

            </div>

        </div>

    </div>

    <!-- MAIN PANELS -->

    <div class="row g-4">

        <!-- RECENT STUDENTS -->

        <div class="col-lg-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h4 class="fw-bold mb-0">
                            Recent Students
                        </h4>

                        <a href="view_students.php"
                           class="btn btn-primary btn-sm">

                           View All

                        </a>

                    </div>

                    <?php if ($recentStudents->num_rows > 0) { ?>

                        <?php while($student = $recentStudents->fetch_assoc()) { ?>

                            <div class="border rounded p-3 mb-3">

                                <h6 class="fw-bold mb-1">

                                    <?php
                                    echo htmlspecialchars($student['name']);
                                    ?>

                                </h6>

                                <small class="text-muted">

                                    <?php
                                    echo htmlspecialchars($student['course']);
                                    ?>

                                </small>

                            </div>

                        <?php } ?>

                    <?php } else { ?>

                        <p class="text-muted">

                            No student records found.

                        </p>

                    <?php } ?>

                </div>

            </div>

        </div>

        <!-- RECENT LOGS -->

        <div class="col-lg-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h4 class="fw-bold mb-0">
                            Audit Monitoring
                        </h4>

                        <?php if ($_SESSION['role'] == 'admin') { ?>

                            <a href="view_logs.php"
                               class="btn btn-dark btn-sm">

                               View Logs

                            </a>

                        <?php } ?>

                    </div>

                    <!-- ADMIN VIEW -->

                    <?php if ($_SESSION['role'] == 'admin') { ?>

                        <?php while($log = $recentLogs->fetch_assoc()) { ?>

                            <div class="border rounded p-3 mb-3">

                                <div class="d-flex justify-content-between">

                                    <span class="badge bg-dark">

                                        <?php
                                        echo htmlspecialchars(
                                            $log['action_type']
                                        );
                                        ?>

                                    </span>

                                    <small class="text-muted">

                                        <?php
                                        echo $log['log_time'];
                                        ?>

                                    </small>

                                </div>

                                <p class="mt-2 mb-0 fw-semibold">

                                    <?php
                                    echo htmlspecialchars(
                                        $log['action']
                                    );
                                    ?>

                                </p>

                            </div>

                        <?php } ?>

                    <?php } else { ?>

                        <!-- STAFF RESTRICTED VIEW -->

                        <div class="text-center py-5">

                            <h5 class="fw-bold text-muted">

                                Restricted Access

                            </h5>

                            <p class="text-muted">

                                Audit monitoring is available
                                for administrators only.

                            </p>

                            <button class="btn btn-secondary"
                                    disabled>

                                Admin Only

                            </button>

                        </div>

                    <?php } ?>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>