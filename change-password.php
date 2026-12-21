<?php
session_start();
include('includes/config.php');
require_once 'includes/passwords.php';
if(empty($_SESSION['login'])) {
  header('location:index.php'); exit;
} else {
  $msg = ''; $error = '';
  if(isset($_POST['change'])) {
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $newpassword = isset($_POST['newpassword']) && is_string($_POST['newpassword']) ? $_POST['newpassword'] : '';
    $confirmation = isset($_POST['confirmpassword']) && is_string($_POST['confirmpassword']) ? $_POST['confirmpassword'] : '';
    $email = $_SESSION['login'];
    $sql = "SELECT Password FROM tblstudents WHERE EmailId=:email";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->execute();
    $storedPassword = $query->fetchColumn();
    if ($storedPassword === false || !libraryVerifyPassword($password, $storedPassword)) {
      $error = "Your current password is wrong";
    } elseif ($newpassword === '' || !hash_equals($newpassword, $confirmation)) {
      $error = "New password and confirmation do not match";
    } else {
      $con = "update tblstudents set Password=:newpassword where EmailId=:email";
      $chng = $dbh->prepare($con);
      $chng->bindParam(':email', $email, PDO::PARAM_STR);
      $newpassword = libraryHashPassword($newpassword);
      $chng->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
      $chng->execute();
      $msg = "Your Password successfully changed";
    }
  }
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Online Library Management System | Change Password</title>
  <link href="assets/css/bootstrap.css" rel="stylesheet" />
  <link href="assets/css/font-awesome.css" rel="stylesheet" />
  <link href="assets/css/style.css" rel="stylesheet" />
</head>
<body>
<?php include('includes/header.php');?>
<div class="content-wrapper">
  <div class="container">
    <div class="row pad-botm"><div class="col-md-12"><h4 class="header-line">User Change Password</h4></div></div>
    <?php if($error){?><div class="errorWrap"><strong>ERROR</strong>: <?php echo htmlentities($error);?></div><?php } ?>
    <?php if($msg){?><div class="succWrap"><strong>SUCCESS</strong>: <?php echo htmlentities($msg);?></div><?php } ?>
    <div class="row">
      <div class="col-md-6 col-md-offset-3">
        <div class="panel panel-info">
          <div class="panel-heading">Change Password</div>
          <div class="panel-body">
            <form method="post">
              <div class="form-group"><label>Current Password</label><input class="form-control" type="password" name="password" required /></div>
              <div class="form-group"><label>New Password</label><input class="form-control" type="password" name="newpassword" required /></div>
              <div class="form-group"><label>Confirm Password</label><input class="form-control" type="password" name="confirmpassword" required /></div>
              <button type="submit" name="change" class="btn btn-info">Change</button>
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
<?php } ?>
