<?php

include 'auth.php';
include 'config.php';

/*
-------------------------------------
SEARCH FUNCTION
-------------------------------------
*/

$search = "";

if (isset($_GET['search'])) {

    $search = trim($_GET['search']);

    $stmt = $conn->prepare(
        "SELECT * FROM students
         WHERE name LIKE ?
         OR email LIKE ?
         OR course LIKE ?"
    );

    $searchTerm = "%" . $search . "%";

    $stmt->bind_param(
        "sss",
        $searchTerm,
        $searchTerm,
        $searchTerm
    );

    $stmt->execute();

    $result = $stmt->get_result();

} else {

    $result = $conn->query(
        "SELECT * FROM students ORDER BY student_id DESC"
    );
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Students</title>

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

    <!-- PAGE HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h1 class="fw-bold">
                Student Records
            </h1>

            <p class="text-muted">
                Manage student information securely.
            </p>

        </div>

        <a href="add_student.php"
           class="btn btn-success">

           Add Student

        </a>

    </div>

    <!-- SEARCH BAR -->

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="GET"
                  class="d-flex">

                <input
                    type="text"
                    name="search"
                    class="form-control me-2"
                    placeholder="Search by name, email, or course..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >

                <button type="submit"
                        class="btn btn-primary">

                    Search

                </button>

            </form>

        </div>

    </div>

    <!-- STUDENT TABLE -->

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <?php if ($result->num_rows > 0) { ?>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead class="table-dark">

                            <tr>

                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Phone</th>
                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php while($row = $result->fetch_assoc()) { ?>

                            <tr>

                                <td>
                                    <?php echo $row['student_id']; ?>
                                </td>

                                <td class="fw-semibold">
                                    <?php echo htmlspecialchars($row['name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['email']); ?>
                                </td>

                                <td>

                                    <span class="badge bg-primary">

                                        <?php echo htmlspecialchars($row['course']); ?>

                                    </span>

                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['phone']); ?>
                                </td>

                                <td>

                                    <a href="edit_student.php?id=<?php echo $row['student_id']; ?>"
                                       class="btn btn-warning btn-sm me-2">

                                       Edit

                                    </a>

                                    <?php if ($_SESSION['role'] == 'admin') { ?>

									<a href="delete_student.php?id=<?php echo $row['student_id']; ?>"
									   class="btn btn-danger btn-sm"
									   onclick="return confirm('Delete this student?')">

									   Delete

									</a>

									<?php } ?>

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
                        No Students Found
                    </h4>

                    <p class="text-muted">

                        No matching records available.

                    </p>

                </div>

            <?php } ?>

        </div>

    </div>

</div>

</body>
</html>