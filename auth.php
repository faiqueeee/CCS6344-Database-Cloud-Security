<?php

session_start();

/*
-------------------------------------
CHECK LOGIN
-------------------------------------
*/

if (!isset($_SESSION['username'])) {

    header("Location: login.php");
    exit();
}

/*
-------------------------------------
SESSION TIMEOUT
-------------------------------------
*/

$timeout_duration = 900;

/*
900 seconds = 15 minutes
*/

if (isset($_SESSION['last_activity'])) {

    if (
        (time() - $_SESSION['last_activity'])
        > $timeout_duration
    ) {

        session_unset();

        session_destroy();

        header("Location: login.php?timeout=1");
        exit();
    }
}

/*
-------------------------------------
UPDATE LAST ACTIVITY
-------------------------------------
*/

$_SESSION['last_activity'] = time();

?>