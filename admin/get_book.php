<?php
require_once("includes/config.php");
if (!empty($_POST["bookid"])) {
  $bookid = trim($_POST["bookid"]);
  $booklike = "%" . $bookid . "%";
  $sql = "SELECT DISTINCT tblbooks.BookName, tblbooks.id, tblauthors.AuthorName, tblbooks.bookImage, tblbooks.isIssued
          FROM tblbooks
          JOIN tblauthors ON tblauthors.id = tblbooks.AuthorId
          WHERE (ISBNNumber = :bookid OR BookName LIKE :booklike)";
  $query = $dbh->prepare($sql);
  $query->bindParam(':bookid', $bookid, PDO::PARAM_STR);
  $query->bindParam(':booklike', $booklike, PDO::PARAM_STR);
  $query->execute();
  $results = $query->fetchAll(PDO::FETCH_OBJ);
  if ($query->rowCount() > 0) {
?>
<table class="table table-bordered">
<tr>
<?php foreach ($results as $result) { ?>
<th style="padding:12px; text-align:center;">
  <img src="bookimg/<?php echo htmlentities($result->bookImage); ?>" width="120" alt="<?php echo htmlentities($result->BookName); ?>"><br />
  <?php echo htmlentities($result->BookName); ?><br />
  <?php echo htmlentities($result->AuthorName); ?><br />
  <?php if ($result->isIssued == '1'): ?>
    <p style="color:red;">Book Already issued</p>
  <?php else: ?>
    <input type="radio" name="bookid" value="<?php echo htmlentities($result->id); ?>" required>
  <?php endif; ?>
</th>
<?php } ?>
</tr>
</table>
<?php
    echo "<script>$('#submit').prop('disabled',false);</script>";
  } else {
    echo "<p>Record not found. Please try again.</p>";
    echo "<script>$('#submit').prop('disabled',true);</script>";
  }
}
?>
