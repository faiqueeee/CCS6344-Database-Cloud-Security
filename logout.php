<?php

session_start();

include 'config.php';

$username = $_SESSION['username'];

$log = $conn->prepare(
    "INSERT INTO logs
    (username, action_type, action)
    VALUES (?, ?, ?)"
);

$action_type = "LOGOUT";

$action =
    $username . " logged out from the system.";

$log->bind_param(
    "sss",
    $username,
    $action_type,
    $action
);

$log->execute();

session_destroy();

header("Location: login.php");

?>