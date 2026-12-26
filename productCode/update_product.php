
<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB. 
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 * Modified by Mia Villela for Assignment 3
 * UI Design by Carlos Marin
 */
-->

<?php

// Accessing the information for the DB connection from the configuration file and validating that a user is logged in.
session_start();
require_once('../config.php');
require_once('../validate_session.php');

if (isset($_POST['pid'])){

    $PID = isset($_POST['pid']) ? $_POST['pid'] : " ";  
    $PPublication_Title = isset($_POST['publication_title']) ? $_POST['publication_title'] : " ";
    $PVenue = isset($_POST['venue']) ? $_POST['venue'] : " ";
    $PType = isset($_POST['type']) ? $_POST['type'] : " ";
    $PDate_Of_Presentation = isset($_POST['date_of_presentation']) ? $_POST['date_of_presentation'] : " ";
    $PStatus = isset($_POST['status']) ? $_POST['status'] : " ";
    $Sid = isset($_POST['sid']) ? $_POST['sid'] : " ";

    $query = "UPDATE Product SET PPublication_Title='$PPublication_Title', PVenue='$PVenue', PType='$PType', PDate_Of_Presentation='$PDate_Of_Presentation', PStatus='$PStatus' WHERE PID = '$PID'";
    echo $query;

    if (mysqli_query($conn, $query)) {
        echo "Record updated successfully";
        header("Location: view_products.php");
      } else {
        echo "Error updating record: " . mysqli_error($conn);
      }

}
else {
  echo "No product id received on request at update product";
  die();
}

?>
