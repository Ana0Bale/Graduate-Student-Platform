<?php
require_once('config.php');
?>
<!--
/**
* CS 4342 Database Management
* @author Instruction team with contribution from L. Garnica and K. Apodaca
* @version 2.0
* Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB.
* Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
*
* This file creates the user for the DB, that can create students, e.g., the admin creating student records in the system.
* Modified by: Carlos Marin
*/
-->
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CS4342 Create User Account</title>
    <!-- Importing Bootstrap CSS library https://getbootstrap.com/ -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #041E42;
            margin: 0;
            padding: 0;
        }
        .login-card {
            background-color: white;
            border-radius: 8px;
            padding: 40px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
            margin-top: 80px;
            border-top: 5px solid #FF8200;
        }
        .login-title {
            color: #041E42;
            font-size: 26px;
            font-weight: bold;
            border-bottom: 3px solid #FF8200;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        .login-subtitle {
            color: #B1B3B3;
            font-size: 13px;
            margin-bottom: 25px;
        }
        .btn-primary {
            background-color: #041E42 !important;
            border-color: #041E42 !important;
            width: 100%;
            padding: 10px;
            font-size: 16px;
        }
        .btn-primary:hover {
            background-color: #FF8200 !important;
            border-color: #FF8200 !important;
        }
        a {
            color: #041E42;
        }
        a:hover {
            color: #FF8200;
        }
        .utep-footer {
            color: #B1B3B3;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
            font-size: 12px;
            border-top: 1px solid #1a3a6b;
        }
        .utep-logo-text {
            color: #FF8200;
            font-size: 32px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 5px;
        }
        .utep-logo-sub {
            color: #B1B3B3;
            text-align: center;
            font-size: 13px;
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <a href="index_home.html"><div class="utep-logo-text">UTEP</div></a>
                <div class="utep-logo-sub">The University of Texas at El Paso</div>
                <div class="login-card">
                    <div class="login-title">Create User Account</div>
                    <div class="login-subtitle">CS 4342 Database Management &nbsp;|&nbsp; Los Informaticos &nbsp;|&nbsp; Spring 2026</div>
                    <!-- styling of the form for bootstrap https://getbootstrap.com/docs/4.5/components/forms/ -->
                    <form action="create_user.php" method="post">
                        <div class="form-group">
                            <label for="username">User Name</label>
                            <input class="form-control" type="text" id="username" name="username">
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input class="form-control" type="password" id="password" name="password">
                        </div>
                        <div class="form-group">
                            <input class="btn btn-primary" name='Submit' type="submit" value="Create Account">
                        </div>
                    </form>
                    <div>
                        <br>
                        <a href="index.php">Back to User Login Menu</a>
                    </div>

                    <!-- PhP code starts here -->
                    <?php
                        if (isset($_POST['Submit'])){

                            /**
                             * Grab information from the form submission and store values into variables.
                             */
                            $username = isset($_POST['username']) ? $_POST['username'] : " ";
                            $password = isset($_POST['password']) ? $_POST['password'] : " ";

                            //Insert into Student table;
                            $queryUser = "INSERT INTO User (Uusername, Upassword)
                                        VALUES ('".$username."', '".$password."');";
                            if ($conn->query($queryUser) === TRUE) {
                                echo "<p style='color: #041E42; font-weight: bold;'>New user created successfully with the username: ".$username."</p>";
                            } else {
                                echo "Error: " . $queryUser . "<br>" . $conn->error;
                            }
                            // If you want to redirect without seeing messages printed, uncomment the following line:
                            //header("Location: index.php");
                        }
                    ?>
                </div>
                <div class="utep-footer">
                    &copy; 2026 The University of Texas at El Paso &nbsp;|&nbsp; CS 4342 Database Management
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery and JS bundle w/ Popper.js -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
