<div class="navbar navbar-inverse set-radius-zero">
  <div class="container">
    <div class="navbar-header">
      <a class="navbar-brand" href="dashboard.php">
        <img src="assets/img/logo.png" alt="Online Library Management System" />
      </a>
    </div>
    <div class="right-div">
      <a href="logout.php" class="btn btn-danger pull-right">LOG ME OUT</a>
    </div>
  </div>
</div>
<!-- LOGO HEADER END-->
<section class="menu-section">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="navbar-collapse collapse">
          <ul id="menu-top" class="nav navbar-nav navbar-right">
            <?php $cur = basename($_SERVER["PHP_SELF"]); ?>
            <li><a href="dashboard.php" class="<?php echo $cur=="dashboard.php"?"menu-top-active":"";?>">DASHBOARD</a></li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" id="ddlCategories" data-toggle="dropdown">Categories <i class="fa fa-angle-down"></i></a>
              <ul class="dropdown-menu" role="menu" aria-labelledby="ddlCategories">
                <li role="presentation"><a role="menuitem" tabindex="-1" href="add-category.php">Add Category</a></li>
                <li role="presentation"><a role="menuitem" tabindex="-1" href="manage-categories.php">Manage Categories</a></li>
              </ul>
            </li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" id="ddlAuthors" data-toggle="dropdown">Authors <i class="fa fa-angle-down"></i></a>
              <ul class="dropdown-menu" role="menu" aria-labelledby="ddlAuthors">
                <li role="presentation"><a role="menuitem" tabindex="-1" href="add-author.php">Add Author</a></li>
                <li role="presentation"><a role="menuitem" tabindex="-1" href="manage-authors.php">Manage Authors</a></li>
              </ul>
            </li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" id="ddlBooks" data-toggle="dropdown">Books <i class="fa fa-angle-down"></i></a>
              <ul class="dropdown-menu" role="menu" aria-labelledby="ddlBooks">
                <li role="presentation"><a role="menuitem" tabindex="-1" href="add-book.php">Add Book</a></li>
                <li role="presentation"><a role="menuitem" tabindex="-1" href="manage-books.php">Manage Books</a></li>
              </ul>
            </li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" id="ddlIssue" data-toggle="dropdown">Issue Books <i class="fa fa-angle-down"></i></a>
              <ul class="dropdown-menu" role="menu" aria-labelledby="ddlIssue">
                <li role="presentation"><a role="menuitem" tabindex="-1" href="issue-book.php">Issue New Book</a></li>
                <li role="presentation"><a role="menuitem" tabindex="-1" href="manage-issued-books.php">Manage Issued Books</a></li>
              </ul>
            </li>
            <li><a href="reg-students.php" class="<?php echo $cur=="reg-students.php"?"menu-top-active":"";?>">Reg Students</a></li>
            <li><a href="change-password.php" class="<?php echo $cur=="change-password.php"?"menu-top-active":"";?>">Change Password</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
