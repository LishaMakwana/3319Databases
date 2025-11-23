<?php
// Programmer Name: 82
// insertcustomer.php Purpose: - this file allows the user to add a new customer!
include 'connectdb.php';
$errors = []; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cusid = trim($_POST['cusID'] ?? '');
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $phone = trim($_POST['phonenumber'] ?? '');
    $agentid = trim($_POST['agentID'] ?? '');

    // [this checks for all errors and uniqueness for all the data that the user will enter]
    if ($firstname === '' || $lastname === '' || $agentid === '') {
        $errors[] = "Please provide first, last and agent.";
    }
    if ($cusid === '') {
        do {
            $cusid = 'A' . rand(100, 999);
            $stmt = mysqli_prepare($connection, "SELECT 1 FROM customer WHERE cusID = ?");
            mysqli_stmt_bind_param($stmt, "s", $cusid);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            $exists = mysqli_stmt_num_rows($stmt) > 0;
            mysqli_stmt_close($stmt);
        } while ($exists);
    } else {
        $stmt = mysqli_prepare($connection, "SELECT 1 FROM customer WHERE cusID = ?");
        mysqli_stmt_bind_param($stmt, "s", $cusid);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "Customer ID already exists.";
        }
        mysqli_stmt_close($stmt);
    }
    if (empty($errors)) {
        $ins = mysqli_prepare($connection, 
            "INSERT INTO customer (cusID, firstname, lastname, city, phonenumber, agentID)
             VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($ins, "ssssss", 
            $cusid, $firstname, $lastname, $city, $phone, $agentid);
        mysqli_stmt_execute($ins);
        if (mysqli_stmt_affected_rows($ins) > 0) {
            $success = "Inserted customer with ID $cusid";
        } else {
            $errors[] = "Insert failed: " . mysqli_error($connection);
        }
        mysqli_stmt_close($ins);
    }
}

$agents = mysqli_query($connection, "SELECT agentID, firstname, lastname FROM agent ORDER BY lastname, firstname");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Insert Customer</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>Insert Customer</h1>
  <?php if (!empty($errors)) echo "<div class='error'>".implode('<br>', array_map('htmlspecialchars',$errors))."</div>"; ?>
  <?php if ($success) echo "<div class='success'>".htmlspecialchars($success)."</div>"; ?>

  <form method="post">
    <label>Customer ID (leave blank to auto-generate): <input name="cusID"></label><br>
    <label>First name: <input name="firstname" required></label><br>
    <label>Last name: <input name="lastname" required></label><br>
    <label>City: <input name="city"></label><br>
    <label>Phone: <input name="phonenumber"></label><br>
    <label>Agent:
      <select name="agentID" required>
        <option value="">--Select--</option>
        <?php while ($a = mysqli_fetch_assoc($agents)): ?>
          <option value="<?=htmlspecialchars($a['agentID'])?>">
            <?=htmlspecialchars($a['lastname'].', '.$a['firstname'].' ('.$a['agentID'].')')?>
          </option>
        <?php endwhile; ?>
      </select>
    </label><br>

    <button class="btn" type="submit">Insert Customer</button>
  </form>
<?php echo '<a href="mainmenu.php" class="menu-button-yellow">Back to Menu</a>'; ?>
  <?php include 'disconnectdb.php'; ?>
</div>
</body>
</html>
