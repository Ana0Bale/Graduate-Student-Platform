<?php
/**
* CS 4342 Database Management
* @author Instruction team with contribution from L. Garnica
* @version 2.0
* Description: Report showing student profile, milestones, and research products.
* Modified by: Carlos Marin
*/
session_start();
require_once('../config.php');
require_once('../validate_session.php');

$query = "SELECT s.SfirstName, s.SlastName, s.Sprogram, s.Sclassification,
                 m.Mname, m.Mdate,
                 p.PPublication_Title, p.PStatus
          FROM student s
          JOIN milestone m ON m.Sid = s.Sid
          JOIN product p ON p.Sid = s.Sid
          WHERE s.Susername = 'harryp'";

$result = mysqli_query($conn, $query);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CS4342 Student Progress Report</title>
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
        <h1>CS Grad Students — Student Progress Report</h1>
        <p>CS 4342 Database Management &nbsp;|&nbsp; Los Informaticos &nbsp;|&nbsp; UTEP Spring 2026</p>
    </div>

    <div class="container">
        <h2>Integrated Student Progress Report</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Program</th>
                    <th>Class</th>
                    <th>Milestone</th>
                    <th>Date</th>
                    <th>Product</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['SfirstName']; ?></td>
                    <td><?php echo $row['SlastName']; ?></td>
                    <td><?php echo $row['Sprogram']; ?></td>
                    <td><?php echo $row['Sclassification']; ?></td>
                    <td><?php echo $row['Mname']; ?></td>
                    <td><?php echo $row['Mdate']; ?></td>
                    <td><?php echo $row['PPublication_Title']; ?></td>
                    <td><?php echo $row['PStatus']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <a href="student_menu.php">Back to Student Menu</a>
    </div>

    <div class="utep-footer">
        <p>&copy; 2026 The University of Texas at El Paso &nbsp;|&nbsp; CS 4342 Database Management</p>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
