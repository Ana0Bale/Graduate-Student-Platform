<?php
session_start();
require_once("config.php");
$_SESSION['logged_in'] = false;

if (!empty($_POST)) {
  if (isset($_POST['Submit'])) {
    $input_username = isset($_POST['username']) ? $_POST['username'] : " ";
    $input_password = isset($_POST['password']) ? $_POST['password'] : " ";

    $queryUser = "SELECT * FROM User WHERE Uusername='" . $input_username . "' AND UPassword='" . $input_password . "';";
    $resultUser = $conn->query($queryUser);

    if ($resultUser->num_rows > 0) {
      $_SESSION['user'] = $input_username;
      $_SESSION['logged_in'] = true;
      header("Location: menu.php");
      exit();
    } else {
      $error_message = "User not found.";
    }
  }
}
?>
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
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>CS 4342 User Login</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
  <style>
        body {
            background-color: #041E42;
            margin: 0;
            padding: 0;
        }
        .login-card {
            background-color: white;
            border-radius: 8px;
            padding: 40px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
            margin-top: 80px;
            border-top: 5px solid #FF8200;
        }
        .login-title {
            color: #041E42;
            font-size: 26px;
            font-weight: bold;
            border-bottom: 3px solid #FF8200;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        .login-subtitle {
            color: #B1B3B3;
            font-size: 13px;
            margin-bottom: 25px;
        }
        .btn-primary {
            background-color: #041E42 !important;
            border-color: #041E42 !important;
            width: 100%;
            padding: 10px;
            font-size: 16px;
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
            color: #B1B3B3;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
            font-size: 12px;
            border-top: 1px solid #1a3a6b;
        }
        .utep-logo-text {
            color: #FF8200;
            font-size: 32px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 5px;
        }
        .utep-logo-sub {
            color: #B1B3B3;
            text-align: center;
            font-size: 13px;
            margin-bottom: 30px;
        }
        .alert-danger {
            margin-top: 15px;
        }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <a href="index_home.html"><div class="utep-logo-text">UTEP</div></a>
        <div class="utep-logo-sub">The University of Texas at El Paso</div>
        <div class="login-card">
          <div class="login-title">CS Grad Students Portal</div>
          <div class="login-subtitle">CS 4342 Database Management &nbsp;|&nbsp; Los Informaticos &nbsp;|&nbsp; Spring 2026</div>
          <?php if(isset($error_message)) echo "<div class='alert alert-danger'>".$error_message."</div>"; ?>
          <form action="index.php" method="post">
            <div class="form-group">
              <label for="username">User Name</label>
              <input class="form-control" type="text" id="username" name="username">
            </div>
            <div class="form-group">
              <label for="password">Password</label>
              <input class="form-control" type="password" id="password" name="password">
            </div>
            <div class="form-group">
              <input class="btn btn-primary" name='Submit' type="submit" value="Sign In">
            </div>
          </form>
          <a href="create_user.php">Don't have an account? Create one now!</a>
        </div>
        <div class="utep-footer">
          &copy; 2026 The University of Texas at El Paso &nbsp;|&nbsp; CS 4342 Database Management
        </div>
      </div>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
</body>
</html>
