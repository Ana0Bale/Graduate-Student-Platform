<?php
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica and K. Apodaca
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB. 
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 * This file inserts a new record  into the table product of your DB.
 * Modified by Mia Villela for Assignment 3
 * UI Design by Carlos Marin
 */

session_start();
require_once('../config.php');
require_once('../validate_session.php');

$success_message = "";
$error_message = "";

if (isset($_POST['Submit'])){
    $PID = isset($_POST['pid']) ? $_POST['pid'] : " ";  
    $PPublication_Title = isset($_POST['publication_title']) ? $_POST['publication_title'] : " ";
    $PVenue = isset($_POST['venue']) ? $_POST['venue'] : " ";
    $PType = isset($_POST['type']) ? $_POST['type'] : " ";
    $PDate_Of_Presentation = isset($_POST['date_of_presentation']) ? $_POST['date_of_presentation'] : " ";
    $PStatus = isset($_POST['status']) ? $_POST['status'] : " ";
    $Sid = isset($_POST['sid']) ? $_POST['sid'] : " ";

    $queryProduct = "INSERT INTO Product (PID,PPublication_Title,PVenue,PType,PDate_Of_Presentation,PStatus,Sid)
                    VALUES ('".$PID."', '".$PPublication_Title."', '".$PVenue."', '".$PType."', '".$PDate_Of_Presentation."', '".$PStatus."', '".$Sid."');";

    if ($conn->query($queryProduct) === TRUE) {
        $success_message = "New record created successfully for product id ".$PID;
        header("Location: view_products.php");
        exit();
    } else {
        $error_message = "The record was not created. Error: " . $conn->error;
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CS4342 Create Product</title>

    <!-- Importing Bootstrap CSS library https://getbootstrap.com/ -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
     <style>
        body {
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .utep-banner {
            background-color: #041E42;
            color: white;
            padding: 20px 30px;
            border-bottom: 5px solid #FF8200;
        }
        .utep-banner h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 1px;
        }
        .utep-banner p {
            margin: 5px 0 0 0;
            color: #B1B3B3;
            font-size: 14px;
        }
        .container {
            margin-top: 40px;
        }
        h2 {
            color: #041E42;
            border-bottom: 3px solid #FF8200;
            padding-bottom: 8px;
            margin-bottom: 25px;
            font-weight: bold;
        }
        .btn-primary {
            background-color: #041E42 !important;
            border-color: #041E42 !important;
        }
        .btn-primary:hover {
            background-color: #FF8200 !important;
            border-color: #FF8200 !important;
        }
        a {
            color: #041E42;
        }
        a:hover {
            color: #FF8200;
        }
        .utep-footer {
            background-color: #041E42;
            color: #B1B3B3;
            text-align: center;
            padding: 15px;
            margin-top: 60px;
            font-size: 13px;
            border-top: 3px solid #FF8200;
        }
    </style>
</head>

<body>
    <div class="utep-banner">
        <h1>CS Grad Students &mdash; Create Product</h1>
        <p>CS 4342 Database Management &nbsp;|&nbsp; Los Informaticos &nbsp;|&nbsp; UTEP Spring 2026</p>
    </div>
    <div style="margin-top: 20px" class="container">
        <h1>Create Product</h1>
        <!-- styling of the form for bootstrap https://getbootstrap.com/docs/4.5/components/forms/ -->
        <form action="create_product.php" method="post">
        <div class="form-group">
                <label for="pid">Product ID</label>
                <input class="form-control" type="text" id="pid" name="pid">
            </div>
            <div class="form-group">
                <label for="publication_title">Publication Title</label>
                <input class="form-control" type="text" id="publication_title" name="publication_title">
            </div>
            <div class="form-group">
                <label for="venue">Venue</label>
                <input class="form-control" type="text" id="venue" name="venue">
            </div>
            <div class="form-group">
                <label for="type">Publication Type</label>
                <input class="form-control" type="text" id="type" name="type">
            </div>
            <div class="form-group">
                <label for="date_of_presentation">Presentation Date</label>
                <input class="form-control" type="text" id="date_of_presentation" name="date_of_presentation">
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <input class="form-control" type="text" id="status" name="status">
            </div>
            <div class="form-group">
                <label for="sid">Student ID</label>
                <input class="form-control" type="text" id="sid" name="sid">
            </div>
            
            <div class="form-group">
                <input class="btn btn-primary" name='Submit' type="submit" value="Submit">
            </div>
        </form>
        <div>
            <br>
            <a href="product_menu.php">Back to Product Menu</a></br>
        </div>
    </div>

    <div class="utep-footer">
        <p>&copy; 2026 The University of Texas at El Paso &nbsp;|&nbsp; CS 4342 Database Management</p>
    </div>


</body>

</html>