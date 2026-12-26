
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

if (isset($_POST['MName'])){

    $mname = isset($_POST['MName']) ? $_POST['MName'] : " ";
    $mdate = isset($_POST['date']) ? $_POST['date'] : " ";
    $mqualifying_exam = isset($_POST['exam']) ? $_POST['exam'] : " ";
    $mreminders_per_semester = isset($_POST['reminders']) ? $_POST['reminders'] : " ";
    $mcoursework = isset($_POST['coursework']) ? $_POST['coursework'] : " ";
    $sid = isset($_POST['id']) ? $_POST['id'] : " ";  
    $suemail = isset($_POST['email']) ? $_POST['email'] : " ";

    $query = "UPDATE Milestone SET MDate='$mdate', MQualifying_exam='$mqualifying_exam', MReminders_per_semester='$mreminders_per_semester', MCoursework='$mcoursework', Sid='$sid', SUemail='$suemail' WHERE MName = '$mname'";
    //echo $query;

    if (mysqli_query($conn, $query)) {
        //echo "Record updated successfully";
        header("Location: view_milestones.php");
        exit();
      } else {
        echo "Error updating record: " . mysqli_error($conn);
      }

}
else {
  echo "No milestone name received on request at update milestone";
  die();
}

?>
