<?php
session_start();
require_once('../config.php');
require_once('../validate_session.php');
?>
<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica and K. Apodaca
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB.
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 * This file inserts a new record  into the table Student of your DB.
 * Modified by: Carlos Marin
 */
-->
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CS4342 Create Student</title>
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
        <h1>CS Grad Students — Create Student</h1>
        <p>CS 4342 Database Management &nbsp;|&nbsp; Los Informaticos &nbsp;|&nbsp; UTEP Spring 2026</p>
    </div>

    <div style="margin-top: 20px" class="container">
        <h2>New Student Record</h2>
        <form action="create_student.php" method="post">
            <div class="form-group">
                <label for="id">ID</label>
                <input class="form-control" type="text" id="id" name="id">
            </div>
            <div class="form-group">
                <label for="firstname">First Name</label>
                <input class="form-control" type="text" id="firstname" name="firstname">
            </div>
            <div class="form-group">
                <label for="middlename">Middle Name</label>
                <input class="form-control" type="text" id="middlename" name="middlename">
            </div>
            <div class="form-group">
                <label for="lastname">Last Name</label>
                <input class="form-control" type="text" id="lastname" name="lastname">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input class="form-control" type="text" id="email" name="email">
            </div>
            <div class="form-group">
                <label for="gpa">GPA</label>
                <input class="form-control" type="text" id="gpa" name="gpa">
            </div>
            <div class="form-group">
                <label for="program">Program</label>
                <input class="form-control" type="text" id="program" name="program">
            </div>
            <div class="form-group">
                <label for="year">Year in Program</label>
                <input class="form-control" type="text" id="year" name="year">
            </div>
            <div class="form-group">
                <label for="classification">Classification</label>
                <input class="form-control" type="text" id="classification" name="classification">
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input class="form-control" type="text" id="username" name="username">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input class="form-control" type="text" id="password" name="password">
            </div>
            <div class="form-group">
                <label for="suemail">Supervisor Email</label>
                <input class="form-control" type="text" id="suemail" name="suemail">
            </div>
            <div class="form-group">
                <label for="aphone">Admin Phone</label>
                <input class="form-control" type="text" id="aphone" name="aphone">
            </div>
            <div class="form-group">
                <input class="btn btn-primary" name='Submit' type="submit" value="Submit">
            </div>
        </form>
        <div>
            <br>
            <a href="student_menu.php">Back to Student Menu</a></br>
        </div>

        <?php
        if (isset($_POST['Submit'])){

            /**
             * Grab information from the form submission and store values into variables.
             */
            $sid = isset($_POST['id']) ? $_POST['id'] : '';
            $sfirstname = isset($_POST['firstname']) ? $_POST['firstname'] : '';
            $smiddlename = isset($_POST['middlename']) ? $_POST['middlename'] : '';
            $slastname = isset($_POST['lastname']) ? $_POST['lastname'] : '';
            $semail = isset($_POST['email']) ? $_POST['email'] : '';
            $sgpa = isset($_POST['gpa']) ? $_POST['gpa'] : '';
            $sprogram = isset($_POST['program']) ? $_POST['program'] : '';
            $syear = isset($_POST['year']) ? $_POST['year'] : '';
            $sclassification = isset($_POST['classification']) ? $_POST['classification'] : '';
            $susername = isset($_POST['username']) ? $_POST['username'] : '';
            $spassword = isset($_POST['password']) ? $_POST['password'] : '';
            $ssuemail = !empty($_POST['suemail']) ? $_POST['suemail'] : NULL;
            $saphone = !empty($_POST['aphone']) ? $_POST['aphone'] : NULL;

            //Insert into Student table;
            $queryStudent = "INSERT INTO student (SfirstName, SmiddleName, SlastName, Sid, Semail, Sgpa, Sprogram, Syear_in_program, Sclassification, Susername, Spassword, SUemail, APhone) Values ('$sfirstname', '$smiddlename', '$slastname', '$sid', '$semail', '$sgpa', '$sprogram', '$syear', '$sclassification', '$susername', '$spassword', " . ($ssuemail === NULL ? "NULL" : "'$ssuemail'") . ", " . ($saphone === NULL ? "NULL" : "'$saphone'") . ")";

            //echo $queryStudent;
            if ($conn->query($queryStudent) === TRUE) {
                echo "<br> New record created successfully for student id ".$sid;
            } else {
                echo "<br> The record was not created, the query: <br>" . $queryStudent . "  <br> Generated the error <br>" . $conn->error;
            }

            // header("Location: student_menu.php");
        }
        ?>
    </div>

    <div class="utep-footer">
        <p>&copy; 2026 The University of Texas at El Paso &nbsp;|&nbsp; CS 4342 Database Management</p>
    </div>

</body>
</html>
