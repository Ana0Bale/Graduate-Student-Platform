<!--
/**
* CS 4342 Database Management
* @author Instruction team with contribution from L. Garnica
* @version 2.0
* Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB.
* Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
* Modified by: Carlos Marin
*/
-->

<?php

session_start();
require_once('../config.php');
require_once('../validate_session.php');

if (isset($_POST['Sid'])){

    $sid = $_POST['Sid'];
    $semail = $_POST['Semail'];
    $sgpa = $_POST['Sgpa'];
    $sprogram = $_POST['Sprogram'];
    $syear = $_POST['Syear_in_program'];
    $sclass = $_POST['Sclassification'];
    $suser = $_POST['Susername'];
    $spass = $_POST['Spassword'];
    $ssuemail = !empty($_POST['SUemail']) ? $_POST['SUemail'] : NULL;
    $sphone = !empty($_POST['APhone']) ? $_POST['APhone'] : NULL;

    $query = "UPDATE student SET
    Semail = '$semail',
    Sgpa = '$sgpa',
    Sprogram = '$sprogram',
    Syear_in_program = '$syear',
    Sclassification = '$sclass',
    Susername = '$suser',
    Spassword = '$spass',
    SUemail = " . ($ssuemail === NULL ? "NULL" : "'$ssuemail'") . ",
    APhone = " . ($sphone === NULL ? "NULL" : "'$sphone'") . "
    WHERE Sid = '$sid'";

    if (mysqli_query($conn, $query)) {
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CS4342 Student Update</title>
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
        <h1>CS Grad Students — Update Student</h1>
        <p>CS 4342 Database Management &nbsp;|&nbsp; Los Informaticos &nbsp;|&nbsp; UTEP Spring 2026</p>
    </div>
    <div class="container">
        <h2>Update Successful</h2>
        <p>Record updated successfully for student id: <?php echo $sid; ?></p>
        <a href="view_students.php">Back to Student List</a>
    </div>
    <div class="utep-footer">
        <p>&copy; 2026 The University of Texas at El Paso &nbsp;|&nbsp; CS 4342 Database Management</p>
    </div>
</body>
</html>
<?php
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }

} else {
    echo "No student id received on request at update student";
    die();
}

?>
