<?php
// Programmer Name: 82
// deletecustomer.php Purpose: this file allows the user to delete a customer .
include 'connectdb.php';
$errors = []; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cusid = $_POST['cusID'] ?? '';
    if ($cusid === '') {
        $errors[] = "No customer selected.";
    } else {
        $checkstmt = mysqli_prepare($connection, "SELECT 1 FROM purchases WHERE cusID = ? LIMIT 1");
        mysqli_stmt_bind_param($checkstmt, "s", $cusid);
        mysqli_stmt_execute($checkstmt);
        mysqli_stmt_store_result($checkstmt);
        if (mysqli_stmt_num_rows($checkstmt) > 0) {
            $errors[] = "Cannot delete customer; they have purchases. Remove purchases first.";
        } else {
            $delstmt = mysqli_prepare($connection, "DELETE FROM customer WHERE cusID = ?");
            mysqli_stmt_bind_param($delstmt, "s", $cusid);
            mysqli_stmt_execute($delstmt);
            if (mysqli_stmt_affected_rows($delstmt) > 0) {
                $success = "Customer deleted.";
            } else {
                $errors[] = "Delete failed (customer may not exist).";
            }
            mysqli_stmt_close($delstmt);
        }
        mysqli_stmt_close($checkstmt);
    }
}

$customers = mysqli_query($connection, "SELECT cusID, firstname, lastname FROM customer ORDER BY lastname, firstname");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Delete Customer</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
  <h1>Delete Customer</h1>
  <?php if (!empty($errors)) echo "<div class='error'>".implode('<br>', array_map('htmlspecialchars',$errors))."</div>"; ?>
  <?php if ($success) echo "<div class='success'>".htmlspecialchars($success)."</div>"; ?>

  <form method="post">
    <label>Select customer:
      <select name="cusID" required>
        <option value="">--Select--</option>
        <?php while ($c = mysqli_fetch_assoc($customers)): ?>
          <option value="<?=htmlspecialchars($c['cusID'])?>">
            <?=htmlspecialchars($c['lastname'].', '.$c['firstname'].' ('.$c['cusID'].')')?>
          </option>
        <?php endwhile; ?>
      </select>
    </label><br>

    <button class="btn" type="submit">Delete Customer</button>
  </form>
  <?php echo '<a href="mainmenu.php" class="menu-button-yellow">Back to Menu</a>'; ?>
  <?php include 'disconnectdb.php'; ?>
</div>
</body>
</html>
