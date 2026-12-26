<!--
/**
* CS 4342 Database Management
* @author Instruction team with contribution from L. Garnica
* @version 2.0
* Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB.
* Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
*
* This file provides an example of how to separate the interface for the user , e.g., PhP from from the program logic, e.g., PhP statements.
* Modified by: Carlos Marin
*/
-->


<?php
session_start();
require_once('../config.php');
require_once('../validate_session.php');

if (isset($_GET['Sid'])) {
    $sid = $_GET['Sid'];
    $sql = "SELECT * FROM student where Sid = '$sid'";
    $result = $conn->query($sql);
    $row = mysqli_fetch_array($result);
}
else {
    echo "No user id received on request at update_student_interface get";
    die();
}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CS4342 Student Update</title>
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
        <h1>CS Grad Students — Update Student</h1>
        <p>CS 4342 Database Management &nbsp;|&nbsp; Los Informaticos &nbsp;|&nbsp; UTEP Spring 2026</p>
    </div>

    <div style="margin-top: 20px" class="container">
        <h2>Edit Student Record</h2>
        <!-- styling of the form for bootstrap https://getbootstrap.com/docs/4.5/components/forms/ -->
        <!-- Displaying a form with the information of the user so values can be modified
             Note that the ID is not shown to be modified, only other attributes. -->

        <form action="update_student.php" method="post">
            <input type="hidden" name="Sid" id="Sid" value="<?php echo $row['Sid'] ?>">
            
            <div class="form-group">
                <label for="Semail">Email</label>
                <input class="form-control" type="text" id="Semail" name="Semail" value="<?php echo $row['Semail'] ?>">
            </div>
            <div class="form-group">
                <label for="Sgpa">GPA</label>
                <input class="form-control" type="text" id="Sgpa" name="Sgpa" value="<?php echo $row['Sgpa'] ?>">
            </div>
            <div class="form-group">
                <label for="Sprogram">Program</label>
                <input class="form-control" type="text" id="Sprogram" name="Sprogram" value="<?php echo $row['Sprogram'] ?>">
            </div>
            <div class="form-group">
                <label for="Syear_in_program">Year in Program</label>
                <input class="form-control" type="text" id="Syear_in_program" name="Syear_in_program" value="<?php echo $row['Syear_in_program'] ?>">
            </div>
            <div class="form-group">
                <label for="Sclassification">Classification</label>
                <input class="form-control" type="text" id="Sclassification" name="Sclassification" value="<?php echo $row['Sclassification'] ?>">
            </div>
            <div class="form-group">
                <label for="Susername">Username</label>
                <input class="form-control" type="text" id="Susername" name="Susername" value="<?php echo $row['Susername'] ?>">
            </div>
            <div class="form-group">
                <label for="Spassword">Password</label>
                <input class="form-control" type="text" id="Spassword" name="Spassword" value="<?php echo $row['Spassword'] ?>">
            </div>
            <div class="form-group">
                <label for="SUemail">Supervisor Email</label>
                <input class="form-control" type="text" id="SUemail" name="SUemail" value="<?php echo $row['SUemail'] ?>">
            </div>
            <div class="form-group">
                <label for="APhone">Admin Phone</label>
                <input class="form-control" type="text" id="APhone" name="APhone" value="<?php echo $row['APhone'] ?>">
            </div>

            <div class="form-group">
                <input class="btn btn-primary" name='Submit' type="submit" value="Update">
            </div>
        </form>
        <div>
            <br>
            <a href="student_menu.php">Back to Student Menu</a></br>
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
