<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB.
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 * This file retrieves and displays the records of the table administrator.
 * Modified by Mia Villela for Assignment 3
 * UI Design by Carlos Marin
 */
-->

<?php
session_start();
require_once('../config.php');
require_once('../validate_session.php');
?>

<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CS4342 View Administrators</title>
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
        .table thead th {
            background-color: #041E42;
            color: white;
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
        <h1>CS Grad Students — View Administrators</h1>
        <p>CS 4342 Database Management &nbsp;|&nbsp; Los Informaticos &nbsp;|&nbsp; UTEP Spring 2026</p>
    </div>

    <div class="container">
        <h2>Administrator Records</h2>
<?php
// Column order from schema: APhone=0, AEmail=1, AName=2, ATitle=3
$sql = "SELECT * FROM administrator";
if ($result = $conn->query($sql)) {
    if ($result->num_rows == 0) {
        echo "<p>No records found in the table.</p>";
    } else {
?>
    <table class="table" width=50%>
        <thead>
            <tr>
                <th>Phone</th>
                <th>Email</th>
                <th>Name</th>
                <th>Title</th>
                <th>Username</th>
                <th>Password</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_row()) { ?>
                <tr>
                    <td><?php printf("%s", $row[0]); ?></td> 
                    <td><?php printf("%s", $row[1]); ?></td> 
                    <td><?php printf("%s", $row[2]); ?></td> 
                    <td><?php printf("%s", $row[3]); ?></td> 
                    <td><?php printf("%s", $row[4]); ?></td>
                    <td><?php printf("%s", $row[5]); ?></td>
                    <td>
                        <a href="update_administrator_interface.php?APhone=<?php echo $row[0] ?>">Update</a>
                        &nbsp;|&nbsp;
                        <a href="delete_administrator.php?APhone=<?php echo $row[0] ?>">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php
    }
} else {
    echo "<p>Query failed: " . $conn->error . "</p>";
}
?>

<a href="administrator_menu.php">Back to Administrator Menu</a><br>

<div class="utep-footer">
    <p>&copy; 2026 The University of Texas at El Paso &nbsp;|&nbsp; CS 4342 Database Management</p>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>