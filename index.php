<?php
session_start();
include('includes/config.php');
require_once 'includes/passwords.php';
if(isset($_POST['login'])) {
  $email = isset($_POST['emailid']) && is_string($_POST['emailid']) ? trim($_POST['emailid']) : '';
  $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
  $sql = "SELECT EmailId,Password,StudentId,Status FROM tblstudents WHERE EmailId=:email";
  $query = $dbh->prepare($sql);
  $query->bindParam(':email', $email, PDO::PARAM_STR);
  $query->execute();
  $result = $query->fetch();
  if($result && libraryVerifyPassword($password, $result->Password)) {
    if ((int) $result->Status === 1) {
      session_regenerate_id(true);
      $_SESSION['stdid'] = $result->StudentId;
      $_SESSION['login'] = $result->EmailId;
      header('Location: dashboard.php');
      exit;
    } else {
      echo "<script>alert('Your Account Has been blocked. Please contact admin');</script>";
    }
  } else {
    echo "<script>alert('Invalid Details');</script>";
  }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
  <title>Online Library Management System | Home</title>
  <link href="assets/css/bootstrap.css" rel="stylesheet" />
  <link href="assets/css/font-awesome.css" rel="stylesheet" />
  <link href="assets/css/style.css" rel="stylesheet" />
</head>
<body>
<?php include('includes/header.php');?>
<div class="content-wrapper">
  <div class="container">
    <div class="row pad-botm">
      <div class="col-md-12">
        <h4 class="header-line">USER LOGIN FORM</h4>
      </div>
    </div>
    <div class="row">
      <div class="col-md-10 col-md-offset-1">
        <div class="hero-banner">
          <div class="hero-text">
            <h3>Online Library Management System</h3>
            <p>Browse listed books, check availability, track issued books, and manage your library account.</p>
          </div>
        </div>
      </div>
    </div>
    <div class="row" id="ulogin" style="margin-top:24px;">
      <div class="col-md-6 col-sm-8 col-md-offset-3 col-sm-offset-2">
        <div class="panel panel-info">
          <div class="panel-heading">LOGIN FORM</div>
          <div class="panel-body">
            <form role="form" method="post">
              <div class="form-group">
                <label>Enter Email id</label>
                <input class="form-control" type="text" name="emailid" required autocomplete="off" />
              </div>
              <div class="form-group">
                <label>Password</label>
                <input class="form-control" type="password" name="password" required autocomplete="off" />
                <p class="help-block"><a href="user-forgot-password.php">Forgot Password</a></p>
              </div>
              <button type="submit" name="login" class="btn btn-info">LOGIN</button>
              | <a href="signup.php">Not Register Yet</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include('includes/footer.php');?>
<script src="assets/js/jquery.js"></script>
<script src="assets/js/bootstrap.js"></script>
<script src="assets/js/custom.js"></script>
</body>
</html>
