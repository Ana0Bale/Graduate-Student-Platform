<!--
/**
* CS 4342 Database Management
* @author Instruction team with contribution from L. Garnica
* @version 2.0
* Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB.
* Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
* Modified by Mia Villela for Database Project Menu
*/
-->

<?php session_start(); require_once("validate_session.php"); ?><!doctype html>
<html lang='en'>

<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1, shrink-to-fit=no'>
    <title>CS 4342 Database Project Menu</title>
    <!-- Bootstrap CSS library https://getbootstrap.com/ -->
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css' integrity='sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2' crossorigin='anonymous'>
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
        .list-group-item {
            border-left: 5px solid #041E42;
            margin-bottom: 10px;
            border-radius: 4px !important;
            font-weight: 500;
            font-size: 16px;
        }
        .list-group-item a {
            color: #041E42;
            text-decoration: none;
            display: block;
        }
        .list-group-item:hover {
            background-color: #041E42;
            border-left: 5px solid #FF8200;
        }
        .list-group-item:hover a {
            color: white;
        }
        .btn-secondary {
            background-color: #041E42 !important;
            border-color: #041E42 !important;
            color: white !important;
        }
        .btn-secondary:hover {
            background-color: #FF8200 !important;
            border-color: #FF8200 !important;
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
        <h1>CS Grad Students — Main Menu</h1>
        <p>CS 4342 Database Management &nbsp;|&nbsp; Los Informaticos &nbsp;|&nbsp; UTEP Spring 2026</p>
    </div>

    <!-- Displaying a main menu for all table operations -->
    <div class='container'>
        <h2>Select a Table to Manage</h2>

        <ul class='list-group'>
            <li class='list-group-item'><a href='administratorCode/administrator_menu.php'>Administrator Menu</a></li>
            <li class='list-group-item'><a href='Milestone/milestone_menu.php'>Milestone Menu</a></li>
            <li class='list-group-item'><a href='productCode/product_menu.php'>Product Menu</a></li>
            <li class='list-group-item'><a href='studentsCode/student_menu.php'>Students Menu</a></li>
            <li class='list-group-item'><a href='supervisorsCode/supervisor_menu.php'>Supervisors Menu</a></li>
        </ul>

        <br>
        <a href='index.php' class='btn btn-secondary'>Logout</a>
    </div>

    <div class="utep-footer">
        <p>&copy; 2026 The University of Texas at El Paso &nbsp;|&nbsp; CS 4342 Database Management</p>
    </div>

    <!-- jQuery and JS bundle w/ Popper.js -->
    <script src='https://code.jquery.com/jquery-3.5.1.slim.min.js' integrity='sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj' crossorigin='anonymous'></script>
    <script src='https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js' integrity='sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx' crossorigin='anonymous'></script>

</body>

</html>
