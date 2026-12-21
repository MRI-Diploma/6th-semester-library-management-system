<?php 
session_start(); 
include('includes/config.php'); 
require_once '../includes/passwords.php';
if(empty($_SESSION['alogin'])) 
    {    
header('location:index.php'); exit; 
} 
else{  
if(isset($_POST['change'])) 
  { 
$password=isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
$newpassword=isset($_POST['newpassword']) && is_string($_POST['newpassword']) ? $_POST['newpassword'] : '';
$confirmation=isset($_POST['confirmpassword']) && is_string($_POST['confirmpassword']) ? $_POST['confirmpassword'] : '';
$username=$_SESSION['alogin']; 
  $sql ="SELECT Password FROM admin where UserName=:username";
$query= $dbh -> prepare($sql); 
$query-> bindParam(':username', $username, PDO::PARAM_STR); 
$query-> execute(); 
$storedPassword = $query->fetchColumn();
if ($storedPassword === false || !libraryVerifyPassword($password, $storedPassword))
{
    $error="Your current password is wrong";
}
elseif ($newpassword === '' || !hash_equals($newpassword, $confirmation))
{
    $error="New password and confirmation do not match";
}
else
{ 
$con="update admin set Password=:newpassword where UserName=:username"; 
$chngpwd1 = $dbh->prepare($con); 
$chngpwd1-> bindParam(':username', $username, PDO::PARAM_STR); 
$newpassword=libraryHashPassword($newpassword);
$chngpwd1-> bindParam(':newpassword', $newpassword, PDO::PARAM_STR); 
$chngpwd1->execute(); 
$msg="Your Password successfully changed"; 
} 
} 
?> 
<!DOCTYPE html> 
<html xmlns="http://www.w3.org/1999/xhtml"> 
<head> 
<meta charset="utf-8" /> 
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" /> 
<meta name="description" content="" /> 
<meta name="author" content="" /> 
<title>Online Library Management System | </title> 
<!-- BOOTSTRAP CORE STYLE  --> 
<link href="assets/css/bootstrap.css" rel="stylesheet" /> 
<!-- FONT AWESOME STYLE  --> 
<link href="assets/css/font-awesome.css" rel="stylesheet" /> 
<!-- CUSTOM STYLE  --> 
<link href="assets/css/style.css" rel="stylesheet" />
<style> 
.errorWrap { 
padding: 10px; 
margin: 0 0 20px 0; 
background: #fff; 
border-left: 4px solid #dd3d36; -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1); 
} 
box-shadow: 0 1px 1px 0 rgba(0,0,0,.1); 
.succWrap{ 
padding: 10px; 
margin: 0 0 20px 0; 
background: #fff; 
border-left: 4px solid #5cb85c; -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1); 
box-shadow: 0 1px 1px 0 rgba(0,0,0,.1); 
} 
</style> 
</head> 
<script type="text/javascript"> 
function valid() 
{ 
if(document.chngpwd.newpassword.value!= document.chngpwd.confirmpassword.value) 
{ 
alert("New Password and Confirm Password Field do not match  !!"); 
document.chngpwd.confirmpassword.focus(); 
return false; 
} 
return true; 
} 
</script> 
<body> 
<!------MENU SECTION START--> 
<?php include('includes/header.php');?> 
<!-- MENU SECTION END--> 
<div class="content-wrapper"> 
<div class="container"> 
<div class="row pad-botm"> 
<div class="col-md-12"> 
<h4 class="header-line">User Change Password</h4> 
</div> 
</div> 
<?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> 
</div><?php }  
else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> 
</div><?php }?>             
<!--LOGIN PANEL START-->           
<div class="row"> 
<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3" > 
<div class="panel panel-info"> 
<div class="panel-heading"> 
Change Password 
</div> 
<div class="panel-body"> 
<form role="form" method="post" onSubmit="return valid();" name="chngpwd"> 
<div class="form-group"> 
<label>Current Password</label> 
<input class="form-control" type="password" name="password" autocomplete="off" required  /> 
</div> 
<div class="form-group"> 
<label>Enter Password</label> 
<input class="form-control" type="password" name="newpassword" autocomplete="off" required  /> 
</div> 
<div class="form-group"> 
<label>Confirm Password </label> 
<input class="form-control"  type="password" name="confirmpassword" autocomplete="off" required  /> 
</div> 
<button type="submit" name="change" class="btn btn-info">Chnage </button> 
</form> 
</div> 
</div> 
</div> 
</div>   
<!---LOGIN PABNEL END-->             
</div> 
</div> 
<!-- CONTENT-WRAPPER SECTION END--> 
<?php include('includes/footer.php');?> 
<!-- FOOTER SECTION END--> 
<script src="assets/js/jquery.js"></script> 
<!-- BOOTSTRAP SCRIPTS  --> 
<script src="assets/js/bootstrap.js"></script> 
<!-- CUSTOM SCRIPTS  --> 
<script src="assets/js/custom.js"></script> 
</body> 
</html> 
<?php } ?>
