<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB. 
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 * This file provides an example of how to separate the interface for the user , e.g., PhP from from the program logic, e.g., PhP statements.
 * Modified by Anali Bailey for Assignment 3
 */
-->


<?php
session_start();
require_once('../config.php');
require_once('../validate_session.php');

if (isset($_GET['name']) && isset($_GET['defense'])) {
    $defenseName = $_GET['name'];
    $defenseType = $_GET['defense'];
    $sql = "SELECT * FROM MDefenses WHERE Mname = '$defenseName' AND MDefense = '$defenseType'";
    $result = $conn->query($sql);
    $row = mysqli_fetch_array($result);
}
else {
    echo "No Milestone Name or Defense Type received on request at update_defense_interface get";
    die();
}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CS4342 Defense Update</title>

    <!-- Importing Bootstrap CSS library https://getbootstrap.com/ -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
</head>

<body>
    <div style="margin-top: 20px" class="container">
        <h1>Update Defense</h1>
        <!-- styling of the form for bootstrap https://getbootstrap.com/docs/4.5/components/forms/ -->
        <!-- Displaying a form with the information of the user so values can be modified 
             Note that the Milestone Name is not shown to be modified, only other attributes. -->

        <form action="update_defense.php" method="post">
            <input type="hidden" name="Mname" id="Mname" value="<?php echo $row['Mname'] ?>">
            <input type="hidden" name="ogDefense" id="ogDefense" value="<?php echo $row['MDefense'] ?>">
            <div class="form-group">
                <label for="defense">Defense Type</label>
                <input class="form-control" type="text" id="defense" name="defense" value="<?php echo $row['MDefense'] ?>">
            </div>
            <div class="form-group">
                <input class="btn btn-primary" name='Submit' type="submit" value="Update">
            </div>
        </form>
        <div>
            <br>
            <a href="defense_menu.php">Back to Defense Menu</a></br>
        </div>

        <!-- jQuery and JS bundle w/ Popper.js -->
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>