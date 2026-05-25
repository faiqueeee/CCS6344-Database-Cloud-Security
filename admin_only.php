<?php

include 'auth.php';

/*
-------------------------------------
ROLE-BASED ACCESS CONTROL
-------------------------------------
*/

if ($_SESSION['role'] != 'admin') {

?>

<!DOCTYPE html>
<html>

<head>

    <title>Access Denied</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center p-5">

                    <h1 class="text-danger fw-bold mb-3">
                        Access Denied
                    </h1>

                    <p class="text-muted mb-4">

                        You do not have permission
                        to access this page.

                    </p>

                    <a href="dashboard.php"
                       class="btn btn-dark">

                       Return to Dashboard

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>

<?php

exit();

}

?>