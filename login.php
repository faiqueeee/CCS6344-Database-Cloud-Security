<?php
session_start();

/*
-------------------------------------
REDIRECT IF ALREADY LOGGED IN
-------------------------------------
*/

if (isset($_SESSION['username'])) {

    header("Location: dashboard.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Login - Student Management System
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

    <div class="row justify-content-center align-items-center"
         style="min-height: 100vh;">

        <div class="col-md-5">

            <!-- LOGIN CARD -->

            <div class="card border-0 shadow-lg">

                <div class="card-body p-5">

                    <!-- TITLE -->

                    <div class="text-center mb-4">

                        <h1 class="fw-bold">

                            Student Management System

                        </h1>

                        <p class="text-muted">

                            Secure Database & Cloud Security Application

                        </p>

                    </div>

                    <!-- LOGIN ERROR MESSAGE -->

                    <?php if (isset($_GET['error'])) { ?>

                        <div class="alert alert-danger">

                            Invalid username or password.

                        </div>

                    <?php } ?>

                    <!-- SESSION TIMEOUT MESSAGE -->

                    <?php if (isset($_GET['timeout'])) { ?>

                        <div class="alert alert-warning">

                            Session expired.
                            Please login again.

                        </div>

                    <?php } ?>

                    <!-- ACCESS DENIED MESSAGE -->

                    <?php if (isset($_GET['denied'])) { ?>

                        <div class="alert alert-danger">

                            Access denied.
                            Administrator permission required.

                        </div>

                    <?php } ?>

                    <!-- LOGIN FORM -->

                    <form action="login_process.php"
                          method="POST">

                        <!-- USERNAME -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Username

                            </label>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                placeholder="Enter username"
                                required
                            >

                        </div>

                        <!-- PASSWORD -->

                        <div class="mb-4">

                            <label class="form-label fw-semibold">

                                Password

                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Enter password"
                                required
                            >

                        </div>

                        <!-- LOGIN BUTTON -->

                        <button type="submit"
                                class="btn btn-dark w-100">

                            Login

                        </button>

                    </form>

                    <!-- SECURITY INFO -->

                    <div class="mt-4 text-center">

                        <small class="text-muted">

                            Protected with:
                            Password Hashing,
                            Session Authentication,
                            RBAC,
                            Audit Logging,
                            and SQL Injection Prevention.

                        </small>

                    </div>

                </div>

            </div>

            <!-- FOOTER -->

            <div class="text-center mt-3">

                <small class="text-muted">

                    CCS6344 Database & Cloud Security Assignment

                </small>

            </div>

        </div>

    </div>

</div>

</body>
</html>