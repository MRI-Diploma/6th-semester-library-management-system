<?php  
session_start(); 
include('includes/config.php'); 
require_once 'includes/passwords.php';
if(isset($_POST['signup'])) 
{ 
  
//Code for student ID 
$email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
$plainPassword = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
$confirmation = isset($_POST['confirmpassword']) && is_string($_POST['confirmpassword']) ? $_POST['confirmpassword'] : '';
if ($plainPassword === '' || !hash_equals($plainPassword, $confirmation)) {
  echo "<script>alert('Password and Confirm Password Field do not match');</script>";
} else {
$chk = $dbh->prepare("SELECT id FROM tblstudents WHERE EmailId=:email");
$chk->bindParam(':email', $email, PDO::PARAM_STR);
$chk->execute();
if ($chk->rowCount() > 0) {
  echo "<script>alert('Email already registered. Please log in instead.');</script>";
} else {
$count_my_page = "studentid.txt";
$fp = fopen($count_my_page, "c+");
flock($fp, LOCK_EX);
$current_id = trim(stream_get_contents($fp));
if ($current_id === "") { $current_id = "SID000"; }
$current_id++;
ftruncate($fp, 0);
rewind($fp);
fwrite($fp, $current_id);
fflush($fp);
flock($fp, LOCK_UN);
fclose($fp);
$StudentId = $current_id;   
$fname=trim($_POST['fullname']); 
$mobileno=trim($_POST['mobileno']); 
$password=libraryHashPassword($plainPassword);  
$status=1; 
$sql="INSERT INTO  tblstudents(StudentId,FullName,MobileNumber,EmailId,Password,Status) 
VALUES(:StudentId,:fname,:mobileno,:email,:password,:status)"; 
$query = $dbh->prepare($sql); 
$query->bindParam(':StudentId',$StudentId,PDO::PARAM_STR); 
$query->bindParam(':fname',$fname,PDO::PARAM_STR); 
$query->bindParam(':mobileno',$mobileno,PDO::PARAM_STR); 
$query->bindParam(':email',$email,PDO::PARAM_STR); 
$query->bindParam(':password',$password,PDO::PARAM_STR); 
$query->bindParam(':status',$status,PDO::PARAM_STR); 
$query->execute(); 
$lastInsertId = $dbh->lastInsertId(); 
if($lastInsertId) 
{ 
echo '<script>alert("Your registration was successful and your student ID is '.$StudentId.'")</script>'; 
} 
else 
{ 
echo "<script>alert('Something went wrong. Please try again');</script>"; 
}
}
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
<title>Online Library Management System | Student Signup</title> 
<!-- BOOTSTRAP CORE STYLE  --> 
<link href="assets/css/bootstrap.css" rel="stylesheet" /> 
<!-- FONT AWESOME STYLE  --> 
<link href="assets/css/font-awesome.css" rel="stylesheet" /> 
<!-- CUSTOM STYLE  --> 
<link href="assets/css/style.css" rel="stylesheet" />
<script type="text/javascript"> 
function valid() 
{ 
if(document.signup.password.value!= document.signup.confirmpassword.value) 
{ 
alert("Password and Confirm Password Field do not match  !!"); 
document.signup.confirmpassword.focus(); 
return false; 
} 
return true; 
} 
</script> 
<script> 
function checkAvailability() { 
jQuery.ajax({ 
url: "check_availability.php", 
data:'emailid='+encodeURIComponent($("#emailid").val()), 
type: "POST", 
success:function(data){ 
$("#user-availability-status").html(data); 
} 
}); 
} 
</script>     
</head> 
<body> 
<!------MENU SECTION START--> 
<?php include('includes/header.php');?> 
<!-- MENU SECTION END--> 
<div class="content-wrapper"> 
<div class="container"> 
<div class="row pad-botm"> 
<div class="col-md-12"> 
<h4 class="header-line">User Signup</h4> 
</div> 
</div> 
<div class="row"> 
<div class="col-md-9 col-md-offset-1"> 
<div class="panel panel-danger"> 
<div class="panel-heading"> 
SINGUP FORM 
</div> 
<div class="panel-body"> 
<form name="signup" method="post" onSubmit="return valid();"> 
<div class="form-group"> 
<label>Enter Full Name</label> 
<input class="form-control" type="text" name="fullname" autocomplete="off" required /> 
</div> 
<div class="form-group"> 
<label>Mobile Number :</label> 
<input class="form-control" type="text" name="mobileno" maxlength="10" autocomplete="off" required /> 
</div> 
<div class="form-group"> 
<label>Enter Email</label> 
<input class="form-control" type="email" name="email" id="emailid" 
onBlur="checkAvailability()"  autocomplete="off" required  /> 
<span id="user-availability-status" style="font-size:12px;"></span> 
</div> 
<div class="form-group"> 
<label>Enter Password</label> 
<input class="form-control" type="password" name="password" autocomplete="off" required  /> 
</div> 
<div class="form-group"> 
<label>Confirm Password </label> 
<input class="form-control"  type="password" name="confirmpassword" autocomplete="off" required  /> 
</div> 
<button type="submit" name="signup" class="btn btn-danger" id="submit">Register Now </button> 
</form> 
</div> 
</div> 
</div> 
</div> 
</div> 
</div> 
<!-- CONTENT-WRAPPER SECTION END--> 
<?php include('includes/footer.php');?> 
<script src="assets/js/jquery.js"></script> 
<!-- BOOTSTRAP SCRIPTS  --> 
<script src="assets/js/bootstrap.js"></script> 
<!-- CUSTOM SCRIPTS  --> 
<script src="assets/js/custom.js"></script> 
</body> 
</html>
