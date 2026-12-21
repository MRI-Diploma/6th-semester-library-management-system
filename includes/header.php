<div class="navbar navbar-inverse set-radius-zero" > 
<div class="container"> 
<div class="navbar-header"> 
<a class="navbar-brand" > 
<img src="assets/img/logo.png" /> 
</a> 
</div> 
<?php if(!empty($_SESSION['login'])) 
{ 
?> 
<div class="right-div"> 
<a href="logout.php" class="btn btn-danger pull-right">LOG ME OUT</a> 
</div> 
<?php }?> 
</div> 
</div> 
<!-- LOGO HEADER END--> 
<?php if(!empty($_SESSION['login'])) 
{ 
?>     
<section class="menu-section"> 
<div class="container"> 
            <div class="row "> 
                <div class="col-md-12"> 
                    <div class="navbar-collapse collapse "> 
                        <ul id="menu-top" class="nav navbar-nav navbar-right"> 
                            <?php $cur = basename($_SERVER["PHP_SELF"]); ?>
                            <li><a href="dashboard.php" class="<?php echo $cur=="dashboard.php"?"menu-top-active":"";?>">DASHBOARD</a></li> 
                            <li><a href="issued-books.php" class="<?php echo $cur=="issued-books.php"?"menu-top-active":"";?>">Issued Books</a></li> 
                             <li class="dropdown"> 
                                <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown"> 
Account <i class="fa fa-angle-down"></i></a> 
                                <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem"> 
                                    <li role="presentation"><a role="menuitem" tabindex="-1" href="my-profile.php">My 
Profile</a></li> 
                                     <li role="presentation"><a role="menuitem" tabindex="-1" href="change-password.php">Change Password</a></li> 
                                </ul> 
                            </li> 
                        </ul> 
                    </div> 
                </div> 
            </div> 
        </div> 
    </section> 
    <?php } else { ?> 
        <section class="menu-section"> 
        <div class="container"> 
            <div class="row "> 
                <div class="col-md-12"> 
                    <div class="navbar-collapse collapse "> 
                        <ul id="menu-top" class="nav navbar-nav navbar-right">                         
      <?php $cur = basename($_SERVER["PHP_SELF"]); ?>
      <li><a href="index.php" class="<?php echo $cur=="index.php"?"menu-top-active":"";?>">Home</a></li> 
      <li><a href="index.php#ulogin">User Login</a></li> 
                            <li><a href="signup.php" class="<?php echo $cur=="signup.php"?"menu-top-active":"";?>">User Signup</a></li> 
                            <li><a href="adminlogin.php" class="<?php echo $cur=="adminlogin.php"?"menu-top-active":"";?>">Admin Login</a></li> 
                        </ul> 
                    </div> 
                </div> 
            </div> 
        </div> 
    </section> 
    <?php } ?> 
