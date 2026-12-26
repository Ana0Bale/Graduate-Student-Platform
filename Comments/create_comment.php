<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica and K. Apodaca
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB. 
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 * This file inserts a new record into the table MComments of the team DB.
 * Modified by Anali Bailey for Assignment 3
 */
-->
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CS4342 Create Milestone Comment</title>

    <!-- Importing Bootstrap CSS library https://getbootstrap.com/ -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
</head>

<body>
    <div style="margin-top: 20px" class="container">
        <h1>Create Comment</h1>
        <!-- styling of the form for bootstrap https://getbootstrap.com/docs/4.5/components/forms/ -->
        <form action="create_comment.php" method="post">
        <div class="form-group">
                <label for="name">Milestone Name</label>
                <input class="form-control" type="text" id="name" name="name">
            </div>
            <div class="form-group">
                <label for="comment">Milestone Comment</label>
                <input class="form-control" type="text" id="comment" name="comment">
            </div>
            
            <div class="form-group">
                <input class="btn btn-primary" name='Submit' type="submit" value="Submit">
            </div>
        </form>
        <div>
            <br>
            <a href="comment_menu.php">Back to Comment Menu</a></br>
        </div>
    
    
    <?php
        session_start();
        require_once('../config.php');
        require_once('../validate_session.php');
        if (isset($_POST['Submit'])){

    
            /**
             * Grab information from the form submission and store values into variables.
             */
            $commentName = isset($_POST['name']) ? $_POST['name'] : " ";  
            $commentText = isset($_POST['comment']) ? $_POST['comment'] : " ";
            
            //Insert into MComments table;
            
            $queryComment  = "INSERT INTO MComments (Mname,MComment)
                        VALUES ('".$commentName."', '".$commentText."');";

            // The query sent to the DB can be printed by not commenting the following row
            //echo $queryComment;
            if ($conn->query($queryComment) === TRUE) {
            echo "<br> New record created successfully for comment with milestone name ".$commentName;
            } else {
                echo "<br> The record was not created, the query: <br>" . $queryComment . "  <br> Generated the error <br>" . $conn->error;
            }

            // To redirect the page to the student menu right after the query is executed, use the following statement 
            // header("Location: comment_menu.php");
}
?>


</body>

</html>