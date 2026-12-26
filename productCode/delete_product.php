<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB. 
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 * This file deletes a record  from the table Product of your DB.
 * Modified by Mia Villela for Assignment 3
 * UI Design by Carlos Marin
 */
-->


<?php 

session_start();
require_once('../config.php');
require_once('../validate_session.php');

if (isset($_GET['pid'])){

    $productid = $_GET['pid'];
    $query = "DELETE from Product where PID = '$productid'";

    if ($conn->query($query) === TRUE) {
        echo "Product deleted successfuly";
        header("Location: view_products.php");
     } else {
         echo "Error: " . $query . "<br>" . $conn->error;
     }
} else{
    echo "No Pid received";
    header("Location: view_products.php");
}

?>