<?php

include 'auth.php';
include 'config.php';

/*
-------------------------------------
GET STUDENT ID
-------------------------------------
*/

if (!isset($_GET['id'])) {

    header("Location: view_students.php");
    exit();
}

$id = $_GET['id'];

/*
-------------------------------------
FETCH STUDENT DATA
-------------------------------------
*/

$stmt = $conn->prepare(
    "SELECT * FROM students
     WHERE student_id = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

$student = $result->fetch_assoc();

/*
-------------------------------------
IF STUDENT NOT FOUND
-------------------------------------
*/

if (!$student) {

    header("Location: view_students.php");
    exit();
}

$message = "";

/*
-------------------------------------
UPDATE STUDENT
-------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);
    $phone = trim($_POST['phone']);

    /*
    -------------------------------------
    INPUT VALIDATION
    -------------------------------------
    */

    if (
        empty($name) ||
        empty($email) ||
        empty($course) ||
        empty($phone)
    ) {

        $message = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Invalid email format.";

    } else {

        /*
        -------------------------------------
        UPDATE QUERY
        -------------------------------------
        */

        $update = $conn->prepare(
            "UPDATE students
             SET name = ?,
                 email = ?,
                 course = ?,
                 phone = ?
             WHERE student_id = ?"
        );

        $update->bind_param(
            "ssssi",
            $name,
            $email,
            $course,
            $phone,
            $id
        );

        if ($update->execute()) {

            /*
			-------------------------------------
			AUDIT LOG
			-------------------------------------
			*/

			$log = $conn->prepare(
				"INSERT INTO logs
				(username, action_type, action)
				VALUES (?, ?, ?)"
			);

			$username = $_SESSION['username'];

			$action_type = "UPDATE";

			$action =
				$username .
				" updated student record for " .
				$name;

			$log->bind_param(
				"sss",
				$username,
				$action_type,
				$action
			);

			$log->execute();

            header("Location: view_students.php");
            exit();

        } else {

            $message = "Failed to update student.";
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

    <div class="container">

        <a class="navbar-brand fw-bold"
           href="dashboard.php">

           Student Management System

        </a>

        <div>

            <a href="dashboard.php"
               class="btn btn-outline-light btn-sm me-2">

               Dashboard

            </a>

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

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-5">

                    <h2 class="fw-bold mb-3">
                        Edit Student
                    </h2>

                    <p class="text-muted mb-4">

                        Update existing student records securely.

                    </p>

                    <!-- ERROR MESSAGE -->

                    <?php if ($message != "") { ?>

                        <div class="alert alert-danger">

                            <?php echo $message; ?>

                        </div>

                    <?php } ?>

                    <!-- FORM -->

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Student Name

                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="<?php echo htmlspecialchars($student['name']); ?>"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Email Address

                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="<?php echo htmlspecialchars($student['email']); ?>"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Course

                            </label>

                            <input
                                type="text"
                                name="course"
                                class="form-control"
                                value="<?php echo htmlspecialchars($student['course']); ?>"
                                required
                            >

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-semibold">

                                Phone Number

                            </label>

                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                value="<?php echo htmlspecialchars($student['phone']); ?>"
                                required
                            >

                        </div>

                        <!-- BUTTONS -->

                        <div class="d-flex">

                            <button type="submit"
                                    class="btn btn-warning me-2">

                                Update Student

                            </button>

                            <a href="view_students.php"
                               class="btn btn-secondary">

                               Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>