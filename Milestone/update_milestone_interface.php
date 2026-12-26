<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB. 
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 * This file provides an example of how to separate the interface for the user , e.g., PhP from from the program logic, e.g., PhP statements.
 * Modified by Anali Bailey for Assignment 3
 * UI Design by Carlos Marin
 */
-->


<?php
session_start();
require_once('../config.php');
require_once('../validate_session.php');

if (isset($_GET['name'])) {
    $mname = $_GET['name'];
    $sql = "SELECT * FROM Milestone where MName = '$mname'";
    $result = $conn->query($sql);
    $row = mysqli_fetch_array($result);
}
else {
    echo "No milestone name received on request at update_milestone_interface get";
    die();
}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CS4342 Milestone Update</title>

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

<body>
    <div class="utep-banner">
        <h1>CS Grad Students &mdash; Update Student</h1>
        <p>CS 4342 Database Management &nbsp;|&nbsp; Los Informaticos &nbsp;|&nbsp; UTEP Spring 2026</p>
    </div>

    <div style="margin-top: 20px" class="container">
        <h2>Update Milestone</h2>
        <!-- styling of the form for bootstrap https://getbootstrap.com/docs/4.5/components/forms/ -->
        <!-- Displaying a form with the information of the user so values can be modified 
             Note that the name is not shown to be modified, only other attributes. -->

        <form action="update_milestone.php" method="post">
            <input type="hidden" name="MName" id="MName" value="<?php echo $row['MName'] ?>">
            <div class="form-group">
                <label for="date">Date Created</label>
                <input class="form-control" type="text" id="date" name="date" value="<?php echo $row['MDate'] ?>">
            </div>
            <div class="form-group">
                <label for="exam">Qualifying Exam</label>
                <input class="form-control" type="text" id="exam" name="exam" value="<?php echo $row['MQualifying_exam'] ?>">
            </div>
            <div class="form-group">
                <label for="reminders">Set Reminders</label>
                <input class="form-control" type="text" id="reminders" name="reminders" value="<?php echo $row['MReminders_per_semester'] ?>">
            </div>
            <div class="form-group">
                <label for="coursework">Coursework</label>
                <input class="form-control" type="text" id="coursework" name="coursework" value="<?php echo $row['MCoursework'] ?>">
            </div>
            <div class="form-group">
                <label for="id">Student ID</label>
                <input class="form-control" type="text" id="id" name="id" value="<?php echo $row['Sid'] ?>">
            </div>
            <div class="form-group">
                <label for="email">Supervisor Email</label>
                <input class="form-control" type="text" id="email" name="email" value="<?php echo $row['SUemail'] ?>">
            </div>

            <div class="form-group">
                <input class="btn btn-primary" name='Submit' type="submit" value="Update">
            </div>
        </form>
        <div>
            <br>
            <a href="milestone_menu.php">Back to Milestone Menu</a></br>
        </div>
        </div>
        <div class="utep-footer">
            <p>&copy; 2026 The University of Texas at El Paso &nbsp;|&nbsp; CS 4342 Database Management</p>
        </div>

        <!-- jQuery and JS bundle w/ Popper.js -->
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>