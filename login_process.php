<?php

session_start();

include 'config.php';

/*
-------------------------------------
CHECK REQUEST METHOD
-------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    /*
    -------------------------------------
    INPUT VALIDATION
    -------------------------------------
    */

    if (
        empty($username) ||
        empty($password)
    ) {

        header("Location: login.php?error=1");
        exit();
    }

    /*
    -------------------------------------
    PREPARED STATEMENT
    -------------------------------------
    */

    $stmt = $conn->prepare(
        "SELECT * FROM users
         WHERE username = ?"
    );

    $stmt->bind_param(
        "s",
        $username
    );

    $stmt->execute();

    $result = $stmt->get_result();

    /*
    -------------------------------------
    CHECK USER EXISTS
    -------------------------------------
    */

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        /*
        -------------------------------------
        VERIFY HASHED PASSWORD
        -------------------------------------
        */

        if (
            password_verify(
                $password,
                $user['password']
            )
        ) {

            /*
            -------------------------------------
            CREATE SESSION
            -------------------------------------
            */

            $_SESSION['username'] = $user['username'];

            $_SESSION['role'] = $user['role'];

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

            $action_type = "LOGIN";

            $action =
                $username .
                " logged into the system.";

            $log->bind_param(
                "sss",
                $username,
                $action_type,
                $action
            );

            $log->execute();

            /*
            -------------------------------------
            REDIRECT TO DASHBOARD
            -------------------------------------
            */

            header("Location: dashboard.php");
            exit();

        } else {

            /*
            -------------------------------------
            WRONG PASSWORD
            -------------------------------------
            */

            header("Location: login.php?error=1");
            exit();
        }

    } else {

        /*
        -------------------------------------
        USER NOT FOUND
        -------------------------------------
        */

        header("Location: login.php?error=1");
        exit();
    }

}

?>