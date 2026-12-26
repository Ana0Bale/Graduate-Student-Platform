<!--
/**
 * CS 4342 Database Management
 * @author Instruction teamwith contribution from L. Garnica
 * @version 2.0
 * Description: The purpose of these file is to provide PhP basic elements for an interface to access a DB. 
 * Resources: https://getbootstrap.com/docs/4.5/components/alerts/  -- bootstrap examples
 *
 * Modified by Anali Bailey for Assignment 3
 * UI Design by Carlos Marin
 */
-->

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CS 4342 Milestone Menu</title>

    <!-- Bootstrap CSS library https://getbootstrap.com/ -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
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
  .section-title {
    color: #041E42;
    border-bottom: 3px solid #FF8200;
    padding-bottom: 8px;
    margin-bottom: 25px;
    font-weight: bold;
  }
  .menu-card {
    display: block;
    background-color: white;
    border-left: 5px solid #041E42;
    padding: 18px 20px;
    margin-bottom: 15px;
    text-decoration: none;
    color: #041E42;
    font-size: 16px;
    font-weight: 500;
    border-radius: 4px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: all 0.2s ease;
  }
  .menu-card:hover {
    background-color: #041E42;
    color: white;
    border-left: 5px solid #FF8200;
    text-decoration: none;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  }
  .menu-card span {
    font-size: 20px;
    margin-right: 10px;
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
        <h1>CS Grad Students &mdash; Milestone Menu</h1>
        <p>CS 4342 Database Management &nbsp;|&nbsp; Los Informaticos &nbsp;|&nbsp; UTEP Spring 2026</p>
    </div>

    <!-- Displaying a menu for CRUD operations in Milestone table -->
    <div class="container">
        <h2 class="section-title">Milestone Operations</h2>

        <a href="create_milestone.php" class="menu-card"><span>&#43;</span>Create Milestone</a>
        <a href="view_milestones.php" class="menu-card"><span>&#9776;</span>View, Modify, and Delete Milestones</a>
        <a href="milestone_report.php" class="menu-card"><span>&#128202;</span>Client Report for Milestone</a>

        <br>
        <h2 class="section-title">More Milestone Features</h2>
        <a href="../Deadlines/deadline_menu.php" class="menu-card">Milestone Deadlines (Create, View, Modify, Delete)</a>
        <a href="../Defenses/defense_menu.php" class="menu-card">Milestone Defenses (Create, View, Modify, Delete)</a>
        <a href="../Comments/comment_menu.php" class="menu-card">Milestone Comments (Create, View, Modify, Delete)</a>

        <br>
        <a href="../menu.php" class="btn btn-secondary mt-2">&larr; Return to Main Menu</a>

    </div>
    <div class="utep-footer">
        <p>&copy; 2026 The University of Texas at El Paso &nbsp;|&nbsp; CS 4342 Database Management</p>
    </div>

    <!-- jQuery and JS bundle w/ Popper.js -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>

</body>

</html>