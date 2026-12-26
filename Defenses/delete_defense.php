<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB. 
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 * This file deletes a record  from the table MDefenses of the team DB.
 * Modified by Anali Bailey for Assignment 3
 */
-->


<?php 

session_start();
require_once('../config.php');
require_once('../validate_session.php');

if (isset($_GET['name'])){

    $defenseName = $_GET['name'];
    $query = "DELETE from MDefenses WHERE Mname = '$defenseName'";

    if ($conn->query($query) === TRUE) {
        echo "Defense deleted successfuly";
        header("Location: view_defenses.php");
     } else {
         echo "Error: " . $query . "<br>" . $conn->error;
     }
} else{
    echo "No Milestone Name or Defense Type received";
    header("Location: view_defenses.php");
}

?>