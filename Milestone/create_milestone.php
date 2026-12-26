<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica and K. Apodaca
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB. 
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 * This file inserts a new record into the table Milestone of the team DB.
 * Modified by Anali Bailey for Assignment 3
 * UI Design by Carlos Marin
 */
-->
<?php
    session_start();
    require_once('../config.php');
    require_once('../validate_session.php');
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CS4342 Create Milestone</title>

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
        <h1>CS Grad Students &mdash; Create Milestone</h1>
        <p>CS 4342 Database Management &nbsp;|&nbsp; Los Informaticos &nbsp;|&nbsp; UTEP Spring 2026</p>
    </div>

    <div style="margin-top: 20px" class="container">
        <h1>New Milestone Record</h1>
        <!-- styling of the form for bootstrap https://getbootstrap.com/docs/4.5/components/forms/ -->
        <form action="create_milestone.php" method="post">
        <div class="form-group">
                <label for="name">Milestone Name</label>
                <input class="form-control" type="text" id="name" name="name">
            </div>
            <div class="form-group">
                <label for="date">Date Created</label>
                <input class="form-control" type="text" id="date" name="date">
            </div>
            <div class="form-group">
                <label for="exam">Qualifying Exam</label>
                <input class="form-control" type="text" id="exam" name="exam">
            </div>
            <div class="form-group">
                <label for="reminders">Set Reminders</label>
                <input class="form-control" type="text" id="reminders" name="reminders">
            </div>
             <div class="form-group">
                <label for="coursework">Coursework</label>
                <input class="form-control" type="text" id="coursework" name="coursework">
            </div>
             <div class="form-group">
                <label for="id">Student ID</label>
                <input class="form-control" type="text" id="id" name="id">
            </div>
             <div class="form-group">
                <label for="email">Supervisor Email</label>
                <input class="form-control" type="text" id="email" name="email">
            </div>
            
            <div class="form-group">
                <input class="btn btn-primary" name='Submit' type="submit" value="Submit">
            </div>
        </form>
        <div>
            <br>
            <a href="milestone_menu.php">Back to Milestone Menu</a></br>
        </div>
    
    
    <?php
       if (isset($_POST['Submit'])){
            /**
             * Grab information from the form submission and store values into variables.
             */
            $MName = isset($_POST['name']) ? $_POST['name'] : " ";
            $MDate = isset($_POST['date']) ? $_POST['date'] : " ";
            $MQualifying_exam = isset($_POST['exam']) ? $_POST['exam'] : " ";
            $MReminders_per_semester = isset($_POST['reminders']) ? $_POST['reminders'] : " ";
            $MCoursework = isset($_POST['coursework']) ? $_POST['coursework'] : " ";
            $Sid = isset($_POST['id']) ? $_POST['id'] : " ";  
            $SUemail = isset($_POST['email']) ? $_POST['email'] : " ";

            //Insert into Milestone table;
            
            $queryMilestone = "INSERT INTO Milestone (MName,MDate,MQualifying_exam,MReminders_per_semester,MCoursework,Sid,SUemail)
                        VALUES ('".$MName."', '".$MDate."', '".$MQualifying_exam."', '".$MReminders_per_semester."', '".$MCoursework."', '".$Sid."', '".$SUemail."');";

            // The query sent to the DB can be printed by not commenting the following row
            //echo $queryMilestone;
            if ($conn->query($queryMilestone) === TRUE) {
            echo "<br> New record created successfully for milestone ".$MName;
            } else {
                echo "<br> The record was not created, the query: <br>" . $queryMilestone . "  <br> Generated the error <br>" . $conn->error;
            }

            // To redirect the page to the student menu right after the query is executed, use the following statement 
            // header("Location: milestone_menu.php");
}
?>
    </div>

    <div class="utep-footer">
        <p>&copy; 2026 The University of Texas at El Paso &nbsp;|&nbsp; CS 4342 Database Management</p>
    </div>



</body>

</html>