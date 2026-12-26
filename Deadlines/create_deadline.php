<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica and K. Apodaca
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB. 
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 * This file inserts a new record  into the table Student of your DB.
 * Modified by Anali Bailey for Assignment 3
 */
-->
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CS4342 Create Milestone Deadline</title>

    <!-- Importing Bootstrap CSS library https://getbootstrap.com/ -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
</head>

<body>
    <div style="margin-top: 20px" class="container">
        <h1>Create Deadline</h1>
        <!-- styling of the form for bootstrap https://getbootstrap.com/docs/4.5/components/forms/ -->
        <form action="create_deadline.php" method="post">
        <div class="form-group">
                <label for="name">Milestone Name</label>
                <input class="form-control" type="text" id="name" name="name">
            </div>
            <div class="form-group">
                <label for="deadline">Deadline</label>
                <input class="form-control" type="text" id="deadline" name="deadline">
            </div>
            
            <div class="form-group">
                <input class="btn btn-primary" name='Submit' type="submit" value="Submit">
            </div>
        </form>
        <div>
            <br>
            <a href="deadline_menu.php">Back to Deadline Menu</a></br>
        </div>
    
    
    <?php
        session_start();
        require_once('../config.php');
        require_once('../validate_session.php');
        if (isset($_POST['Submit'])){

    
            /**
             * Grab information from the form submission and store values into variables.
             */
            $deadlineName = isset($_POST['name']) ? $_POST['name'] : " ";  
            $deadlineTime = isset($_POST['deadline']) ? $_POST['deadline'] : " ";
            
            //Insert into Student table;
            
            $queryDeadline  = "INSERT INTO MDeadlines (Mname,MDeadline)
                        VALUES ('".$deadlineName."', '".$deadlineTime."');";

            // The query sent to the DB can be printed by not commenting the following row
            //echo $queryStudent;
            if ($conn->query($queryDeadline) === TRUE) {
            echo "<br> New record created successfully for Deadline with Milestone Name ".$deadlineName;
            } else {
                echo "<br> The record was not created, the query: <br>" . $queryDeadline . "  <br> Generated the error <br>" . $conn->error;
            }

            // To redirect the page to the student menu right after the query is executed, use the following statement 
            // header("Location: student_menu.php");
}
?>


</body>

</html>