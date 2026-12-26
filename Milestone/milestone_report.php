<!--
/**
 * CS 4342 Database Management
 * @author Instruction team with contribution from L. Garnica
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB. 
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 * This file retrieves and displays projected records of the tables student, milestone, deadlines, and comments.
 * Client recieves report of Student and milestone information only
 * with deadlines in the future/near future.
 * Modified by Anali Bailey for Assignment 3
 * UI Design by Carlos Marin
 */
-->

<?php
/*
* Reference for tables: https://getbootstrap.com/docs/4.5/content/tables/
*/

session_start();
require_once('../config.php');
require_once('../validate_session.php');

    $sql = "SELECT s.Sid,s.SfirstName,s.SlastName,m.MName,m.MCoursework,dd.MDeadline,c.Mcomment 
                  FROM STUDENT AS s JOIN MILESTONE AS m ON s.Sid=m.Sid 
                  LEFT JOIN MDEADLINES AS dd ON m.MName=dd.Mname 
                  LEFT JOIN MCOMMENTS AS c ON dd.Mname=c.Mname 
                  WHERE dd.MDeadline > CURRENT_DATE";
    $result = $conn->query($sql);
    if(!$result){
      echo "<p style='color:red;'>Unable To Load Action: " . $conn->error . "</p>";
    }
?>

<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Importing Bootstrap CSS library https://getbootstrap.com/ -->
    <title>Milestone Report</title>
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
        <h1>CS Grad Students &mdash; Milestone Report</h1>
        <p>CS 4342 Database Management &nbsp;|&nbsp; Los Informaticos &nbsp;|&nbsp; UTEP Spring 2026</p>
    </div>

    <!-- jQuery and JS bundle w/ Popper.js -->
    <div class="container">
        <h2>Integrated Milestone Report</h2>
        <table class="table">
            <thead>
                <tr>
                   <td>Student ID</td>
                   <td>First Name</td>
                   <td>Last Name</td>
                   <td>Milestone</td>
                   <td>Coursework</td>
                   <td>Deadline</td>
                   <td>Comment</td>
                </tr>
            </thead>
            <tbody>
                <?php
                if($result && $result->num_rows > 0){
                   while($row=$result->fetch_row()){
                        echo "<tr>";
                        echo "<td>{$row[0]}</td>";
                        echo "<td>{$row[1]}</td>";
                        echo "<td>{$row[2]}</td>";
                        echo "<td>{$row[3]}</td>";
                        echo "<td>{$row[4]}</td>";
                        echo "<td>{$row[5]}</td>";
                        echo "<td>{$row[6]}</td>";
                        echo "</tr>";
                    }
                 }
                 else{
                   echo "<tr><td colspan='7' class='text-center text-muted'>Error: No Deadlines Found</td></tr>";
                 }
                ?>
            </tbody>
        </table>
          <!-- Link to return to milestone_menu-->
          <a href="milestone_menu.php">Back to Milestone Menu</a><br>
     </div>

    <div class="utep-footer">
        <p>&copy; 2026 The University of Texas at El Paso &nbsp;|&nbsp; CS 4342 Database Management</p>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>