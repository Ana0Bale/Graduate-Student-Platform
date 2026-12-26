
<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB. 
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 * Modified by Anali Bailey for Assignment 3
 */
-->

<?php

// Accessing the information for the DB connection from the configuration file and validating that a user is logged in.
session_start();
require_once('../config.php');
require_once('../validate_session.php');

if (isset($_POST['Mname'])){

    $deadlineName = isset($_POST['Mname']) ? $_POST['Mname'] : " ";
    $deadlineTime = isset($_POST['deadline']) ? $_POST['deadline'] : " ";
    $deadlineOld = isset($_POST['ogDeadline']) ? $_POST['ogDeadline'] : " ";

    $query = "UPDATE MDeadlines SET MDeadline ='$deadlineTime' WHERE Mname = '$deadlineName' AND MDeadline ='$deadlineOld'";
    //echo $query;

    if (mysqli_query($conn, $query)) {
        //echo "Record updated successfully";
        header("Location: view_deadlines.php");
        exit();
      } else {
        echo "Error updating record: " . mysqli_error($conn);
      }

}
else {
  echo "No Milestone name received on request at update Deadlines";
  die();
}

?>
