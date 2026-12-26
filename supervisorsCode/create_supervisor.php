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
 */
-->
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CS4342 Create Supervisor</title>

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
        <h1>CS Grad Students — Create Supervisor</h1>
        <p>CS 4342 Database Management &nbsp;|&nbsp; Los Informaticos &nbsp;|&nbsp; UTEP Spring 2026</p>
    </div>

    <div style="margin-top: 20px" class="container">
        <h2>New Supervisor Record</h2>
        <!-- styling of the form for bootstrap https://getbootstrap.com/docs/4.5/components/forms/ -->
        <form action="create_supervisor.php" method="post">
        <div class="form-group">
                <label for="SUemail">Email</label>
                <input class="form-control" type="text" id="SUemail" name="SUemail">
            </div>
            <div class="form-group">
                <label for="SUphone">Phone</label>
                <input class="form-control" type="text" id="SUphone" name="SUphone">
            </div>
            <div class="form-group">
                <label for="SUname">Name</label>
                <input class="form-control" type="text" id="SUname" name="SUname">
            </div>
            <div class="form-group">
                <label for="SUtitle">Title</label>
                <input class="form-control" type="text" id="SUtitle" name="SUtitle">
            </div>
	    <div class="form-group">
                <label for="SUrole">Role</label>
                <input class="form-control" type="text" id="SUrole" name="SUrole">
            </div>
	    <div class="form-group">
                <label for="SUlab">Lab</label>
                <input class="form-control" type="text" id="SUlab" name="SUlab">
            </div>
            
            <div class="form-group">
                <input class="btn btn-primary" name='Submit' type="submit" value="Submit">
            </div>
        </form>
        <div>
            <br>
            <a href="supervisor_menu.php">Back to Supervisor Menu</a></br>
        </div>
    
    
    <?php
        if (isset($_POST['Submit'])){

    
            /**
             * Grab information from the form submission and store values into variables.
             */
            $SUemail = isset($_POST['SUemail']) ? $_POST['SUemail'] : " ";  
            $SUphone = isset($_POST['SUphone']) ? $_POST['SUphone'] : " ";
            $SUname = isset($_POST['SUname']) ? $_POST['SUname'] : " ";
            $SUtitle = isset($_POST['SUtitle']) ? $_POST['SUtitle'] : " ";
	    $SUrole = isset($_POST['SUrole']) ? $_POST['SUrole'] : " ";
	    $SUlab = isset($_POST['SUlab']) ? $_POST['SUlab'] : " ";
            
            //Insert into Student table;
            
            $querySupervisor  = "INSERT INTO Supervisor (SUemail,SUphone,SUname,SUtitle,SUrole,SUlab)
                        VALUES ('".$SUemail."', '".$SUphone."', '".$SUname."', '".$SUtitle."', '".$SUrole."', '".$SUlab."');";

            // The query sent to the DB can be printed by not commenting the following row
            //echo $queryStudent;
            if ($conn->query($querySupervisor) === TRUE) {
            echo "<br> New record created successfully for supervisor email ".$SUemail;
            } else {
                echo "<br> The record was not created, the query: <br>" . $querySupervisor . "  <br> Generated the error <br>" . $conn->error;
            }

            // To redirect the page to the student menu right after the query is executed, use the following statement 
            // header("Location: supervisor_menu.php");
}
?>

<div class="utep-footer">
    <p>&copy; 2026 The University of Texas at El Paso &nbsp;|&nbsp; CS 4342 Database Management</p>
</div>

</body>

</html>