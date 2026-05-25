<?php

include 'admin_only.php';
include 'config.php';

/*
-------------------------------------
ROLE-BASED ACCESS CONTROL
-------------------------------------
*/

if ($_SESSION['role'] != 'admin') {

    die("Access Denied.");
}

include 'config.php';

/*
-------------------------------------
CHECK ID
-------------------------------------
*/

if (!isset($_GET['id'])) {

    header("Location: view_students.php");
    exit();
}

$id = $_GET['id'];

	/*
	-------------------------------------
	FETCH STUDENT NAME
	-------------------------------------
	*/

	$getStudent = $conn->prepare(
		"SELECT name FROM students
		 WHERE student_id = ?"
	);

	$getStudent->bind_param("i", $id);

	$getStudent->execute();

	$result = $getStudent->get_result();

	$student = $result->fetch_assoc();

	$name = $student['name'];

	/*
-------------------------------------
DELETE QUERY
-------------------------------------
*/

$stmt = $conn->prepare(
    "DELETE FROM students WHERE student_id = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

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

		$action_type = "DELETE";

		$action =
			$username .
			" deleted student record for " .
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

    header("Location: view_students.php");
    exit();

	} else {

    echo "Failed to delete student.";
}

?>