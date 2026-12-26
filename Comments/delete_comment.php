<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB. 
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 * This file deletes a record  from the table Student of your DB.
 * Modified by Anali Bailey for Assignment 3
 */
-->


<?php 

session_start();
require_once('../config.php');
require_once('../validate_session.php');

if (isset($_GET['name']) && isset($_GET['comment'])){

    $commentName = $_GET['name'];
    $commentText = $_GET['comment'];
    $query = "DELETE from MComments where Mname = '$commentName' AND MComment = '$commentText'";

    if ($conn->query($query) === TRUE) {
        echo "Comment deleted successfuly";
        header("Location: view_comment.php");
     } else {
         echo "Error: " . $query . "<br>" . $conn->error;
     }
} else{
    echo "No Milestone name or comment received";
    header("Location: view_comment.php");
}

?>