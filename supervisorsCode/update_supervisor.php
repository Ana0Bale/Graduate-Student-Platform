
<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB. 
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 */
-->

<?php

// Accessing the information for the DB connection from the configuration file and validating that a user is logged in.
session_start();
require_once('../config.php');
require_once('../validate_session.php');

if (isset($_POST['SUemail'])){

    $SUemail = isset($_POST['SUemail']) ? $_POST['SUemail'] : " ";
    $SUphone = isset($_POST['SUphone']) ? $_POST['SUphone'] : " ";
    $SUname = isset($_POST['SUname']) ? $_POST['SUname'] : " ";
    $SUtitle = isset($_POST['SUtitle']) ? $_POST['SUtitle'] : " ";
    $SUrole = isset($_POST['SUrole']) ? $_POST['SUrole'] : " ";
    $SUlab = isset($_POST['SUlab']) ? $_POST['SUlab'] : " ";


    $query = "UPDATE Supervisor SET SUemail='$SUemail', SUphone='$SUphone', SUname='$SUname', SUtitle='$SUtitle', SUrole='$SUrole', SUlab='$SUlab' WHERE SUemail = '$SUemail'";
    echo $query;

    if (mysqli_query($conn, $query)) {
        echo "Record updated successfully";
        header("Location: view_supervisors.php");
      } else {
        echo "Error updating record: " . mysqli_error($conn);
      }

}
else {
  echo "No supervisor email received on request at update supervisor";
  die();
}

?>
