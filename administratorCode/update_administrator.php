<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB.
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 * Modified by Mia Villela for Assignment 3
 * UI Design by Carlos Marin
 */
-->

<?php
session_start();
require_once('../config.php');
require_once('../validate_session.php');

if (isset($_POST['APhone'])) {

    // Column order: APhone, AEmail, AName, ATitle
    $APhone = isset($_POST['APhone']) ? $_POST['APhone'] : " ";
    $AEmail = isset($_POST['email'])  ? $_POST['email']  : " ";
    $AName  = isset($_POST['name'])   ? $_POST['name']   : " ";
    $ATitle = isset($_POST['title'])  ? $_POST['title']  : " ";
    $AUsername = isset($_POST['username']) ? $_POST['username'] : " ";
    $APassword = isset($_POST['password']) ? $_POST['password'] : " ";

    $query = "UPDATE administrator SET AEmail='$AEmail', AName='$AName', ATitle='$ATitle', AUsername='$AUsername', APassword='$APassword' WHERE APhone='$APhone'";

    if (mysqli_query($conn, $query)) {
        echo "Record updated successfully";
        header("Location: view_administrator.php");
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }

} else {
    echo "No administrator phone received on request at update administrator";
    die();
}
?>
