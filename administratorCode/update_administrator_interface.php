<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB.
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 * Modified by Mia Villela for Assignment 3
 * UI Design by Carlos Marin
 */
-->

<?php
session_start();
require_once('../config.php');
require_once('../validate_session.php');

if (isset($_GET['APhone'])) {
    $APhone = $_GET['APhone'];
    $sql = "SELECT * FROM administrator WHERE APhone = '$APhone'";
    $result = $conn->query($sql);
    $row = mysqli_fetch_array($result);
} else {
    echo "No administrator phone received on request at update_administrator_interface get";
    die();
}
?>

<!doctype html>
<html lang="en">

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CS4342 Administrator Update</title>

    <!-- Importing Bootstrap CSS library https://getbootstrap.com/ -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
    <style>

        body {

            background-color: #f8f9fa;

            margin: 0;

            padding: 0;

        }

        .utep-banner {

            background-color: #041E42;

            color: white;

            padding: 20px 30px;

            border-bottom: 5px solid #FF8200;

        }

        .utep-banner h1 {

            margin: 0;

            font-size: 28px;

            letter-spacing: 1px;

        }

        .utep-banner p {

            margin: 5px 0 0 0;

            color: #B1B3B3;

            font-size: 14px;

        }

        .container {

            margin-top: 40px;

        }

        h2 {

            color: #041E42;

            border-bottom: 3px solid #FF8200;

            padding-bottom: 8px;

            margin-bottom: 25px;

            font-weight: bold;

        }

        .btn-primary {

            background-color: #041E42 !important;

            border-color: #041E42 !important;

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

            background-color: #041E42;

            color: #B1B3B3;

            text-align: center;

            padding: 15px;

            margin-top: 60px;

            font-size: 13px;

            border-top: 3px solid #FF8200;

        }

    </style>
</head>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Administrator Update</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="utep-banner">
        <h1>CS Grad Students — Update Administrator</h1>
        <p>CS 4342 Database Management &nbsp;|&nbsp; Los Informaticos &nbsp;|&nbsp; UTEP Spring 2026</p>
    </div>
<div style="margin-top: 20px" class="container">
    <h1>Update Administrator</h1>
    <form action="update_administrator.php" method="post">
        <!-- APhone is the primary key, hidden and not editable -->
        <input type="hidden" name="APhone" id="APhone" value="<?php echo $row['APhone'] ?>">
        <div class="form-group">
            <label for="email">Email</label>
            <input class="form-control" type="email" id="email" name="email" value="<?php echo $row['AEmail'] ?>">
        </div>
        <div class="form-group">
            <label for="name">Name</label>
            <input class="form-control" type="text" id="name" name="name" value="<?php echo $row['AName'] ?>">
        </div>
        <div class="form-group">
            <label for="title">Title</label>
            <input class="form-control" type="text" id="title" name="title" value="<?php echo $row['ATitle'] ?>">
        </div>
        <div class="form-group">
            <label for="username">Username</label>
            <input class="form-control" type="text" id="username" name="username" value="<?php echo $row['AUsername'] ?>">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input class="form-control" type="text" id="password" name="password" value="<?php echo $row['APassword'] ?>">
        </div>
        <div class="form-group">
            <input class="btn btn-primary" name='Submit' type="submit" value="Update">
        </div>
    </form>
    <div>
        <br>
        <a href="administrator_menu.php">Back to Administrator Menu</a>
    </div>
    

        <div class="utep-footer">
            <p>&copy; 2026 The University of Texas at El Paso &nbsp;|&nbsp; CS 4342 Database Management</p>
        </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>